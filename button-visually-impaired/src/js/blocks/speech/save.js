import { InnerBlocks } from '@wordpress/block-editor'

/**
 * Сохраняет только вложенные блоки: обёртку с классом `bvi-speech` выводит PHP (`SpeechBlock::render()`).
 *
 * @returns {JSX.Element} Содержимое вложенных блоков.
 */
export default function save () {
  return <InnerBlocks.Content/>
}
