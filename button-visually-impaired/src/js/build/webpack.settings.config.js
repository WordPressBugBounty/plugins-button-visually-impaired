import defaultConfig from '@wordpress/scripts/config/webpack.config.js'

/**
 * Конфигурация webpack для runtime-модуля `@bvi/settings`.
 *
 * Расширяет конфигурацию `@wordpress/scripts`: публикует экспорты модуля в глобальный объект
 * `window.bvi.bviSettings`, откуда их берут блоки (externals в `webpack.blocks.config.js`).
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
    output: {
      ...config.output,
      library: {
        name: ['bvi', 'bviSettings'],
        type: 'window',
      },
    },
  }))

  return modifiedConfigs.length === 1 ? modifiedConfigs[0] : modifiedConfigs
}
