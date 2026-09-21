/**
 * Публичный entrypoint модуля `@bvi/settings`.
 *
 * Собирается в `assets/settings/index.js` и публикует себя как `window.bvi.bviSettings`;
 * блоки подключают его через webpack externals (`src/js/build/webpack.blocks.config.js`).
 *
 * @module @bvi/settings
 */

import { getSetting, getSettings } from './utils.js'

export {
  getSetting,
  getSettings,
}
