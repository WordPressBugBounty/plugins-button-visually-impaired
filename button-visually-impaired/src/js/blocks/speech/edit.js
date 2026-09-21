import { __ } from '@wordpress/i18n'
import { InnerBlocks, useBlockProps } from '@wordpress/block-editor'
import InspectorControls from './components/inspector-controls.js'

/**
 * Шаблон по умолчанию: один абзац для текста.
 *
 * @type {Array}
 */
const TEMPLATE = [['core/paragraph']]

/**
 * Редактор блока «Озвучиваемый текст»: контейнер с вложенными блоками и подписью.
 *
 * @param {object} props — Свойства блока.
 * @returns {JSX.Element} Разметка блока в редакторе.
 */
export default function Edit (props) {
  const blockProps = useBlockProps({ className: 'bvi-speech-editor' })

  return (
    <>
      <InspectorControls {...props}/>

      <div {...blockProps}>
        <div className="bvi-speech-editor__label">
          <span className="dashicons dashicons-controls-volumeon" aria-hidden="true"/>
          {__('Озвучиваемый текст', 'button-visually-impaired')}
        </div>
        <InnerBlocks template={TEMPLATE}/>
      </div>
    </>
  )
}
