<?php
/**
 * DI-контейнер плагина BVI.
 *
 * Реализует простой DI-контейнер: bind/singleton, создание через рефлексию,
 * кеширование резолвнутых экземпляров, хуки resolving, защита от циклов.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Setup
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup;

use ReflectionClass;
use ReflectionException;
use ReflectionFunction;
use ReflectionNamedType;
use ReflectionType;
use ReflectionUnionType;
use RuntimeException;
use Throwable;
use TypeError;
use UnexpectedValueException;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Container::class ) ) {

	/**
	 * Управляет регистрацией, созданием и жизненным циклом зависимостей плагина.
	 *
	 * @since 2.4.0
	 */
	class Container {

		/**
		 * Хранилище для зарегистрированных сервисов (bind).
		 *
		 * Ключ: имя сервиса/класса.
		 * Значение: callable, возвращающий объект.
		 *
		 * @since 2.4.0
		 * @var array<string, callable>
		 */
		protected array $instances = [];

		/**
		 * Хранилище для однократных (singleton) сервисов.
		 *
		 * Ключ: имя сервиса/класса.
		 * Значение: callable (до первого make) или объект (после резолва).
		 *
		 * @since 2.4.0
		 * @var array<string, callable|object>
		 */
		protected array $singletons = [];

		/**
		 * Хранилище кешированных экземпляров (резолвнутые).
		 *
		 * Ключ: имя сервиса/класса.
		 * Значение: объект либо null (если резолв завершился неуспешно).
		 *
		 * @since 2.4.0
		 * @var array<string, object|null>
		 */
		protected array $resolved_instances = [];

		/**
		 * Хранилище коллбеков, выполняемых при резолве сервиса.
		 *
		 * Коллбек вызывается как callback( object $instance, Container $container ): void.
		 *
		 * @since 2.4.0
		 * @var array<string, callable[]>
		 */
		protected array $resolving_callbacks = [];

		/**
		 * Стек построения (для диагностики циклических зависимостей).
		 *
		 * @since 2.4.0
		 * @var string[]
		 */
		protected array $build_stack = [];

		/**
		 * Регистрация сервиса (bind).
		 *
		 * @since 2.4.0
		 *
		 * @param string   $name Имя сервиса/класса.
		 * @param callable $resolver Фабрика сервиса.
		 */
		public function bind( string $name, callable $resolver ): void {
			$this->instances[ $name ] = $resolver;
		}

		/**
		 * Регистрация однократного сервиса (singleton).
		 *
		 * @since 2.4.0
		 *
		 * @param string   $name Имя сервиса/класса.
		 * @param callable $resolver Фабрика сервиса.
		 */
		public function singleton( string $name, callable $resolver ): void {
			$this->singletons[ $name ] = $resolver;
		}

		/**
		 * Регистрирует класс как однократный сервис (singleton) по его FQCN.
		 *
		 * @since 2.5.0
		 *
		 * @param class-string $class_name Имя класса.
		 */
		public function singleton_class( string $class_name ): void {
			$this->singletons[ $class_name ] = fn(): ?object => $this->create_instance_by_name( $class_name );
		}

		/**
		 * Проверка, зарегистрирован ли сервис.
		 *
		 * @since 2.4.0
		 *
		 * @param string $name Имя сервиса/класса.
		 * @return bool Зарегистрирован ли сервис в контейнере.
		 */
		public function has( string $name ): bool {
			return isset( $this->instances[ $name ] ) || isset( $this->singletons[ $name ] );
		}

		/**
		 * Удаление зарегистрированного сервиса и кеша.
		 *
		 * @since 2.4.0
		 *
		 * @param string $name Имя сервиса/класса.
		 */
		public function remove( string $name ): void {
			unset( $this->instances[ $name ], $this->singletons[ $name ], $this->resolved_instances[ $name ] );
		}

		/**
		 * Регистрация коллбека, который выполнится после резолва сервиса.
		 *
		 * @since 2.4.0
		 *
		 * @param string   $name Имя сервиса/класса.
		 * @param callable $callback Коллбек (object $instance, Container $container): void.
		 */
		public function resolving( string $name, callable $callback ): void {
			$this->resolving_callbacks[ $name ][] = $callback;
		}

		/**
		 * Извлечение экземпляра по имени (service/class).
		 *
		 * @template T
		 *
		 * @since 2.4.0
		 *
		 * @param class-string<T>|string $name Имя класса или сервиса.
		 * @return T|object|null Экземпляр сервиса или null при ошибке создания.
		 */
		public function make( string $name ): ?object {
			if ( array_key_exists( $name, $this->resolved_instances ) ) {
				/**
				 * Экземпляр сервиса после разрешения зависимостей.
				 *
				 * @var T|object|null
				 */
				return $this->resolved_instances[ $name ];
			}

			if ( self::class === $name ) {
				/**
				 * Экземпляр сервиса после разрешения зависимостей.
				 *
				 * @var T|object
				 */
				return $this;
			}

			if ( isset( $this->singletons[ $name ] ) ) {
				$this->resolved_instances[ $name ] = $this->resolve_singleton( $name );

				/**
				 * Экземпляр сервиса после разрешения зависимостей.
				 *
				 * @var T|object|null
				 */
				return $this->resolved_instances[ $name ];
			}

			if ( isset( $this->instances[ $name ] ) ) {
				try {
					$instance = $this->create_instance( $this->instances[ $name ] );
				} catch ( Throwable $error ) {
					_doing_it_wrong(
						__METHOD__,
						sprintf( "Не удалось создать сервис '%s'. Ошибка: %s", esc_html( $name ), esc_html( $error->getMessage() ) ),
						'2.4.0'
					);

					$this->resolved_instances[ $name ] = null;

					return null;
				}

				$this->resolved_instances[ $name ] = $instance;
				$this->run_resolving_callbacks( $name, $instance );

				/**
				 * Экземпляр сервиса после разрешения зависимостей.
				 *
				 * @var T|object
				 */
				return $instance;
			}

			try {
				$instance = $this->create_instance_by_name( $name );

				$this->resolved_instances[ $name ] = $instance;

				if ( is_object( $instance ) ) {
					$this->run_resolving_callbacks( $name, $instance );
				}

				/**
				 * Экземпляр сервиса после разрешения зависимостей.
				 *
				 * @var T|object|null
				 */
				return $instance;
			} catch ( ReflectionException $error ) {
				_doing_it_wrong(
					__METHOD__,
					sprintf( "Не удалось создать экземпляр класса '%s'. Ошибка: %s", esc_html( $name ), esc_html( $error->getMessage() ) ),
					'2.4.0'
				);
				$this->resolved_instances[ $name ] = null;

				return null;
			} catch ( Throwable $error ) {
				_doing_it_wrong(
					__METHOD__,
					sprintf( "Не удалось создать экземпляр класса '%s'. Ошибка: %s", esc_html( $name ), esc_html( $error->getMessage() ) ),
					'2.4.0'
				);
				$this->resolved_instances[ $name ] = null;

				return null;
			}
		}

		/**
		 * Получить список ключей всех зарегистрированных сервисов (bind + singleton).
		 *
		 * @since 2.5.0
		 *
		 * @return string[]
		 */
		public function get_keys(): array {
			$keys = array_merge( array_keys( $this->instances ), array_keys( $this->singletons ) );
			$keys = array_values( array_unique( $keys ) );
			sort( $keys );

			return $keys;
		}

		/**
		 * Получить зарегистрированные bind-сервисы (ключ => callable).
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, callable>
		 */
		public function get_instances(): array {
			return $this->instances;
		}

		/**
		 * Получить зарегистрированные singleton-сервисы (ключ => callable|object).
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, callable|object>
		 */
		public function get_singletons(): array {
			return $this->singletons;
		}

		/**
		 * Получить кеш уже резолвнутых экземпляров (ключ => object|null).
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, object|null>
		 */
		public function get_resolved_instances(): array {
			return $this->resolved_instances;
		}

		/**
		 * Получить карту "зарегистрировано": ключ => тип (callable/class-name).
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, string>
		 */
		public function get_registered_map(): array {
			$out = array_fill_keys( array_keys( $this->instances ), 'callable' );

			foreach ( $this->singletons as $key => $resolver_or_instance ) {
				$out[ $key ] = is_object( $resolver_or_instance ) ? get_class( $resolver_or_instance ) : 'callable';
			}

			ksort( $out );

			return $out;
		}

		/**
		 * Получить карту "резолвнуто": ключ => класс.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, string>
		 */
		public function get_resolved_map(): array {
			$out = [];

			foreach ( $this->resolved_instances as $key => $instance ) {
				if ( is_object( $instance ) ) {
					$out[ $key ] = get_class( $instance );
				}
			}

			foreach ( $this->singletons as $key => $resolver_or_instance ) {
				if ( is_object( $resolver_or_instance ) ) {
					$out[ $key ] = get_class( $resolver_or_instance );
				}
			}

			ksort( $out );

			return $out;
		}

		/**
		 * Получить диагностический снимок контейнера.
		 *
		 * @since 2.5.0
		 *
		 * @return array{keys: string[], registered: array<string,string>, resolved: array<string,string>}
		 */
		public function get_snapshot(): array {
			return [
				'keys'       => $this->get_keys(),
				'registered' => $this->get_registered_map(),
				'resolved'   => $this->get_resolved_map(),
			];
		}

		/**
		 * Резолв singleton по ключу.
		 *
		 * @since 2.4.0
		 *
		 * @param string $name Имя сервиса/класса.
		 * @return object|null
		 */
		protected function resolve_singleton( string $name ): ?object {
			try {
				if ( is_callable( $this->singletons[ $name ] ) ) {
					$this->singletons[ $name ] = $this->create_instance( $this->singletons[ $name ] );
				}

				if ( ! is_object( $this->singletons[ $name ] ) ) {
					_doing_it_wrong( __METHOD__, sprintf( "Singleton '%s' не вернул объект.", esc_html( $name ) ), '2.4.0' );

					return null;
				}

				$instance = $this->singletons[ $name ];

				$this->run_resolving_callbacks( $name, $instance );

				return $instance;
			} catch ( Throwable $error ) {
				_doing_it_wrong(
					__METHOD__,
					sprintf( "Не удалось создать singleton '%s'. Ошибка: %s", esc_html( $name ), esc_html( $error->getMessage() ) ),
					'2.4.0'
				);

				return null;
			}
		}

		/**
		 * Запуск зарегистрированных коллбеков при резолве сервиса.
		 *
		 * @since 2.4.0
		 *
		 * @param string $name Имя сервиса/класса.
		 * @param object $instance Экземпляр сервиса.
		 */
		protected function run_resolving_callbacks( string $name, object $instance ): void {
			if ( empty( $this->resolving_callbacks[ $name ] ) ) {
				return;
			}

			foreach ( $this->resolving_callbacks[ $name ] as $callback ) {
				$callback( $instance, $this );
			}
		}

		/**
		 * Создание экземпляра класса с разрешением зависимостей.
		 *
		 * @since 2.4.0
		 *
		 * @param string $name Имя класса (FQCN).
		 * @return object|null
		 * @throws ReflectionException Когда класс не найден/невалиден.
		 */
		protected function create_instance_by_name( string $name ): ?object {
			if ( in_array( $name, $this->build_stack, true ) ) {
				_doing_it_wrong(
					__METHOD__,
					sprintf(
						"Циклическая зависимость при создании класса '%s'. Стек: %s",
						esc_html( $name ),
						esc_html( implode( ' -> ', array_merge( $this->build_stack, [ $name ] ) ) )
					),
					'2.4.0'
				);

				return null;
			}

			$this->build_stack[] = $name;

			try {
				$reflection = new ReflectionClass( $name );

				if ( ! $reflection->isInstantiable() ) {
					_doing_it_wrong( __METHOD__, sprintf( "Класс '%s' не может быть создан.", esc_html( $name ) ), '2.4.0' );

					return null;
				}

				$constructor = $reflection->getConstructor();

				if ( null === $constructor ) {
					return new $name();
				}

				$dependencies = [];

				foreach ( $constructor->getParameters() as $parameter ) {
					$type = $parameter->getType();

					$class_name = $this->extract_class_from_type( $type );

					if ( is_string( $class_name ) && '' !== $class_name ) {
						$dependency = $this->make( $class_name );

						if ( null !== $dependency ) {
							$dependencies[] = $dependency;
							continue;
						}

						if ( $this->type_allows_null( $type ) ) {
							$dependencies[] = null;
							continue;
						}

						if ( $parameter->isDefaultValueAvailable() ) {
							$dependencies[] = $parameter->getDefaultValue();
							continue;
						}

						_doing_it_wrong(
							__METHOD__,
							sprintf(
								"Не удалось разрешить зависимость '%s' для параметра $%s в классе %s.",
								esc_html( $class_name ),
								esc_html( $parameter->getName() ),
								esc_html( $name )
							),
							'2.4.0'
						);

						return null;
					}

					if ( $parameter->isDefaultValueAvailable() ) {
						$dependencies[] = $parameter->getDefaultValue();
						continue;
					}

					if ( $this->type_allows_null( $type ) ) {
						$dependencies[] = null;
						continue;
					}

					_doing_it_wrong(
						__METHOD__,
						sprintf(
							'Не удалось разрешить зависимость для параметра $%s в классе %s.',
							esc_html( $parameter->getName() ),
							esc_html( $name )
						),
						'2.4.0'
					);

					return null;
				}

				try {
					return $reflection->newInstanceArgs( $dependencies );
				} catch ( TypeError $error ) {
					_doing_it_wrong(
						__METHOD__,
						sprintf( "TypeError при создании класса '%s': %s", esc_html( $name ), esc_html( $error->getMessage() ) ),
						'2.4.0'
					);

					return null;
				}
			} finally {
				array_pop( $this->build_stack );
			}
		}

		/**
		 * Создание экземпляра через переданный резолвер.
		 *
		 * @since 2.4.0
		 *
		 * @param callable $resolver Фабрика сервиса.
		 * @return object
		 * @throws UnexpectedValueException Когда фабрика вернула не объект.
		 * @throws RuntimeException Когда фабрика выбросила исключение.
		 */
		protected function create_instance( callable $resolver ): object {
			try {
				$closure          = $resolver( ... );
				$reflection       = new ReflectionFunction( $closure );
				$parameters_count = $reflection->getNumberOfParameters();
				$instance         = $parameters_count > 0 ? $resolver( $this ) : $resolver();
			} catch ( Throwable $error ) {
				_doing_it_wrong( __METHOD__, sprintf( 'Исключение фабрики: %s', esc_html( $error->getMessage() ) ), '2.4.0' );
				throw new RuntimeException( $error->getMessage(), 0, $error ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped
			}

			if ( ! is_object( $instance ) ) {
				_doing_it_wrong( __METHOD__, sprintf( 'Фабрика должна вернуть объект, возвращено: %s.', esc_html( gettype( $instance ) ) ), '2.4.0' );
				throw new UnexpectedValueException(
					sprintf(
						'Фабрика должна вернуть объект, возвращено: %s.',
						esc_html( gettype( $instance ) )
					)
				);
			}

			return $instance;
		}

		/**
		 * Извлечь имя класса из типа параметра конструктора (named/union/nullable).
		 *
		 * Возвращает первый попавшийся instantiable-кандидат (не builtin) или null.
		 *
		 * @since 2.4.0
		 *
		 * @param ReflectionType|null $type Тип параметра.
		 * @return string|null
		 */
		protected function extract_class_from_type( ?ReflectionType $type ): ?string {
			if ( null === $type ) {
				return null;
			}

			if ( $type instanceof ReflectionNamedType ) {
				if ( $type->isBuiltin() ) {
					return null;
				}

				return $type->getName();
			}

			if ( $type instanceof ReflectionUnionType ) {
				foreach ( $type->getTypes() as $inner ) {
					if ( $inner instanceof ReflectionNamedType && ! $inner->isBuiltin() ) {
						return $inner->getName();
					}
				}
			}

			return null;
		}

		/**
		 * Проверить, допускает ли тип значение null.
		 *
		 * @since 2.4.0
		 *
		 * @param ReflectionType|null $type Тип параметра.
		 * @return bool Допускает ли тип значение null.
		 */
		protected function type_allows_null( ?ReflectionType $type ): bool {
			if ( null === $type ) {
				return true;
			}

			return $type->allowsNull();
		}
	}
}
