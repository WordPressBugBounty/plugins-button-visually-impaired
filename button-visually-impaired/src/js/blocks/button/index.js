import { registerBlockType } from '@wordpress/blocks'
import metadata from './block.json'
import Edit from './edit.js'
import Save from './save.js'
import './style.scss'
import './editor.scss'

export default registerBlockType(metadata, {
  edit: Edit,
  save: Save,
})
