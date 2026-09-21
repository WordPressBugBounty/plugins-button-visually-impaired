import WPDependencyExtractionWebpackPlugin from '@wordpress/dependency-extraction-webpack-plugin'
import defaultConfig from '@wordpress/scripts/config/webpack.config.js'

/**
 * Пространство имён для внутренних импортов плагина.
 *
 * Импорты вида `@bvi/settings` не бандлятся в блок, а берутся из глобального объекта (`window.bvi.bviSettings`),
 * а WordPress подключает скрипт-зависимость `bvi-settings` (см. `AssetDataRegistry::register_script()`).
 *
 * @type {string}
 */
const NAMESPACE_PLUGIN = 'bvi'
const NAMESPACE_PLUGIN_PACKAGE = `@${NAMESPACE_PLUGIN}/`

/**
 * Преобразует импорт `@bvi/<имя>` в путь до глобальной переменной, например `['bvi', 'bviSettings']`.
 *
 * @param {string} request — Имя запрашиваемого модуля.
 * @returns {string[]|undefined} Путь до глобальной переменной или `undefined`, если импорт не наш.
 */
const bviRequestToExternal = (request) => {
  if (!request.startsWith(NAMESPACE_PLUGIN_PACKAGE)) {
    return
  }

  const name = request.substring(NAMESPACE_PLUGIN_PACKAGE.length)

  return [NAMESPACE_PLUGIN, `${NAMESPACE_PLUGIN}${name.charAt(0).toUpperCase()}${name.slice(1)}`]
}

/**
 * Преобразует импорт `@bvi/<имя>` в handle скрипта WordPress (`bvi-<имя>`).
 *
 * @param {string} request — Имя запрашиваемого модуля.
 * @returns {string|undefined} Handle зависимости или `undefined`, если импорт не наш.
 */
const bviRequestToHandle = (request) => {
  if (!request.startsWith(NAMESPACE_PLUGIN_PACKAGE)) {
    return
  }

  return `${NAMESPACE_PLUGIN}-${request.substring(NAMESPACE_PLUGIN_PACKAGE.length)}`
}

/**
 * Конфигурация webpack для блоков: стандартная `@wordpress/scripts` с заменой плагина зависимостей.
 *
 * @param {object} [environment={}] — Объект окружения (NODE_ENV и т.п.).
 * @param {object} [webpackArgs={}] — Аргументы, передаваемые в webpack.config.js.
 * @returns {object|object[]} Модифицированная конфигурация webpack.
 */
export default (environment = {}, webpackArgs = {}) => {
  const baseConfig = typeof defaultConfig === 'function' ? defaultConfig(environment, webpackArgs) : defaultConfig
  const configList = Array.isArray(baseConfig) ? baseConfig : [baseConfig]

  const modifiedConfigs = configList.map((config) => ({
    ...config,
    plugins: [
      ...(config.plugins ?? []).filter(
        (plugin) => plugin?.constructor?.name !== 'DependencyExtractionWebpackPlugin',
      ),
      new WPDependencyExtractionWebpackPlugin({
        useDefaults      : true,
        requestToExternal: bviRequestToExternal,
        requestToHandle  : bviRequestToHandle,
      }),
    ],
  }))

  return modifiedConfigs.length === 1 ? modifiedConfigs[0] : modifiedConfigs
}
