/**
 * Имя глобальной переменной `window`, которую публикует PHP (`AssetDataRegistry::enqueue_asset_data()`).
 *
 * @type {string}
 */
const GLOBAL_NAME = 'bviSettings'

/**
 * Реестр настроек: копия `window.bviSettings` на момент загрузки скрипта.
 * Если PHP данных не передал (например, скрипт подключён без реестра), реестр пустой.
 *
 * @type {Record<string, *>}
 */
const settings = { ...(typeof window !== 'undefined' ? window[GLOBAL_NAME] : {}) }

/**
 * Возвращает все настройки.
 *
 * @returns {Record<string, *>} Настройки, переданные из PHP.
 */
const getSettings = () => settings

/**
 * Возвращает настройку по ключу.
 *
 * @param {string} key — Ключ настройки.
 * @param {*} [fallback] — Значение, если ключа нет.
 * @returns {*} Значение настройки или `fallback`.
 */
const getSetting = (key, fallback = undefined) => (key in settings ? settings[key] : fallback)

export {
  GLOBAL_NAME,
  getSetting,
  getSettings,
}
