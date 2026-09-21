import { __ } from '@wordpress/i18n'
import { InspectorControls as WPInspectorControls } from '@wordpress/block-editor'
import { PanelBody } from '@wordpress/components'

/**
 * Панель блока: краткая подсказка, как работает озвучка.
 * Цвет, шрифт, отступы и границу добавляют нативные панели редактора (`supports` в block.json).
 *
 * @returns {JSX.Element} Панель инспектора.
 */
const InspectorControls = () => (
  <WPInspectorControls>
    <PanelBody title={__('Озвучка', 'button-visually-impaired')}>
      <p>
        {__('Содержимое блока можно прослушать: когда посетитель включает версию для слабовидящих и синтез речи, над блоком появляются кнопки «Воспроизвести», «Пауза», «Продолжить» и «Стоп».', 'button-visually-impaired')}
      </p>
    </PanelBody>
  </WPInspectorControls>
)

export default InspectorControls
