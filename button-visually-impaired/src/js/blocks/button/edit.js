import { useBlockProps } from '@wordpress/block-editor'
import InspectorControls from './components/inspector-controls.js'
import ButtonPreview from './components/button-preview.js'

/**
 * Редактор блока «Кнопка для слабовидящих».
 *
 * Цвет, размер шрифта, отступы и границу задают нативные панели редактора (`supports` в block.json):
 * `useBlockProps()` применяет их к обёртке блока, а стили в `style.scss` наследуют их кнопкой.
 *
 * @param {object} props — Свойства блока.
 * @param {{ iconSize: number, hoverColor: string, hoverBackground: string }} props.attributes — Атрибуты блока.
 * @returns {JSX.Element} Разметка блока в редакторе.
 */
export default function Edit (props) {
  const { iconSize, hoverColor, hoverBackground } = props.attributes

  const blockProps = useBlockProps({
    className: [hoverColor && 'has-hover-color', hoverBackground && 'has-hover-background'].filter(Boolean).join(' '),
    style    : {
      '--bvi-button-icon-size'  : `${iconSize}em`,
      '--bvi-button-hover-color': hoverColor || undefined,
      '--bvi-button-hover-bg'   : hoverBackground || undefined,
    },
  })

  return (
    <>
      <InspectorControls {...props}/>

      <div {...blockProps}>
        <ButtonPreview {...props}/>
      </div>
    </>
  )
}
