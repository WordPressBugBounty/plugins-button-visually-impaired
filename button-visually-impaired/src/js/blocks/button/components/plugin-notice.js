import { __ } from '@wordpress/i18n'
import { Notice } from '@wordpress/components'
import { getSetting } from '@bvi/settings'

/**
 * Предупреждение, что плагин выключен в настройках BVI и кнопка на сайте не отображается.
 * Пока плагин включён, ничего не выводит. Данные (`isActive`, `settingsUrl`) приходят из PHP через `AssetDataRegistry` (`@bvi/settings`).
 *
 * @returns {JSX.Element|null} Уведомление или `null`.
 */
const PluginNotice = () => {
  const isActive = getSetting('isActive', true)
  const settingsUrl = getSetting('settingsUrl', '')

  if (isActive) {
    return null
  }

  return (
    <Notice
      status="warning"
      isDismissible={false}
      className="bvi-button-notice"
      actions={[{ label: __('Открыть настройки', 'button-visually-impaired'), url: settingsUrl }]}
    >
      {__('Плагин не включён в настройках BVI: на сайте кнопка не отображается.', 'button-visually-impaired')}
    </Notice>
  )
}

export default PluginNotice
