import { RichText } from '@wordpress/block-editor'
import { getSetting } from '@bvi/settings'
import IconEye from './icon-eye.js'

/**
 * Кнопка в редакторе: иконка и редактируемый текст (та же разметка, что выводит `ButtonBlock::get_button()`).
 * Текст по умолчанию (`defaultLinkText`) приходит из PHP через `AssetDataRegistry` (`@bvi/settings`).
 *
 * @param {object} props — Свойства блока.
 * @param {{ text: string, showIcon: boolean, showText: boolean }} props.attributes — Атрибуты блока.
 * @param {Function} props.setAttributes — Обновляет атрибуты.
 * @returns {JSX.Element} Кнопка.
 */
const ButtonPreview = ({ attributes, setAttributes }) => {
  const { text, showIcon, showText } = attributes
  const linkText = getSetting('defaultLinkText', '')

  return (
    <button
      type="button"
      className="bvi-open"
      aria-label={showText ? undefined : (text || linkText)}
    >
      {showIcon && <IconEye/>}
      {showText && (
        <RichText
          tagName="span"
          value={text}
          allowedFormats={[]}
          placeholder={linkText}
          onChange={(value) => setAttributes({ text: value })}
        />
      )}
    </button>
  )
}

export default ButtonPreview
