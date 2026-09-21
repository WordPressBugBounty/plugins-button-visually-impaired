import { __ } from '@wordpress/i18n'
import {
  InspectorControls as WPInspectorControls,
  PanelColorSettings,
} from '@wordpress/block-editor'
import { PanelBody, RangeControl, TextControl, ToggleControl } from '@wordpress/components'
import PluginNotice from './plugin-notice.js'

/**
 * Панели блока в боковой колонке: «Настройки кнопки» и «Цвета при наведении».
 * Цвет, шрифт, отступы, границу и размеры добавляют нативные панели редактора (`supports` в block.json).
 *
 * @param {object} props — Свойства блока.
 * @param {{ text: string, showIcon: boolean, showText: boolean, iconSize: number, hoverColor: string, hoverBackground: string }} props.attributes — Атрибуты блока.
 * @param {Function} props.setAttributes — Обновляет атрибуты.
 * @returns {JSX.Element} Панели инспектора.
 */
const InspectorControls = (props) => {
  const { attributes, setAttributes } = props
  const { text, showIcon, showText, iconSize, hoverColor, hoverBackground } = attributes

  // Кнопка не бывает пустой: нельзя выключить и иконку, и текст.
  const changeShowIcon = (value) => setAttributes({ showIcon: value, ...(!value && !showText && { showText: true }) })
  const changeShowText = (value) => setAttributes({ showText: value, ...(!value && !showIcon && { showIcon: true }) })

  return (
    <>
      <WPInspectorControls>
        <PanelBody title={__('Настройки кнопки', 'button-visually-impaired')}>
          <PluginNotice/>
          <ToggleControl
            label={__('Показывать иконку', 'button-visually-impaired')}
            checked={showIcon}
            onChange={changeShowIcon}
          />
          {showIcon && (
            <RangeControl
              label={__('Размер иконки', 'button-visually-impaired')}
              help={__('В размерах шрифта кнопки: 2 — вдвое больше текста.', 'button-visually-impaired')}
              value={iconSize}
              onChange={(value) => setAttributes({ iconSize: value ?? 2 })}
              min={0.5}
              max={6}
              step={0.25}
              allowReset
              resetFallbackValue={2}
            />
          )}
          <ToggleControl
            label={__('Показывать текст', 'button-visually-impaired')}
            checked={showText}
            onChange={changeShowText}
          />
          {showText && (
            <TextControl
              label={__('Текст кнопки', 'button-visually-impaired')}
              help={__('Оставьте пустым, чтобы использовать текст по умолчанию.', 'button-visually-impaired')}
              value={text}
              onChange={(value) => setAttributes({ text: value })}
            />
          )}
        </PanelBody>
      </WPInspectorControls>

      <WPInspectorControls>
        <PanelColorSettings
          title={__('Цвета при наведении', 'button-visually-impaired')}
          initialOpen={false}
          colorSettings={[
            {
              label   : __('Цвет текста', 'button-visually-impaired'),
              value   : hoverColor,
              onChange: (value) => setAttributes({ hoverColor: value ?? '' }),
            },
            {
              label   : __('Цвет фона', 'button-visually-impaired'),
              value   : hoverBackground,
              onChange: (value) => setAttributes({ hoverBackground: value ?? '' }),
            },
          ]}
        />
      </WPInspectorControls>
    </>
  )
}

export default InspectorControls
