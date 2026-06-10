

--- FILE: admin/access.xml ---

<?xml version="1.0" encoding="utf-8"?>
<access component="com_wowgallery">
	<section name="component">
		<action name="core.admin" title="JACTION_ADMIN" />
		<action name="core.options" title="JACTION_OPTIONS" />
		<action name="core.manage" title="JACTION_MANAGE" />
		<action name="core.create" title="JACTION_CREATE" />
		<action name="core.delete" title="JACTION_DELETE" />
		<action name="core.edit" title="JACTION_EDIT" />
	</section>
</access>


=== END OF FILE ===



--- FILE: admin/config.xml ---

<?xml version="1.0" encoding="utf-8"?>
<config>
	<fieldset name="component"
		label="COM_WOWGALLERY_CONFIG_LABEL"
		description="COM_WOWGALLERY_CONFIG_DESC">

		<field name="param_layout"
			type="list"
			label="COM_WOWGALLERY_FIELD_LAYOUT"
			description="COM_WOWGALLERY_FIELD_LAYOUT_DESC"
			default="justified">
			<option value="justified">COM_WOWGALLERY_LAYOUT_JUSTIFIED</option>
			<option value="grid">COM_WOWGALLERY_LAYOUT_GRID</option>
			<option value="masonry">COM_WOWGALLERY_LAYOUT_MASONRY</option>
			<option value="slider">COM_WOWGALLERY_LAYOUT_SLIDER</option>
		</field>

		<field name="param_image_format"
			type="list"
			label="COM_WOWGALLERY_FIELD_IMAGE_FORMAT"
			description="COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC"
			default="jpg">
			<option value="jpg">COM_WOWGALLERY_FORMAT_JPG</option>
			<option value="webp">COM_WOWGALLERY_FORMAT_WEBP</option>
			<option value="avif">COM_WOWGALLERY_FORMAT_AVIF</option>
		</field>

		<field name="param_quality_jpg"
			type="range"
			label="COM_WOWGALLERY_FIELD_QUALITY_JPG"
			description="COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC"
			default="82"
			min="10" max="100" step="1"
			showon="param_image_format:jpg" />

		<field name="param_quality_webp"
			type="range"
			label="COM_WOWGALLERY_FIELD_QUALITY_WEBP"
			description="COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC"
			default="82"
			min="10" max="100" step="1"
			showon="param_image_format:webp" />

		<field name="param_quality_avif"
			type="range"
			label="COM_WOWGALLERY_FIELD_QUALITY_AVIF"
			description="COM_WOWGALLERY_FIELD_QUALITY_AVIF_DESC"
			default="60"
			min="10" max="100" step="1"
			showon="param_image_format:avif" />

		<field name="param_columns"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS"
			description="COM_WOWGALLERY_FIELD_COLUMNS_DESC"
			default="4"
			showon="param_layout:grid,masonry">
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
			<option value="5">5</option>
			<option value="6">6</option>
		</field>

		<field name="param_columns_tablet"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS_TABLET"
			description="COM_WOWGALLERY_FIELD_COLUMNS_TABLET_DESC"
			default="2"
			showon="param_layout:grid,masonry">
			<option value="1">1</option>
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
		</field>

		<field name="param_columns_mobile"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS_MOBILE"
			description="COM_WOWGALLERY_FIELD_COLUMNS_MOBILE_DESC"
			default="1"
			showon="param_layout:grid,masonry">
			<option value="1">1</option>
			<option value="2">2</option>
		</field>

		<field name="param_row_height"
			type="list"
			label="COM_WOWGALLERY_FIELD_ROW_HEIGHT"
			description="COM_WOWGALLERY_FIELD_ROW_HEIGHT_DESC"
			default="3"
			showon="param_layout:justified">
			<option value="1">COM_WOWGALLERY_ROW_HEIGHT_1</option>
			<option value="2">COM_WOWGALLERY_ROW_HEIGHT_2</option>
			<option value="3">COM_WOWGALLERY_ROW_HEIGHT_3</option>
			<option value="4">COM_WOWGALLERY_ROW_HEIGHT_4</option>
			<option value="5">COM_WOWGALLERY_ROW_HEIGHT_5</option>
		</field>

		<field name="param_size"
			type="list"
			label="COM_WOWGALLERY_FIELD_SIZE"
			description="COM_WOWGALLERY_FIELD_SIZE_DESC"
			default="m">
			<option value="s">COM_WOWGALLERY_SIZE_SMALL</option>
			<option value="m">COM_WOWGALLERY_SIZE_MEDIUM</option>
			<option value="l">COM_WOWGALLERY_SIZE_LARGE</option>
			<option value="xl">COM_WOWGALLERY_SIZE_XLARGE</option>
		</field>

		<field name="param_lightbox"
			type="radio"
			layout="joomla.form.field.radio.switcher"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_DESC"
			default="1">
			<option value="0">JNO</option>
			<option value="1">JYES</option>
		</field>

		<field name="param_lightbox_effect"
			type="list"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC"
			default="zoom"
			showon="param_lightbox:1">
			<option value="zoom">COM_WOWGALLERY_EFFECT_ZOOM</option>
			<option value="fade">COM_WOWGALLERY_EFFECT_FADE</option>
			<option value="slide">COM_WOWGALLERY_EFFECT_SLIDE</option>
			<option value="blossom">COM_WOWGALLERY_EFFECT_BLOSSOM</option>
			<option value="none">COM_WOWGALLERY_EFFECT_NONE</option>
		</field>

		<field name="param_lightbox_duration"
			type="text"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION_DESC"
			default="333"
			filter="integer"
			showon="param_lightbox:1" />

		<field name="param_hover_effect"
			type="list"
			label="COM_WOWGALLERY_FIELD_HOVER_EFFECT"
			description="COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC"
			default="zoom">
			<option value="zoom">COM_WOWGALLERY_HOVER_ZOOM</option>
			<option value="grayscale">COM_WOWGALLERY_HOVER_GRAYSCALE</option>
			<option value="blur">COM_WOWGALLERY_HOVER_BLUR</option>
			<option value="lift">COM_WOWGALLERY_HOVER_LIFT</option>
			<option value="focus">COM_WOWGALLERY_HOVER_FOCUS</option>
			<option value="tilt">COM_WOWGALLERY_HOVER_TILT</option>
			<option value="iris">COM_WOWGALLERY_HOVER_IRIS</option>
			<option value="flash">COM_WOWGALLERY_HOVER_FLASH</option>
			<option value="none">COM_WOWGALLERY_HOVER_NONE</option>
		</field>

		<field name="param_captions"
			type="list"
			label="COM_WOWGALLERY_FIELD_CAPTIONS"
			description="COM_WOWGALLERY_FIELD_CAPTIONS_DESC"
			default="hover">
			<option value="hover">COM_WOWGALLERY_CAPTIONS_HOVER</option>
			<option value="below">COM_WOWGALLERY_CAPTIONS_BELOW</option>
			<option value="none">COM_WOWGALLERY_CAPTIONS_NONE</option>
		</field>

		<field name="param_color_bg" type="color" label="COM_WOWGALLERY_FIELD_COLOR_BG" description="COM_WOWGALLERY_FIELD_COLOR_BG_DESC" default="#e0e0e0" />
		<field name="param_color_text_below" type="color" label="COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW" description="COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC" default="#333333" />
		<field name="param_color_bg_overlay" type="color" format="rgba" label="COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY" description="COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC" default="rgba(0, 0, 0, 0.65)" />
		<field name="param_color_text_overlay" type="color" label="COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY" description="COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC" default="#ffffff" />

		<field name="param_download"
			type="radio"
			label="COM_WOWGALLERY_FIELD_DOWNLOAD"
			description="COM_WOWGALLERY_FIELD_DOWNLOAD_DESC"
			default="0"
			class="btn-group">
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="param_watermark"
			type="radio"
			label="COM_WOWGALLERY_FIELD_WATERMARK"
			description="COM_WOWGALLERY_FIELD_WATERMARK_DESC"
			default="0"
			class="btn-group">
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="param_keyboard"
			type="radio"
			label="COM_WOWGALLERY_FIELD_KEYBOARD"
			description="COM_WOWGALLERY_FIELD_KEYBOARD_DESC"
			default="1"
			class="btn-group">
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="param_order"
			type="list"
			label="COM_WOWGALLERY_FIELD_ORDER"
			description="COM_WOWGALLERY_FIELD_ORDER_DESC"
			default="ordering">
			<option value="filename">COM_WOWGALLERY_ORDER_NAME</option>
			<option value="date_taken">COM_WOWGALLERY_ORDER_DATE</option>
			<option value="random">COM_WOWGALLERY_ORDER_RANDOM</option>
			<option value="ordering">COM_WOWGALLERY_ORDER_CUSTOM</option>
		</field>

		<field name="param_pagination"
			type="list"
			label="COM_WOWGALLERY_FIELD_PAGINATION"
			description="COM_WOWGALLERY_FIELD_PAGINATION_DESC"
			default="none">
			<option value="none">COM_WOWGALLERY_PAGINATION_NONE</option>
			<option value="loadmore">COM_WOWGALLERY_PAGINATION_LOADMORE</option>
			<option value="infinite">COM_WOWGALLERY_PAGINATION_INFINITE</option>
		</field>

		<field name="random_pagination_notice" type="note"
			label=""
			description="COM_WOWGALLERY_RANDOM_PAGINATION_WARNING"
			showon="param_order:random[AND]param_pagination:loadmore,infinite"
			class="alert alert-warning" />

		<field name="param_limit"
			type="number"
			label="COM_WOWGALLERY_FIELD_LIMIT"
			description="COM_WOWGALLERY_FIELD_LIMIT_DESC"
			default="0"
			min="0"
			step="1" />

		<field name="param_step"
			type="text"
			label="COM_WOWGALLERY_FIELD_STEP"
			description="COM_WOWGALLERY_FIELD_STEP_DESC"
			default="12"
			filter="integer"
			showon="param_pagination:loadmore,infinite" />

		<field name="param_social_share"
			type="radio"
			label="COM_WOWGALLERY_FIELD_SOCIAL_SHARE"
			description="COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC"
			default="0"
			class="btn-group">
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="watermark_image"
			type="media"
			label="COM_WOWGALLERY_FIELD_WATERMARK_IMAGE"
			description="COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC" />

		<field name="watermark_text"
			type="text"
			label="COM_WOWGALLERY_FIELD_WATERMARK_TEXT"
			description="COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC"
			default="© Patrick Manneck, IT-Service-Harpstedt" />

		<field name="watermark_opacity"
			type="range"
			label="COM_WOWGALLERY_FIELD_WATERMARK_OPACITY"
			description="COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC"
			default="40"
			min="10"
			max="100"
			step="5" />

	</fieldset>
</config>


=== END OF FILE ===



--- FILE: admin/forms/album.xml ---

<?xml version="1.0" encoding="utf-8"?>
<form>
	<fieldset name="album"
		label="COM_WOWGALLERY_ALBUM_DETAILS"
		addfieldprefix="ITServiceHarpstedt\Component\WowGallery\Administrator\Field">

		<field name="id"
			type="hidden"
			default="0" />

		<field name="title"
			type="text"
			label="COM_WOWGALLERY_FIELD_TITLE"
			description="COM_WOWGALLERY_FIELD_TITLE_DESC"
			required="true"
			filter="safehtml"
			size="60" />

		<field name="sub_title"
			type="text"
			label="COM_WOWGALLERY_FIELD_SUB_TITLE"
			description="COM_WOWGALLERY_FIELD_SUB_TITLE_DESC"
			filter="safehtml"
			size="60" />

		<field name="alias"
			type="text"
			label="COM_WOWGALLERY_FIELD_ALIAS"
			size="60" />

		<field name="parent_id"
			type="list"
			label="COM_WOWGALLERY_FIELD_PARENT"
			default="">
			<option value="">COM_WOWGALLERY_NO_PARENT</option>
		</field>

		<field name="folder_path"
			type="wowfolderlist"
			label="COM_WOWGALLERY_FIELD_FOLDER_PATH"
			description="COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC">
			<option value="">- Keinen Ordner synchronisieren -</option>
		</field>

		<field name="description"
			type="editor"
			label="COM_WOWGALLERY_FIELD_DESCRIPTION"
			filter="safehtml"
			buttons="true"
			hide="readmore,pagebreak"
			width="100%" />

		<field name="cover_image"
			type="coverpicker"
			label="COM_WOWGALLERY_FIELD_COVER_IMAGE" />

		<field name="cover_auto"
			type="radio"
			label="COM_WOWGALLERY_FIELD_COVER_AUTO"
			default="1"
			class="btn-group">
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="published"
			type="radio"
			label="JSTATUS"
			default="1"
			class="btn-group">
			<option value="1">JPUBLISHED</option>
			<option value="0">JUNPUBLISHED</option>
		</field>

		<field name="ordering"
			type="text"
			label="JFIELD_ORDERING_LABEL"
			default="0"
			filter="integer" />

	</fieldset>

	<fieldset name="layout"
		label="COM_WOWGALLERY_LAYOUT_SETTINGS">

		<field name="param_layout"
			type="list"
			label="COM_WOWGALLERY_FIELD_LAYOUT"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="justified">COM_WOWGALLERY_LAYOUT_JUSTIFIED</option>
			<option value="grid">COM_WOWGALLERY_LAYOUT_GRID</option>
			<option value="masonry">COM_WOWGALLERY_LAYOUT_MASONRY</option>
			<option value="slider">COM_WOWGALLERY_LAYOUT_SLIDER</option>
		</field>

		<field name="param_columns"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS"
			default=""
			showon="param_layout:grid,masonry">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
			<option value="5">5</option>
			<option value="6">6</option>
		</field>

		<field name="param_columns_tablet"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS_TABLET"
			default=""
			showon="param_layout:grid,masonry">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">1</option>
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
		</field>

		<field name="param_columns_mobile"
			type="list"
			label="COM_WOWGALLERY_FIELD_COLUMNS_MOBILE"
			default=""
			showon="param_layout:grid,masonry">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">1</option>
			<option value="2">2</option>
		</field>

		<field name="param_row_height"
			type="list"
			label="COM_WOWGALLERY_FIELD_ROW_HEIGHT"
			description="COM_WOWGALLERY_FIELD_ROW_HEIGHT_DESC"
			default=""
			showon="param_layout:justified">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">COM_WOWGALLERY_ROW_HEIGHT_1</option>
			<option value="2">COM_WOWGALLERY_ROW_HEIGHT_2</option>
			<option value="3">COM_WOWGALLERY_ROW_HEIGHT_3</option>
			<option value="4">COM_WOWGALLERY_ROW_HEIGHT_4</option>
			<option value="5">COM_WOWGALLERY_ROW_HEIGHT_5</option>
		</field>

		<field name="param_size"
			type="list"
			label="COM_WOWGALLERY_FIELD_SIZE"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="s">COM_WOWGALLERY_SIZE_SMALL</option>
			<option value="m">COM_WOWGALLERY_SIZE_MEDIUM</option>
			<option value="l">COM_WOWGALLERY_SIZE_LARGE</option>
			<option value="xl">COM_WOWGALLERY_SIZE_XLARGE</option>
		</field>

		<field name="param_image_format"
			type="list"
			label="COM_WOWGALLERY_FIELD_IMAGE_FORMAT"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="jpg">COM_WOWGALLERY_FORMAT_JPG</option>
			<option value="webp">COM_WOWGALLERY_FORMAT_WEBP</option>
			<option value="avif">COM_WOWGALLERY_FORMAT_AVIF</option>
		</field>

		<field name="param_quality_jpg"
			type="text"
			label="COM_WOWGALLERY_FIELD_QUALITY_JPG"
			description="COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer"
			showon="param_image_format:jpg" />

		<field name="param_quality_webp"
			type="text"
			label="COM_WOWGALLERY_FIELD_QUALITY_WEBP"
			description="COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer"
			showon="param_image_format:webp" />

		<field name="param_quality_avif"
			type="text"
			label="COM_WOWGALLERY_FIELD_QUALITY_AVIF"
			description="COM_WOWGALLERY_FIELD_QUALITY_AVIF_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer"
			showon="param_image_format:avif" />

		<field name="param_order"
			type="list"
			label="COM_WOWGALLERY_FIELD_ORDER"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="filename">COM_WOWGALLERY_ORDER_NAME</option>
			<option value="date_taken">COM_WOWGALLERY_ORDER_DATE</option>
			<option value="random">COM_WOWGALLERY_ORDER_RANDOM</option>
			<option value="ordering">COM_WOWGALLERY_ORDER_CUSTOM</option>
		</field>

		<field name="param_pagination"
			type="list"
			label="COM_WOWGALLERY_FIELD_PAGINATION"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="none">COM_WOWGALLERY_PAGINATION_NONE</option>
			<option value="loadmore">COM_WOWGALLERY_PAGINATION_LOADMORE</option>
			<option value="infinite">COM_WOWGALLERY_PAGINATION_INFINITE</option>
		</field>

		<field name="random_pagination_notice" type="note"
			label=""
			description="COM_WOWGALLERY_RANDOM_PAGINATION_WARNING"
			showon="param_order:random[AND]param_pagination:loadmore,infinite"
			class="alert alert-warning" />

		<field name="param_limit"
			type="text"
			label="COM_WOWGALLERY_FIELD_LIMIT"
			description="COM_WOWGALLERY_FIELD_LIMIT_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer" />

		<field name="param_step"
			type="text"
			label="COM_WOWGALLERY_FIELD_STEP"
			description="COM_WOWGALLERY_FIELD_STEP_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer"
			showon="param_pagination!:none" />
	</fieldset>

	<fieldset name="effects"
		label="COM_WOWGALLERY_EFFECTS_SETTINGS">

		<field name="param_hover_effect"
			type="list"
			label="COM_WOWGALLERY_FIELD_HOVER_EFFECT"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="zoom">COM_WOWGALLERY_HOVER_ZOOM</option>
			<option value="grayscale">COM_WOWGALLERY_HOVER_GRAYSCALE</option>
			<option value="blur">COM_WOWGALLERY_HOVER_BLUR</option>
			<option value="lift">COM_WOWGALLERY_HOVER_LIFT</option>
			<option value="focus">COM_WOWGALLERY_HOVER_FOCUS</option>
			<option value="tilt">COM_WOWGALLERY_HOVER_TILT</option>
			<option value="iris">COM_WOWGALLERY_HOVER_IRIS</option>
			<option value="flash">COM_WOWGALLERY_HOVER_FLASH</option>
			<option value="none">COM_WOWGALLERY_HOVER_NONE</option>
		</field>

		<field name="param_captions"
			type="list"
			label="COM_WOWGALLERY_FIELD_CAPTIONS"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="hover">COM_WOWGALLERY_CAPTIONS_HOVER</option>
			<option value="below">COM_WOWGALLERY_CAPTIONS_BELOW</option>
			<option value="none">COM_WOWGALLERY_CAPTIONS_NONE</option>
		</field>

		<field name="param_color_bg" type="color" label="COM_WOWGALLERY_FIELD_COLOR_BG" description="COM_WOWGALLERY_FIELD_COLOR_BG_DESC" default="" />
		<field name="param_color_text_below" type="color" label="COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW" description="COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC" default="" />
		<field name="param_color_bg_overlay" type="color" format="rgba" label="COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY" description="COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC" default="" />
		<field name="param_color_text_overlay" type="color" label="COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY" description="COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC" default="" />

		<field name="param_lightbox"
			type="list"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_DESC">
			<option value="">JGLOBAL_USE_GLOBAL</option>
			<option value="0">JNO</option>
			<option value="1">JYES</option>
		</field>

		<field name="param_lightbox_effect"
			type="list"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC"
			default=""
			showon="param_lightbox:1">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="zoom">COM_WOWGALLERY_LIGHTBOX_ZOOM</option>
			<option value="fade">COM_WOWGALLERY_LIGHTBOX_FADE</option>
			<option value="slide">COM_WOWGALLERY_LIGHTBOX_SLIDE</option>
			<option value="blossom">COM_WOWGALLERY_LIGHTBOX_BLOSSOM</option>
			<option value="none">COM_WOWGALLERY_LIGHTBOX_NONE</option>
		</field>

		<field name="param_lightbox_duration"
			type="text"
			label="COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION"
			description="COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION_DESC"
			default=""
			hint="COM_WOWGALLERY_INHERITED"
			filter="integer"
			showon="param_lightbox!:0" />

		<field name="param_watermark"
			type="list"
			label="COM_WOWGALLERY_FIELD_WATERMARK"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="watermark_image"
			type="media"
			label="COM_WOWGALLERY_FIELD_WATERMARK_IMAGE"
			description="COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC"
			hint="Leer = Vererbt." />

		<field name="watermark_text"
			type="text"
			label="COM_WOWGALLERY_FIELD_WATERMARK_TEXT"
			description="COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC"
			default=""
			hint="Leer = Vererbt." />

		<field name="watermark_opacity"
			type="text"
			label="COM_WOWGALLERY_FIELD_WATERMARK_OPACITY"
			description="COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC"
			default=""
			filter="integer"
			hint="0-100. Leer = Vererbt." />
	</fieldset>

	<fieldset name="advanced"
		label="COM_WOWGALLERY_ADVANCED_SETTINGS">

		<field name="manage_images"
			type="manageimages"
			label="COM_WOWGALLERY_MANAGE_IMAGES" />

		<field name="password"
			type="password"
			label="COM_WOWGALLERY_FIELD_PASSWORD"
			description="COM_WOWGALLERY_FIELD_PASSWORD_DESC"
			size="40" />

		<field name="smart_filter"
			type="textarea"
			label="COM_WOWGALLERY_FIELD_SMART_FILTER"
			description="COM_WOWGALLERY_FIELD_SMART_FILTER_DESC"
			rows="5"
			cols="50"
			filter="raw" />

		<field name="param_download"
			type="list"
			label="COM_WOWGALLERY_FIELD_DOWNLOAD"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="param_keyboard"
			type="list"
			label="COM_WOWGALLERY_FIELD_KEYBOARD"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

		<field name="param_social_share"
			type="list"
			label="COM_WOWGALLERY_FIELD_SOCIAL_SHARE"
			default="">
			<option value="">COM_WOWGALLERY_INHERITED</option>
			<option value="1">JYES</option>
			<option value="0">JNO</option>
		</field>

	</fieldset>
</form>


=== END OF FILE ===



--- FILE: admin/forms/filter_images.xml ---

<?php echo '<?xml version="1.0" encoding="utf-8"?>'; ?>
<form>
	<fields name="filter">
		<field
			name="search"
			type="text"
			label="COM_WOWGALLERY_FILTER_SEARCH_DESC"
			hint="JSEARCH_FILTER"
		/>

		<field
			name="published"
			type="status"
			label="JOPTION_SELECT_PUBLISHED"
			onchange="this.form.submit();"
			>
			<option value="">JOPTION_SELECT_PUBLISHED</option>
		</field>

		<field
			name="album_id"
			type="sql"
			query="SELECT id AS value, title AS text FROM #__wowgallery_albums ORDER BY title ASC"
			label="COM_WOWGALLERY_FILTER_ALBUM"
			onchange="this.form.submit();"
			>
			<option value="">- Alle Alben -</option>
		</field>
	</fields>

	<fields name="list">
		<field
			name="fullordering"
			type="list"
			label="JGLOBAL_SORT_BY"
			default="a.album_id ASC, a.ordering ASC"
			onchange="this.form.submit();"
			>
			<option value="">JGLOBAL_SORT_BY</option>
			<option value="a.ordering ASC">JGRID_HEADING_ORDERING_ASC</option>
			<option value="a.ordering DESC">JGRID_HEADING_ORDERING_DESC</option>
			<option value="a.published ASC">JSTATUS_ASC</option>
			<option value="a.published DESC">JSTATUS_DESC</option>
			<option value="a.title ASC">COM_WOWGALLERY_FIELD_TITLE_ASC</option>
			<option value="a.title DESC">COM_WOWGALLERY_FIELD_TITLE_DESC</option>
			<option value="a.album_id ASC">COM_WOWGALLERY_ALBUM_ASC</option>
			<option value="a.album_id DESC">COM_WOWGALLERY_ALBUM_DESC</option>
			<option value="a.id ASC">JGRID_HEADING_ID_ASC</option>
			<option value="a.id DESC">JGRID_HEADING_ID_DESC</option>
		</field>

		<field
			name="limit"
			type="limitbox"
			label="JGLOBAL_LIST_LIMIT"
			default="25"
			onchange="this.form.submit();"
		/>
	</fields>
</form>


=== END OF FILE ===



--- FILE: admin/forms/image.xml ---

<?xml version="1.0" encoding="utf-8"?>
<form>
	<fieldset name="image"
		label="COM_WOWGALLERY_IMAGE_DETAILS">

		<field name="id"
			type="hidden"
			default="0" />

		<field name="filename"
			type="text"
			label="COM_WOWGALLERY_FIELD_FILENAME"
			readonly="true"
			size="60" />

		<field name="title"
			type="text"
			label="COM_WOWGALLERY_FIELD_TITLE"
			description="COM_WOWGALLERY_FIELD_TITLE_DESC"
			filter="safehtml"
			size="60" />

		<field name="description"
			type="editor"
			label="COM_WOWGALLERY_FIELD_DESCRIPTION"
			filter="safehtml"
			buttons="true"
			hide="readmore,pagebreak"
			width="100%" />

		<field name="published"
			type="radio"
			label="JSTATUS"
			default="1"
			class="btn-group">
			<option value="1">JPUBLISHED</option>
			<option value="0">JUNPUBLISHED</option>
		</field>

		<field name="tags"
			type="sql"
			label="COM_WOWGALLERY_FIELD_TAGS"
			query="SELECT id AS value, title AS text FROM #__wowgallery_tags ORDER BY title ASC"
			multiple="true"
			layout="joomla.form.field.list-fancy-select"
			>
		</field>

		<field name="thumbnail_path"
			type="hidden" />

	</fieldset>
</form>


=== END OF FILE ===



--- FILE: admin/forms/tag.xml ---

<?xml version="1.0" encoding="utf-8"?>
<form>
	<fieldset name="details">
		<field name="id" type="hidden" default="0" />
		<field name="title" type="text" label="JGLOBAL_TITLE" required="true" class="input-xxlarge input-large-text" />
		<field name="alias" type="text" label="JFIELD_ALIAS_LABEL" description="JFIELD_ALIAS_DESC" />
		<field name="published" type="radio" label="JSTATUS" default="1" class="btn-group btn-group-yesno">
			<option value="1">JPUBLISHED</option>
			<option value="0">JUNPUBLISHED</option>
		</field>
	</fieldset>
</form>


=== END OF FILE ===



--- FILE: admin/language/de-DE/com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderne Bildergalerie mit Justified Grid, Masonry, Slider und Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Album erfolgreich gespeichert."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Fehler beim Speichern des Albums."
COM_WOWGALLERY_ALBUM_DELETED="Album erfolgreich gelöscht."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Fehler beim Löschen des Albums."
COM_WOWGALLERY_SYNC_TRIGGERED="Synchronisation für Album #%d gestartet."
COM_WOWGALLERY_SYNC_COMPLETE="%d neue Bilder synchronisiert."
COM_WOWGALLERY_SYNC_ERROR="Fehler bei der Synchronisation."
COM_WOWGALLERY_NO_ALBUMS="Noch keine Alben vorhanden."
COM_WOWGALLERY_NEW_ALBUM="Neues Album"
COM_WOWGALLERY_EDIT_ALBUM="Album bearbeiten"
COM_WOWGALLERY_ALBUMS="Alben"
COM_WOWGALLERY_FIELD_TITLE="Titel"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Übergeordnetes Album"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Kein übergeordnetes Album -"
COM_WOWGALLERY_FIELD_FOLDER="Ordnerpfad"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Pfad relativ zum Joomla-Root, z.B. images/galerie/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Beschreibung"
COM_WOWGALLERY_FIELD_COVER="Cover-Bild"
COM_WOWGALLERY_FIELD_COVER_AUTO="Cover automatisch wählen"
COM_WOWGALLERY_FIELD_PUBLISHED="Veröffentlicht"
COM_WOWGALLERY_FIELD_LAYOUT="Layout"
COM_WOWGALLERY_IMAGE_COUNT="%d Bilder"
COM_WOWGALLERY_LAST_SYNC="Letzte Sync"
COM_WOWGALLERY_NEVER="Nie"
COM_WOWGALLERY_BTN_SYNC="Synchronisieren"
COM_WOWGALLERY_BTN_SAVE="Speichern"
COM_WOWGALLERY_BTN_DELETE="Löschen"
COM_WOWGALLERY_BTN_BACK="Zurück"
COM_WOWGALLERY_CONFIRM_DELETE="Dieses Album und alle zugehörigen Bilddaten wirklich löschen?"
COM_WOWGALLERY_ALBUM_DETAILS="Album-Details"
COM_WOWGALLERY_CASCADING_SETTINGS="Darstellungs-Einstellungen (Cascading)"
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Wasserzeichen auf Lightbox-Bildern aktivieren."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Pfad zu einem transparenten PNG-Wasserzeichen."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Deckkraft des Wasserzeichens (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Text für das Wasserzeichen (falls kein Bild gewählt)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Raster)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_NO_IMAGES_SYNCED="Dieses Album enthält noch keine Bilder. Wähle oben einen Ordnerpfad und klicke auf 'Synchronisieren'."
COM_WOWGALLERY_INFO="Album-Informationen"
COM_WOWGALLERY_BACK_TO_LIST="Zurück zur Übersicht"
COM_WOWGALLERY_SYNC="Synchronisieren"
COM_WOWGALLERY_COVER="Titelbild"
COM_WOWGALLERY_ACTIONS="Aktionen"
COM_WOWGALLERY_IN="in"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Bildformat (Thumbnails)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Format der generierten Vorschaubilder. WebP ist moderner und kleiner, JPEG wird von allen Servern unterstützt."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Thumbnails neu erstellen"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Alle Vorschaubilder für dieses Album löschen und komplett neu generieren? (Dies kann bei vielen Bildern einen Moment dauern)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Vorschaubilder wurden erfolgreich neu generiert."
COM_WOWGALLERY_CAPTIONS_HOVER="Beim Drüberfahren (Hover)"
COM_WOWGALLERY_CAPTIONS_BELOW="Unter dem Bild"
COM_WOWGALLERY_CAPTIONS_NONE="Verbergen"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Hover-Effekt"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Der visuelle Effekt beim Überfahren des Thumbnails mit der Maus."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Standard)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Graustufe zu Farbe"
COM_WOWGALLERY_HOVER_BLUR="Unschärfe (Blur) zu Scharf"
COM_WOWGALLERY_HOVER_LIFT="Bild anheben (Lift)"
COM_WOWGALLERY_HOVER_FOCUS="Fokus (Andere abdunkeln)"
COM_WOWGALLERY_HOVER_TILT="3D Kipp-Effekt (Tilt)"
COM_WOWGALLERY_HOVER_IRIS="Iris (Spotlight)"
COM_WOWGALLERY_HOVER_FLASH="Flash (Glanz-Effekt)"
COM_WOWGALLERY_HOVER_NONE="Kein Effekt (Sofort)"
COM_WOWGALLERY_FIELD_PAGINATION="Paginierung"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Art der Paginierung, wenn viele Bilder vorhanden sind."
COM_WOWGALLERY_PAGINATION_NONE="Alle Bilder laden (Keine Paginierung)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Mehr laden (Ajax Button)"
COM_WOWGALLERY_PAGINATION_INFINITE="Lazy Loading (Infinite Scroll)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Social Share Buttons"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Teilen-Buttons (Facebook, X, WhatsApp) in der Lightbox anzeigen."

COM_WOWGALLERY_FIELD_LIMIT="Max. Bilder im Album"
COM_WOWGALLERY_FIELD_LIMIT_DESC="Maximale Anzahl angezeigter Bilder im gesamten Album (0 = unbegrenzt)."

COM_WOWGALLERY_FIELD_STEP="Bilder pro Ladeschritt"
COM_WOWGALLERY_FIELD_STEP_DESC="Anzahl der Bilder, die pro Schritt nachgeladen werden (0 = alle)."

COM_WOWGALLERY_FIELD_ROW_HEIGHT="Reihenhöhe (Justified)"
COM_WOWGALLERY_FIELD_ROW_HEIGHT_DESC="Die Ziel-Höhe der Bilder in Pixeln für das Justified-Layout. Höherer Wert = Größere Bilder. Standard ist 280."

COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION="Animations-Dauer (ms)"
COM_WOWGALLERY_FIELD_LIGHTBOX_DURATION_DESC="Die Geschwindigkeit der Öffnen-/Schließen-Animation in Millisekunden. Standard ist 333. Höherer Wert = Langsamer."

COM_WOWGALLERY_ROW_HEIGHT_1="Sehr klein (ca. 150px)"
COM_WOWGALLERY_ROW_HEIGHT_2="Klein (ca. 200px)"
COM_WOWGALLERY_ROW_HEIGHT_3="Normal (ca. 280px)"
COM_WOWGALLERY_ROW_HEIGHT_4="Groß (ca. 350px)"
COM_WOWGALLERY_ROW_HEIGHT_5="Sehr groß (ca. 450px)"

COM_WOWGALLERY_FIELD_QUALITY_JPG="JPEG-Qualität"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Kompressionsqualität für JPEG-Thumbnails (10-100). Standard ist 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="WebP-Qualität"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Kompressionsqualität für WebP-Thumbnails (10-100). Standard ist 82."
COM_WOWGALLERY_ORDER_NAME="Nach Dateiname"
COM_WOWGALLERY_ORDER_DATE="Nach Aufnahmedatum (EXIF)"
COM_WOWGALLERY_ORDER_CUSTOM="Manuell (Drag & Drop)"
COM_WOWGALLERY_CONFIG_DESC="Globale Standardeinstellungen für alle Alben. Diese können pro Album überschrieben werden."
COM_WOWGALLERY_CONFIG_LABEL="Globale Galerie-Einstellungen"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Bildunterschriften anzeigen (Hover oder Unterhalb)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Anzahl der Spalten für Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Ausgewähltes Cover-Bild"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Download-Button in der Lightbox anzeigen."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Ordnerpfad"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Pfad relativ zum Joomla-Root, z.B. images/galerie/2026. Wenn leer, werden Bilder nicht automatisch synchronisiert."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Tastatur-Navigation in der Lightbox (Pfeiltasten)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Wähle das Anzeige-Layout."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Bilder in einer Vollbild-Lightbox (PhotoSwipe) öffnen."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Maximale Anzahl angezeigter Bilder. 0 = unbegrenzt."
COM_WOWGALLERY_FIELD_ORDER_DESC="Wie sollen die Bilder sortiert werden?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Größe der generierten Thumbnails. Wird nur noch von veralteten Browsern als Fallback genutzt, moderne Geräte wählen die Größe vollautomatisch."

COM_WOWGALLERY_FIELD_SIZE_S="Klein (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Mittel (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Groß (800px)"
COM_WOWGALLERY_SIZE_SMALL="Klein (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Mittel (400px)"
COM_WOWGALLERY_SIZE_LARGE="Groß (800px)"
COM_WOWGALLERY_SIZE_XLARGE="Sehr Groß (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Lightbox-Effekt"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Der visuelle Übergang, wenn sich die Lightbox öffnet."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Standard)"
COM_WOWGALLERY_EFFECT_NONE="Kein Effekt"
COM_WOWGALLERY_FIELD_CAPTIONS="Bildunterschriften"
COM_WOWGALLERY_FIELD_DOWNLOAD="Download-Button"
COM_WOWGALLERY_FIELD_WATERMARK="Wasserzeichen"
COM_WOWGALLERY_FIELD_KEYBOARD="Keyboard-Navigation"
COM_WOWGALLERY_FIELD_ORDER="Sortierung"
COM_WOWGALLERY_ORDER_RANDOM="Zufällig"
COM_WOWGALLERY_INHERITED="(Vererbt)"

COM_WOWGALLERY_FIELD_COLUMNS="Spalten"
COM_WOWGALLERY_FIELD_SIZE="Thumbnail-Größe (Fallback)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Wasserzeichen-Bild"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Wasserzeichen-Text"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Wasserzeichen-Deckkraft"
COM_WOWGALLERY_ALIAS_AUTO="Wird automatisch generiert"
COM_WOWGALLERY_NO_PARENT="- Kein übergeordnetes Album -"
COM_WOWGALLERY_CASCADING_HINT="Lasse die Felder auf '(Vererbt)', um die globalen Einstellungen aus den Optionen zu nutzen."
COM_WOWGALLERY_IMAGES="Bilder"
COM_WOWGALLERY_COVER_AUTO_DESC="Wählt beim Synchronisieren automatisch das erste Querformat-Bild als Cover."
COM_WOWGALLERY_FIELD_COLOR_BG="Hintergrundfarbe (Karte)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Hintergrundfarbe für das Kartenelement. Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Textfarbe (Text unten)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Textfarbe für die Bildunterschrift (Modus: Unter dem Bild). Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Hintergrundfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Hintergrundfarbe für das Overlay (Modus: Hover). Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Textfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Textfarbe für die Bildunterschrift im Overlay. Leer für Standard."
COM_WOWGALLERY_HEADING_COLORS="Farb-Einstellungen"
COM_WOWGALLERY_HEADING_WATERMARK="Wasserzeichen"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Keinen Ordner synchronisieren -"
COM_WOWGALLERY_IMAGE_MISSING="Fehlt"
COM_WOWGALLERY_SELECT_ALL="Alle auswählen"
COM_WOWGALLERY_SELECT_ALL_SHORT="Alle"
COM_WOWGALLERY_PUBLISH_SELECTED="Markierte veröffentlichen"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Markierte verstecken"
COM_WOWGALLERY_DELETE_SELECTED="Markierte löschen"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Möchtest du die markierten Bilder wirklich löschen (inkl. Dateien)?"
COM_WOWGALLERY_TIP_HEADER="Tipp zur Einbindung:"
COM_WOWGALLERY_TIP_TEXT="Kopiere den Shortcode {wowgallery id=X} (wobei X die ID des Albums ist) und füge ihn in einen beliebigen Beitrag (Artikel) oder in ein "Eigenes Modul" ein, um die Galerie im Frontend anzuzeigen!"
COM_WOWGALLERY_GUIDE_HEADER="Kurzanleitung: WowGallery in Beiträgen nutzen"
COM_WOWGALLERY_GUIDE_INTRO="Nutze die folgenden Shortcodes in deinen Joomla-Beiträgen, um Galerien anzuzeigen. Das WowGallery Inhalts-Plugin muss dafür aktiviert sein!"
COM_WOWGALLERY_GUIDE_3_METHODS="Die 3 Haupt-Methoden"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Per Album-ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Zeigt Album #12 (Werte aus dem Backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Per Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Sicher, falls sich IDs mal ändern."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Spontan-Ordner"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Liest direkt einen Ordner aus (relativ zu images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Alle verfügbaren Parameter-Overrides"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Du kannst diese Parameter beliebig an den Shortcode anhängen, um die Backend-Einstellungen (Global & Album) nur für diesen einen Beitrag zu überschreiben."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parameter"
COM_WOWGALLERY_GUIDE_VALUES_COL="Mögliche Werte"
COM_WOWGALLERY_GUIDE_DESC_COL="Beschreibung"
COM_WOWGALLERY_GUIDE_PRIORITY="Wichtig zu wissen: Einstellungen werden in dieser Reihenfolge priorisiert: 1. Shortcode-Angaben -> 2. Album-Einstellungen -> 3. Globale Konfiguration (Optionen)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Bestimmt das Darstellungsraster der Galerie."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Aktiviert das in den Optionen hinterlegte Wasserzeichen auf den Originalbildern."

COM_WOWGALLERY_EFFECT_FADE="Überblenden (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Überblenden (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Hochschieben (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Hochschieben (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Aufblühen (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Aufblühen (Blossom)"
COM_WOWGALLERY_CONFIGURATION="WowGallery Konfiguration"

COM_WOWGALLERY_FIELD_TITLE_DESC="HTML-Code (wie &lt;span&gt; oder &lt;strong&gt;) ist erlaubt."
COM_WOWGALLERY_FIELD_SUB_TITLE="Weitere Überschrift (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Wird im Einzel-Album unter der Hauptüberschrift angezeigt. HTML-Code ist erlaubt."

COM_WOWGALLERY_FIELD_COLOR_BG="Hintergrundfarbe (Karte)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Hintergrundfarbe für das Kartenelement. Leer für Standard/Vererbt."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Textfarbe (Text unten)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Textfarbe für die Bildunterschrift (Modus: Unter dem Bild). Leer für Standard/Vererbt."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Hintergrundfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Hintergrundfarbe für das Overlay (Modus: Hover). Leer für Standard/Vererbt."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Textfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Textfarbe für die Bildunterschrift im Overlay. Leer für Standard/Vererbt."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Album nicht gefunden."
COM_WOWGALLERY_ERROR_LOADING="Fehler beim Laden der Galerie: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Album nicht gefunden oder kein Ordnerpfad konfiguriert."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s Bilder veröffentlicht."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s Bilder versteckt."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s Bilder erfolgreich gelöscht."
COM_WOWGALLERY_NO_COVER="Kein Cover"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Bilder"


=== END OF FILE ===



--- FILE: admin/language/de-DE/com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderne Bildergalerie mit Justified Grid, Masonry, Slider und Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Überblenden (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Überblenden (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Hochschieben (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Hochschieben (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Aufblühen (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Aufblühen (Blossom)"

COM_WOWGALLERY_CONFIGURATION="WowGallery Konfiguration"


=== END OF FILE ===



--- FILE: admin/language/en-GB/en-GB.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Modern image gallery with Justified Grid, Masonry, Slider and Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Album successfully saved."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Error saving album."
COM_WOWGALLERY_ALBUM_DELETED="Album successfully deleted."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Error deleting album."
COM_WOWGALLERY_SYNC_TRIGGERED="Synchronization started for album #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d new images synchronized."
COM_WOWGALLERY_SYNC_ERROR="Error during synchronization."
COM_WOWGALLERY_NO_ALBUMS="No albums found."

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Hover Effect"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Visual effect when hovering over thumbnails."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Default)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Grayscale to Color"
COM_WOWGALLERY_HOVER_BLUR="Blur to Sharp"
COM_WOWGALLERY_HOVER_SLIDE="Overlay Slide-In"
COM_WOWGALLERY_FIELD_PAGINATION="Pagination"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Type of pagination when many images are present."
COM_WOWGALLERY_PAGINATION_NONE="Load all (No Pagination)"
COM_WOWGALLERY_PAGINATION_PAGES="Pages (Pagination)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Load More (Ajax Button)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Social Share Buttons"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Show share buttons (Facebook, X, WhatsApp) in the lightbox."
COM_WOWGALLERY_NEW_ALBUM="New Album"
COM_WOWGALLERY_EDIT_ALBUM="Edit Album"
COM_WOWGALLERY_ALBUMS="Albums"
COM_WOWGALLERY_FIELD_TITLE="Title"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Parent Album"
COM_WOWGALLERY_FIELD_PARENT_NONE="- No Parent Album -"
COM_WOWGALLERY_FIELD_FOLDER="Folder Path"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Path relative to Joomla root, e.g. images/gallery/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Description"
COM_WOWGALLERY_FIELD_COVER="Cover Image"
COM_WOWGALLERY_FIELD_COVER_AUTO="Select cover automatically"
COM_WOWGALLERY_FIELD_PUBLISHED="Published"
COM_WOWGALLERY_FIELD_LAYOUT="Layout"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carousel)"
COM_WOWGALLERY_FIELD_COLUMNS="Columns"
COM_WOWGALLERY_FIELD_SIZE="Thumbnail Size (Fallback)"
COM_WOWGALLERY_FIELD_SIZE_S="Small (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Medium (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Large (800px)"
COM_WOWGALLERY_SIZE_SMALL="Small (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medium (400px)"
COM_WOWGALLERY_SIZE_LARGE="Large (800px)"
COM_WOWGALLERY_SIZE_XLARGE="X-Large (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Lightbox Effect"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Visual transition when opening the lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Premium Soft Scale)"
COM_WOWGALLERY_EFFECT_NONE="No Effect (Instant)"
COM_WOWGALLERY_FIELD_CAPTIONS="Captions"
COM_WOWGALLERY_FIELD_DOWNLOAD="Download Button"
COM_WOWGALLERY_FIELD_WATERMARK="Watermark"
COM_WOWGALLERY_FIELD_KEYBOARD="Keyboard Navigation"
COM_WOWGALLERY_FIELD_ORDER="Ordering"
COM_WOWGALLERY_FIELD_ORDER_NAME="By Filename"
COM_WOWGALLERY_FIELD_ORDER_DATE="By Date Taken (EXIF)"
COM_WOWGALLERY_FIELD_ORDER_RANDOM="Random"
COM_WOWGALLERY_FIELD_ORDER_CUSTOM="Manual (Drag & Drop)"
COM_WOWGALLERY_FIELD_LIMIT="Max Images (0 = all)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Watermark Image"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Watermark Text"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Watermark Opacity"
COM_WOWGALLERY_INHERITED="(Inherited)"
COM_WOWGALLERY_IMAGES="Images"
COM_WOWGALLERY_IMAGE_COUNT="%d Images"
COM_WOWGALLERY_LAST_SYNC="Last Sync"
COM_WOWGALLERY_NEVER="Never"
COM_WOWGALLERY_BTN_SYNC="Synchronize"
COM_WOWGALLERY_BTN_SAVE="Save"
COM_WOWGALLERY_BTN_DELETE="Delete"
COM_WOWGALLERY_BTN_BACK="Back"
COM_WOWGALLERY_CONFIRM_DELETE="Really delete this album and all associated image data?"
COM_WOWGALLERY_ALBUM_DETAILS="Album Details"
COM_WOWGALLERY_CASCADING_SETTINGS="Display Settings (Cascading)"
COM_WOWGALLERY_CONFIG_DESC="Global default settings for all albums. Can be overridden per album."
COM_WOWGALLERY_CONFIG_LABEL="Global Gallery Settings"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Show image captions (Hover or Below)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Number of columns for Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Selected Cover Image"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Show download button in lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Folder Path"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Path relative to Joomla root. If empty, images won't auto-sync."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Keyboard navigation in lightbox (arrow keys)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Select the display layout."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Open images in a fullscreen lightbox (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Maximum number of images to display. 0 = unlimited."
COM_WOWGALLERY_FIELD_ORDER_DESC="How should the images be ordered?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Size of generated thumbnails. Used only as fallback for older browsers."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Enable watermark on lightbox images."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Path to a transparent PNG watermark."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Opacity of the watermark (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Text for watermark (if no image is selected)."
COM_WOWGALLERY_LAYOUT_GRID="Grid"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carousel)"
COM_WOWGALLERY_NO_PARENT="- No Parent Album -"
COM_WOWGALLERY_ORDER_CUSTOM="Manual (Drag & Drop)"
COM_WOWGALLERY_ORDER_DATE="By Date Taken (EXIF)"
COM_WOWGALLERY_ORDER_NAME="By Filename"
COM_WOWGALLERY_ORDER_RANDOM="Random"
COM_WOWGALLERY_SIZE_LARGE="Large (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medium (400px)"
COM_WOWGALLERY_SIZE_SMALL="Small (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Generated automatically"
COM_WOWGALLERY_CASCADING_HINT="Leave fields at '(Inherited)' to use global component settings."
COM_WOWGALLERY_COVER_AUTO_DESC="Automatically selects the first landscape image as cover during sync."
COM_WOWGALLERY_NO_IMAGES_SYNCED="This album has no images yet. Select a folder path above and click 'Synchronize'."
COM_WOWGALLERY_INFO="Album Information"
COM_WOWGALLERY_BACK_TO_LIST="Back to List"
COM_WOWGALLERY_SYNC="Synchronize"
COM_WOWGALLERY_COVER="Cover"
COM_WOWGALLERY_ACTIONS="Actions"
COM_WOWGALLERY_IN="in"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Image Format (Thumbnails)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Format of generated thumbnails. WebP is modern and smaller, JPEG is universally supported."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Rebuild Thumbnails"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Delete all thumbnails for this album and completely rebuild them? (This may take a moment for large albums)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Thumbnails were successfully rebuilt."
COM_WOWGALLERY_CAPTIONS_HOVER="On Hover (Overlay)"
COM_WOWGALLERY_CAPTIONS_BELOW="Below Image"
COM_WOWGALLERY_CAPTIONS_NONE="Hide"

COM_WOWGALLERY_FIELD_QUALITY_JPG="JPEG Quality"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Compression quality for JPEG thumbnails (10-100). Default is 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="WebP Quality"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Compression quality for WebP thumbnails (10-100). Default is 82."

COM_WOWGALLERY_FIELD_COLOR_BG="Hintergrundfarbe (Karte)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Hintergrundfarbe für das Kartenelement. Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Textfarbe (Text unten)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Textfarbe für die Bildunterschrift (Modus: Unter dem Bild). Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Hintergrundfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Hintergrundfarbe für das Overlay (Modus: Hover). Leer für Standard."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Textfarbe (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Textfarbe für die Bildunterschrift im Overlay. Leer für Standard."
COM_WOWGALLERY_HEADING_COLORS="Color Settings"
COM_WOWGALLERY_HEADING_WATERMARK="Wasserzeichen"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Keinen Ordner synchronisieren -"
COM_WOWGALLERY_IMAGE_MISSING="Fehlt"
COM_WOWGALLERY_SELECT_ALL="Alle auswählen"
COM_WOWGALLERY_SELECT_ALL_SHORT="Alle"
COM_WOWGALLERY_PUBLISH_SELECTED="Markierte veröffentlichen"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Markierte verstecken"
COM_WOWGALLERY_DELETE_SELECTED="Markierte löschen"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Möchtest du die markierten Bilder wirklich löschen (inkl. Dateien)?"
COM_WOWGALLERY_TIP_HEADER="Tipp zur Einbindung:"
COM_WOWGALLERY_TIP_TEXT="Kopiere den Shortcode {wowgallery id=X} (wobei X die ID des Albums ist) und füge ihn in einen beliebigen Beitrag (Artikel) oder in ein "Eigenes Modul" ein, um die Galerie im Frontend anzuzeigen!"
COM_WOWGALLERY_GUIDE_HEADER="Kurzanleitung: WowGallery in Beiträgen nutzen"
COM_WOWGALLERY_GUIDE_INTRO="Nutze die folgenden Shortcodes in deinen Joomla-Beiträgen, um Galerien anzuzeigen. Das WowGallery Inhalts-Plugin muss dafür aktiviert sein!"
COM_WOWGALLERY_GUIDE_3_METHODS="Die 3 Haupt-Methoden"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Per Album-ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Zeigt Album #12 (Werte aus dem Backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Per Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Sicher, falls sich IDs mal ändern."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Spontan-Ordner"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Liest direkt einen Ordner aus (relativ zu images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Alle verfügbaren Parameter-Overrides"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Du kannst diese Parameter beliebig an den Shortcode anhängen, um die Backend-Einstellungen (Global & Album) nur für diesen einen Beitrag zu überschreiben."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parameter"
COM_WOWGALLERY_GUIDE_VALUES_COL="Mögliche Werte"
COM_WOWGALLERY_GUIDE_DESC_COL="Beschreibung"
COM_WOWGALLERY_GUIDE_PRIORITY="Wichtig zu wissen: Einstellungen werden in dieser Reihenfolge priorisiert: 1. Shortcode-Angaben -> 2. Album-Einstellungen -> 3. Globale Konfiguration (Optionen)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Bestimmt das Darstellungsraster der Galerie."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Aktiviert das in den Optionen hinterlegte Wasserzeichen auf den Originalbildern."

COM_WOWGALLERY_EFFECT_FADE="Fade"
COM_WOWGALLERY_LIGHTBOX_FADE="Fade"

COM_WOWGALLERY_EFFECT_SLIDE="Slide Up"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Slide Up"

COM_WOWGALLERY_EFFECT_BLOSSOM="Blossom"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Blossom"

COM_WOWGALLERY_CONFIGURATION="WowGallery Configuration"

COM_WOWGALLERY_FIELD_TITLE_DESC="HTML code (like &lt;span&gt; or &lt;strong&gt;) is allowed."
COM_WOWGALLERY_FIELD_SUB_TITLE="Additional Heading (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Displayed in the single album below the main heading. HTML code is allowed."

COM_WOWGALLERY_FIELD_COLOR_BG="Background Color (Card)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Background color for the card element. Leave empty for default/inherited."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Text Color (Text Below)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Text color for the caption (Mode: Below image). Leave empty for default/inherited."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Background Color (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Background color for the overlay (Mode: Hover). Leave empty for default/inherited."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Text Color (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Text color for the caption in the overlay. Leave empty for default/inherited."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Album not found."
COM_WOWGALLERY_ERROR_LOADING="Error loading gallery: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Album not found or no folder path configured."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s images published."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s images hidden."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s images successfully deleted."
COM_WOWGALLERY_NO_COVER="No Cover"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Images"


=== END OF FILE ===



--- FILE: admin/language/en-GB/en-GB.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Modern image gallery with Justified Grid, Masonry, Slider and Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Fade"
COM_WOWGALLERY_LIGHTBOX_FADE="Fade"

COM_WOWGALLERY_EFFECT_SLIDE="Slide Up"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Slide Up"

COM_WOWGALLERY_EFFECT_BLOSSOM="Blossom"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Blossom"

COM_WOWGALLERY_CONFIGURATION="WowGallery Configuration"


=== END OF FILE ===



--- FILE: admin/language/es-ES/es-ES.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galería de imágenes moderna con Justified Grid, Masonry, Slider y Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Álbum guardado correctamente."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Error al guardar el álbum."
COM_WOWGALLERY_ALBUM_DELETED="Álbum eliminado correctamente."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Error al eliminar el álbum."
COM_WOWGALLERY_SYNC_TRIGGERED="Sincronización iniciada para el álbum #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d nuevas imágenes sincronizadas."
COM_WOWGALLERY_SYNC_ERROR="Error durante la sincronización."
COM_WOWGALLERY_NO_ALBUMS="No se encontraron álbumes."
COM_WOWGALLERY_NEW_ALBUM="Nuevo álbum"
COM_WOWGALLERY_EDIT_ALBUM="Editar álbum"
COM_WOWGALLERY_ALBUMS="Álbumes"
COM_WOWGALLERY_FIELD_TITLE="Título"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Álbum principal"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Ningún álbum principal -"
COM_WOWGALLERY_FIELD_FOLDER="Ruta de la carpeta"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Ruta relativa a la raíz de Joomla, p. ej., images/galeria/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Descripción"
COM_WOWGALLERY_FIELD_COVER="Imagen de portada"
COM_WOWGALLERY_FIELD_COVER_AUTO="Seleccionar portada automáticamente"
COM_WOWGALLERY_FIELD_PUBLISHED="Publicado"
COM_WOWGALLERY_FIELD_LAYOUT="Diseño"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid (Cuadrícula)"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carrusel)"
COM_WOWGALLERY_FIELD_COLUMNS="Columnas"
COM_WOWGALLERY_FIELD_SIZE="Tamaño de miniatura (Fallback)"
COM_WOWGALLERY_FIELD_SIZE_S="Pequeño (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Mediano (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Grande (800px)"
COM_WOWGALLERY_SIZE_SMALL="Pequeño (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Mediano (400px)"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_XLARGE="Muy grande (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Efecto de Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Transición visual al abrir la lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Escala suave)"
COM_WOWGALLERY_EFFECT_NONE="Sin efecto (Instantáneo)"
COM_WOWGALLERY_FIELD_CAPTIONS="Leyendas de imagen"
COM_WOWGALLERY_FIELD_DOWNLOAD="Botón de descarga"
COM_WOWGALLERY_FIELD_WATERMARK="Marca de agua"
COM_WOWGALLERY_FIELD_KEYBOARD="Navegación por teclado"
COM_WOWGALLERY_FIELD_ORDER="Orden"
COM_WOWGALLERY_ORDER_NAME="Por nombre de archivo"
COM_WOWGALLERY_ORDER_DATE="Por fecha (EXIF)"
COM_WOWGALLERY_ORDER_RANDOM="Aleatorio"
COM_WOWGALLERY_ORDER_CUSTOM="Manual (Arrastrar y soltar)"
COM_WOWGALLERY_FIELD_LIMIT="Máximo de imágenes (0 = todas)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Imagen de marca de agua"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Texto de marca de agua"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Opacidad de marca de agua"
COM_WOWGALLERY_INHERITED="(Heredado)"
COM_WOWGALLERY_IMAGES="Imágenes"
COM_WOWGALLERY_IMAGE_COUNT="%d Imágenes"
COM_WOWGALLERY_LAST_SYNC="Última sincronización"
COM_WOWGALLERY_NEVER="Nunca"
COM_WOWGALLERY_BTN_SYNC="Sincronizar"
COM_WOWGALLERY_BTN_SAVE="Guardar"
COM_WOWGALLERY_BTN_DELETE="Eliminar"
COM_WOWGALLERY_BTN_BACK="Volver"
COM_WOWGALLERY_CONFIRM_DELETE="¿Realmente desea eliminar este álbum y todos los datos de imágenes asociados?"
COM_WOWGALLERY_ALBUM_DETAILS="Detalles del álbum"
COM_WOWGALLERY_CASCADING_SETTINGS="Configuración de pantalla (Cascada)"
COM_WOWGALLERY_CONFIG_DESC="Configuración predeterminada global para todos los álbumes. Se puede sobrescribir por álbum."
COM_WOWGALLERY_CONFIG_LABEL="Configuración global de la galería"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Mostrar leyendas de imágenes (al pasar el ratón o debajo)."
COM_WOWGALLERY_FIELD_TITLE_DESC="Se permite código HTML (como <span> o <strong>)."
COM_WOWGALLERY_FIELD_SUB_TITLE="Título adicional (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Aparece en el álbum individual debajo del título principal. Se permite código HTML."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Número de columnas para Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Imagen de portada seleccionada"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Mostrar el botón de descarga en la lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Ruta de la carpeta"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Ruta relativa a la raíz de Joomla. Si está vacía, no se sincronizará automáticamente."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Navegación por teclado en la lightbox (teclas de flecha)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Seleccionar el diseño de visualización."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Abrir imágenes en una lightbox a pantalla completa (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Número máximo de imágenes a mostrar. 0 = ilimitado."
COM_WOWGALLERY_FIELD_ORDER_DESC="¿Cómo se deben ordenar las imágenes?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Tamaño de las miniaturas generadas. Solo se usa como respaldo para navegadores antiguos."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Habilitar marca de agua en las imágenes de la lightbox."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Ruta a una marca de agua PNG transparente."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Opacidad de la marca de agua (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Texto para la marca de agua (si no se selecciona imagen)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Cuadrícula)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carrusel)"
COM_WOWGALLERY_NO_PARENT="- Ningún álbum principal -"
COM_WOWGALLERY_ORDER_CUSTOM="Manual (Arrastrar y soltar)"
COM_WOWGALLERY_ORDER_DATE="Por fecha (EXIF)"
COM_WOWGALLERY_ORDER_NAME="Por nombre de archivo"
COM_WOWGALLERY_ORDER_RANDOM="Aleatorio"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Mediano (400px)"
COM_WOWGALLERY_SIZE_SMALL="Pequeño (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Generado automáticamente"
COM_WOWGALLERY_CASCADING_HINT="Deje los campos en '(Heredado)' para usar la configuración global de la componente."
COM_WOWGALLERY_COVER_AUTO_DESC="Selecciona automáticamente la primera imagen apaisada como portada durante la sincronización."
COM_WOWGALLERY_NO_IMAGES_SYNCED="Este álbum aún no tiene imágenes. Seleccione una ruta de carpeta arriba y haga clic en 'Sincronizar'."
COM_WOWGALLERY_INFO="Información del álbum"
COM_WOWGALLERY_BACK_TO_LIST="Volver a la lista"
COM_WOWGALLERY_SYNC="Sincronizar"
COM_WOWGALLERY_COVER="Portada"
COM_WOWGALLERY_ACTIONS="Acciones"
COM_WOWGALLERY_IN="en"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Formato de imagen (Miniaturas)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Formato de las miniaturas generadas. WebP es moderno y más pequeño, JPEG es compatible en todas partes."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Reconstruir miniaturas"
COM_WOWGALLERY_CONFIRM_FORCESYNC="¿Eliminar todas las miniaturas de este álbum y reconstruirlas por completo? (Esto puede tardar un momento)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Miniaturas reconstruidas correctamente."
COM_WOWGALLERY_CAPTIONS_HOVER="Al pasar el ratón (Superposición)"
COM_WOWGALLERY_CAPTIONS_BELOW="Debajo de la imagen"
COM_WOWGALLERY_CAPTIONS_NONE="Ocultar"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Efecto Hover"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Efecto visual al pasar el ratón por encima de las miniaturas."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Por defecto)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Escala de grises a color"
COM_WOWGALLERY_HOVER_BLUR="Desenfocado a nítido"
COM_WOWGALLERY_HOVER_SLIDE="Deslizamiento de superposición"
COM_WOWGALLERY_FIELD_PAGINATION="Paginación"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Tipo de paginación cuando hay muchas imágenes."
COM_WOWGALLERY_PAGINATION_NONE="Cargar todas (Sin paginación)"
COM_WOWGALLERY_PAGINATION_PAGES="Páginas (Paginación clásica)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Cargar más (Botón Ajax)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Botones para compartir"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Mostrar botones para compartir (Facebook, X, WhatsApp) en el Lightbox."

COM_WOWGALLERY_FIELD_QUALITY_JPG="Calidad JPEG"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Calidad de compresión para miniaturas JPEG (10-100). Por defecto es 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="Calidad WebP"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Calidad de compresión para miniaturas WebP (10-100). Por defecto es 82."

COM_WOWGALLERY_FIELD_COLOR_BG="Color de fondo (Tarjeta)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Color de fondo para el elemento de tarjeta. Déjelo vacío para predeterminado."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Color del texto (Texto abajo)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Color del texto para la leyenda. Déjelo vacío para predeterminado."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Color de fondo (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Color de fondo para el overlay. Déjelo vacío para predeterminado."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Color del texto (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Color del texto para la leyenda en el overlay. Déjelo vacío para predeterminado."
COM_WOWGALLERY_HEADING_COLORS="Farb-Einstellungen"
COM_WOWGALLERY_HEADING_WATERMARK="Wasserzeichen"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Keinen Ordner synchronisieren -"
COM_WOWGALLERY_IMAGE_MISSING="Fehlt"
COM_WOWGALLERY_SELECT_ALL="Alle auswählen"
COM_WOWGALLERY_SELECT_ALL_SHORT="Alle"
COM_WOWGALLERY_PUBLISH_SELECTED="Markierte veröffentlichen"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Markierte verstecken"
COM_WOWGALLERY_DELETE_SELECTED="Markierte löschen"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Möchtest du die markierten Bilder wirklich löschen (inkl. Dateien)?"
COM_WOWGALLERY_TIP_HEADER="Tipp zur Einbindung:"
COM_WOWGALLERY_TIP_TEXT="Kopiere den Shortcode {wowgallery id=X} (wobei X die ID des Albums ist) und füge ihn in einen beliebigen Beitrag (Artikel) oder in ein "Eigenes Modul" ein, um die Galerie im Frontend anzuzeigen!"
COM_WOWGALLERY_GUIDE_HEADER="Kurzanleitung: WowGallery in Beiträgen nutzen"
COM_WOWGALLERY_GUIDE_INTRO="Nutze die folgenden Shortcodes in deinen Joomla-Beiträgen, um Galerien anzuzeigen. Das WowGallery Inhalts-Plugin muss dafür aktiviert sein!"
COM_WOWGALLERY_GUIDE_3_METHODS="Die 3 Haupt-Methoden"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Per Album-ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Zeigt Album #12 (Werte aus dem Backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Per Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Sicher, falls sich IDs mal ändern."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Spontan-Ordner"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Liest direkt einen Ordner aus (relativ zu images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Alle verfügbaren Parameter-Overrides"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Du kannst diese Parameter beliebig an den Shortcode anhängen, um die Backend-Einstellungen (Global & Album) nur für diesen einen Beitrag zu überschreiben."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parameter"
COM_WOWGALLERY_GUIDE_VALUES_COL="Mögliche Werte"
COM_WOWGALLERY_GUIDE_DESC_COL="Beschreibung"
COM_WOWGALLERY_GUIDE_PRIORITY="Wichtig zu wissen: Einstellungen werden in dieser Reihenfolge priorisiert: 1. Shortcode-Angaben -> 2. Album-Einstellungen -> 3. Globale Konfiguration (Optionen)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Bestimmt das Darstellungsraster der Galerie."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Aktiviert das in den Optionen hinterlegte Wasserzeichen auf den Originalbildern."

COM_WOWGALLERY_EFFECT_FADE="Desvanecer (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Desvanecer (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Deslizar hacia arriba (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Deslizar hacia arriba (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Florecer (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Florecer (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuración de WowGallery"

COM_WOWGALLERY_ALBUM_NOT_FOUND="Álbum no encontrado."
COM_WOWGALLERY_ERROR_LOADING="Error al cargar la galería: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Álbum no encontrado o sin ruta de carpeta configurada."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s imágenes publicadas."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s imágenes ocultas."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s imágenes eliminadas con éxito."
COM_WOWGALLERY_NO_COVER="Sin portada"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Imágenes"


=== END OF FILE ===



--- FILE: admin/language/es-ES/es-ES.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galería de imágenes moderna con Justified Grid, Masonry, Slider y Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Desvanecer (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Desvanecer (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Deslizar hacia arriba (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Deslizar hacia arriba (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Florecer (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Florecer (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuración de WowGallery"


=== END OF FILE ===



--- FILE: admin/language/fr-FR/fr-FR.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galerie d'images moderne avec Justified Grid, Masonry, Slider et Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Album enregistré avec succès."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Erreur lors de l'enregistrement de l'album."
COM_WOWGALLERY_ALBUM_DELETED="Album supprimé avec succès."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Erreur lors de la suppression de l'album."
COM_WOWGALLERY_SYNC_TRIGGERED="Synchronisation démarrée pour l'album #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d nouvelles images synchronisées."
COM_WOWGALLERY_SYNC_ERROR="Erreur lors de la synchronisation."
COM_WOWGALLERY_NO_ALBUMS="Aucun album trouvé."
COM_WOWGALLERY_NEW_ALBUM="Nouvel album"
COM_WOWGALLERY_EDIT_ALBUM="Modifier l'album"
COM_WOWGALLERY_ALBUMS="Albums"
COM_WOWGALLERY_FIELD_TITLE="Titre"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Album parent"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Aucun album parent -"
COM_WOWGALLERY_FIELD_FOLDER="Chemin du dossier"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Chemin relatif à la racine de Joomla, par ex. images/galerie/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Description"
COM_WOWGALLERY_FIELD_COVER="Image de couverture"
COM_WOWGALLERY_FIELD_COVER_AUTO="Sélectionner la couverture automatiquement"
COM_WOWGALLERY_FIELD_PUBLISHED="Publié"
COM_WOWGALLERY_FIELD_LAYOUT="Mise en page"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid (Grille)"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carrousel)"
COM_WOWGALLERY_FIELD_COLUMNS="Colonnes"
COM_WOWGALLERY_FIELD_SIZE="Taille des miniatures (Secours)"
COM_WOWGALLERY_FIELD_SIZE_S="Petit (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Moyen (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Grand (800px)"
COM_WOWGALLERY_SIZE_SMALL="Petit (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Moyen (400px)"
COM_WOWGALLERY_SIZE_LARGE="Grand (800px)"
COM_WOWGALLERY_SIZE_XLARGE="Très grand (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Effet de la Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Transition visuelle lors de l'ouverture de la lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Mise à l'échelle douce)"
COM_WOWGALLERY_EFFECT_NONE="Aucun effet (Instantané)"
COM_WOWGALLERY_FIELD_CAPTIONS="Légendes"
COM_WOWGALLERY_FIELD_DOWNLOAD="Bouton de téléchargement"
COM_WOWGALLERY_FIELD_WATERMARK="Filigrane"
COM_WOWGALLERY_FIELD_KEYBOARD="Navigation au clavier"
COM_WOWGALLERY_FIELD_ORDER="Ordre"
COM_WOWGALLERY_ORDER_NAME="Par nom de fichier"
COM_WOWGALLERY_ORDER_DATE="Par date (EXIF)"
COM_WOWGALLERY_ORDER_RANDOM="Aléatoire"
COM_WOWGALLERY_ORDER_CUSTOM="Manuel (Glisser-déposer)"
COM_WOWGALLERY_FIELD_LIMIT="Images max (0 = toutes)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Image du filigrane"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Texte du filigrane"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Opacité du filigrane"
COM_WOWGALLERY_INHERITED="(Hérité)"
COM_WOWGALLERY_IMAGES="Images"
COM_WOWGALLERY_IMAGE_COUNT="%d Images"
COM_WOWGALLERY_LAST_SYNC="Dernière synchronisation"
COM_WOWGALLERY_NEVER="Jamais"
COM_WOWGALLERY_BTN_SYNC="Synchroniser"
COM_WOWGALLERY_BTN_SAVE="Enregistrer"
COM_WOWGALLERY_BTN_DELETE="Supprimer"
COM_WOWGALLERY_BTN_BACK="Retour"
COM_WOWGALLERY_CONFIRM_DELETE="Voulez-vous vraiment supprimer cet album et toutes les données d'image associées ?"
COM_WOWGALLERY_ALBUM_DETAILS="Détails de l'album"
COM_WOWGALLERY_CASCADING_SETTINGS="Paramètres d'affichage (En cascade)"
COM_WOWGALLERY_CONFIG_DESC="Paramètres globaux par défaut pour tous les albums. Peuvent être remplacés par album."
COM_WOWGALLERY_CONFIG_LABEL="Paramètres globaux de la galerie"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Afficher les légendes des images (au survol ou en dessous)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Nombre de colonnes pour Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Image de couverture sélectionnée"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Afficher le bouton de téléchargement dans la lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Chemin du dossier"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Chemin relatif à la racine de Joomla. Si vide, pas de synchronisation automatique."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Navigation au clavier dans la lightbox (touches fléchées)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Sélectionner la mise en page."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Ouvrir les images dans une lightbox plein écran (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Nombre maximum d'images à afficher. 0 = illimité."
COM_WOWGALLERY_FIELD_ORDER_DESC="Comment les images doivent-elles être triées ?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Taille des miniatures générées. Utilisé uniquement en secours pour les anciens navigateurs."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Activer le filigrane sur les images de la lightbox."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Chemin vers un filigrane PNG transparent."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Opacité du filigrane (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Texte pour le filigrane (si aucune image n'est sélectionnée)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Grille)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carrousel)"
COM_WOWGALLERY_NO_PARENT="- Aucun album parent -"
COM_WOWGALLERY_ORDER_CUSTOM="Manuel (Glisser-déposer)"
COM_WOWGALLERY_ORDER_DATE="Par date (EXIF)"
COM_WOWGALLERY_ORDER_NAME="Par nom de fichier"
COM_WOWGALLERY_ORDER_RANDOM="Aléatoire"
COM_WOWGALLERY_SIZE_LARGE="Grand (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Moyen (400px)"
COM_WOWGALLERY_SIZE_SMALL="Petit (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Généré automatiquement"
COM_WOWGALLERY_CASCADING_HINT="Laissez les champs sur '(Hérité)' pour utiliser les paramètres globaux du composant."
COM_WOWGALLERY_COVER_AUTO_DESC="Sélectionne automatiquement la première image au format paysage comme couverture lors de la synchronisation."
COM_WOWGALLERY_NO_IMAGES_SYNCED="Cet album n'a pas encore d'images. Sélectionnez un chemin de dossier ci-dessus et cliquez sur 'Synchroniser'."
COM_WOWGALLERY_INFO="Informations sur l'album"
COM_WOWGALLERY_BACK_TO_LIST="Retour à la liste"
COM_WOWGALLERY_SYNC="Synchroniser"
COM_WOWGALLERY_COVER="Couverture"
COM_WOWGALLERY_ACTIONS="Actions"
COM_WOWGALLERY_IN="dans"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Format d'image (Miniatures)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Format des miniatures générées. WebP est moderne et plus léger, JPEG est supporté partout."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Reconstruire les miniatures"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Supprimer toutes les miniatures de cet album et les reconstruire complètement ? (Cela peut prendre un moment)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Miniatures reconstruites avec succès."
COM_WOWGALLERY_CAPTIONS_HOVER="Au survol (Superposition)"
COM_WOWGALLERY_CAPTIONS_BELOW="En dessous de l'image"
COM_WOWGALLERY_CAPTIONS_NONE="Masquer"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Effet au survol"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Effet visuel lors du survol des vignettes."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Défaut)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Niveaux de gris vers couleur"
COM_WOWGALLERY_HOVER_BLUR="Flou vers net"
COM_WOWGALLERY_HOVER_SLIDE="Glissement de la superposition"
COM_WOWGALLERY_FIELD_PAGINATION="Pagination"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Type de pagination quand il y a beaucoup d'images."
COM_WOWGALLERY_PAGINATION_NONE="Tout charger (Pas de pagination)"
COM_WOWGALLERY_PAGINATION_PAGES="Pages (Pagination classique)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Charger plus (Bouton Ajax)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Boutons de partage"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Afficher les boutons de partage (Facebook, X, WhatsApp) dans la Lightbox."

COM_WOWGALLERY_FIELD_QUALITY_JPG="Qualité JPEG"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Qualité de compression pour les miniatures JPEG (10-100). Par défaut 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="Qualité WebP"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Qualité de compression pour les miniatures WebP (10-100). Par défaut 82."

COM_WOWGALLERY_FIELD_COLOR_BG="Couleur de fond (Carte)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Couleur de fond de la carte. Laissez vide pour utiliser la valeur par défaut."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Couleur du texte (Texte en bas)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Couleur du texte de la légende. Laissez vide pour utiliser la valeur par défaut."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Couleur de fond (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Couleur de fond de l'overlay. Laissez vide pour utiliser la valeur par défaut."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Couleur du texte (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Couleur du texte de la légende dans l'overlay. Laissez vide pour utiliser la valeur par défaut."
COM_WOWGALLERY_HEADING_COLORS="Farb-Einstellungen"
COM_WOWGALLERY_HEADING_WATERMARK="Wasserzeichen"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Keinen Ordner synchronisieren -"
COM_WOWGALLERY_IMAGE_MISSING="Fehlt"
COM_WOWGALLERY_SELECT_ALL="Alle auswählen"
COM_WOWGALLERY_SELECT_ALL_SHORT="Alle"
COM_WOWGALLERY_PUBLISH_SELECTED="Markierte veröffentlichen"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Markierte verstecken"
COM_WOWGALLERY_DELETE_SELECTED="Markierte löschen"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Möchtest du die markierten Bilder wirklich löschen (inkl. Dateien)?"
COM_WOWGALLERY_TIP_HEADER="Tipp zur Einbindung:"
COM_WOWGALLERY_TIP_TEXT="Kopiere den Shortcode {wowgallery id=X} (wobei X die ID des Albums ist) und füge ihn in einen beliebigen Beitrag (Artikel) oder in ein "Eigenes Modul" ein, um die Galerie im Frontend anzuzeigen!"
COM_WOWGALLERY_GUIDE_HEADER="Kurzanleitung: WowGallery in Beiträgen nutzen"
COM_WOWGALLERY_GUIDE_INTRO="Nutze die folgenden Shortcodes in deinen Joomla-Beiträgen, um Galerien anzuzeigen. Das WowGallery Inhalts-Plugin muss dafür aktiviert sein!"
COM_WOWGALLERY_GUIDE_3_METHODS="Die 3 Haupt-Methoden"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Per Album-ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Zeigt Album #12 (Werte aus dem Backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Per Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Sicher, falls sich IDs mal ändern."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Spontan-Ordner"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Liest direkt einen Ordner aus (relativ zu images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Alle verfügbaren Parameter-Overrides"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Du kannst diese Parameter beliebig an den Shortcode anhängen, um die Backend-Einstellungen (Global & Album) nur für diesen einen Beitrag zu überschreiben."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parameter"
COM_WOWGALLERY_GUIDE_VALUES_COL="Mögliche Werte"
COM_WOWGALLERY_GUIDE_DESC_COL="Beschreibung"
COM_WOWGALLERY_GUIDE_PRIORITY="Wichtig zu wissen: Einstellungen werden in dieser Reihenfolge priorisiert: 1. Shortcode-Angaben -> 2. Album-Einstellungen -> 3. Globale Konfiguration (Optionen)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Bestimmt das Darstellungsraster der Galerie."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Aktiviert das in den Optionen hinterlegte Wasserzeichen auf den Originalbildern."

COM_WOWGALLERY_EFFECT_FADE="Fondu (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Fondu (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Glisser vers le haut (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Glisser vers le haut (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Fleurir (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Fleurir (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuration de WowGallery"

COM_WOWGALLERY_FIELD_TITLE_DESC="Le code HTML (comme &lt;span&gt; ou &lt;strong&gt;) est autorisé."
COM_WOWGALLERY_FIELD_SUB_TITLE="Titre supplémentaire (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Affiché dans l'album individuel sous le titre principal. Le code HTML est autorisé."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Album non trouvé."
COM_WOWGALLERY_ERROR_LOADING="Erreur de chargement de la galerie : %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Album introuvable ou aucun chemin de dossier configuré."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s images publiées."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s images masquées."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s images supprimées avec succès."
COM_WOWGALLERY_NO_COVER="Aucune couverture"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Images"


=== END OF FILE ===



--- FILE: admin/language/fr-FR/fr-FR.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galerie d'images moderne avec Justified Grid, Masonry, Slider et Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Fondu (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Fondu (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Glisser vers le haut (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Glisser vers le haut (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Fleurir (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Fleurir (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuration de WowGallery"


=== END OF FILE ===



--- FILE: admin/language/it-IT/it-IT.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderna galleria di immagini con Justified Grid, Masonry, Slider e Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Album salvato con successo."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Errore nel salvataggio dell'album."
COM_WOWGALLERY_ALBUM_DELETED="Album eliminato con successo."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Errore nell'eliminazione dell'album."
COM_WOWGALLERY_SYNC_TRIGGERED="Sincronizzazione avviata per l'album #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d nuove immagini sincronizzate."
COM_WOWGALLERY_SYNC_ERROR="Errore durante la sincronizzazione."
COM_WOWGALLERY_NO_ALBUMS="Nessun album trovato."
COM_WOWGALLERY_NEW_ALBUM="Nuovo Album"
COM_WOWGALLERY_EDIT_ALBUM="Modifica Album"
COM_WOWGALLERY_ALBUMS="Album"
COM_WOWGALLERY_FIELD_TITLE="Titolo"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Album genitore"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Nessun album genitore -"
COM_WOWGALLERY_FIELD_FOLDER="Percorso cartella"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Percorso relativo alla root di Joomla, es. images/galleria/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Descrizione"
COM_WOWGALLERY_FIELD_COVER="Immagine di copertina"
COM_WOWGALLERY_FIELD_COVER_AUTO="Seleziona copertina automaticamente"
COM_WOWGALLERY_FIELD_PUBLISHED="Pubblicato"
COM_WOWGALLERY_FIELD_LAYOUT="Layout"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid (Griglia)"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carosello)"
COM_WOWGALLERY_FIELD_COLUMNS="Colonne"
COM_WOWGALLERY_FIELD_SIZE="Dimensione miniatura (Fallback)"
COM_WOWGALLERY_FIELD_SIZE_S="Piccolo (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Medio (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Grande (800px)"
COM_WOWGALLERY_SIZE_SMALL="Piccolo (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medio (400px)"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_XLARGE="X-Grande (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Effetto Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Transizione visiva all'apertura della lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Scala fluida)"
COM_WOWGALLERY_EFFECT_NONE="Nessun effetto (Istantaneo)"
COM_WOWGALLERY_FIELD_CAPTIONS="Didascalie immagini"
COM_WOWGALLERY_FIELD_DOWNLOAD="Pulsante Download"
COM_WOWGALLERY_FIELD_WATERMARK="Filigrana (Watermark)"
COM_WOWGALLERY_FIELD_KEYBOARD="Navigazione da tastiera"
COM_WOWGALLERY_FIELD_ORDER="Ordine"
COM_WOWGALLERY_ORDER_NAME="Per nome file"
COM_WOWGALLERY_ORDER_DATE="Per data (EXIF)"
COM_WOWGALLERY_ORDER_RANDOM="Casuale"
COM_WOWGALLERY_ORDER_CUSTOM="Manuale (Drag & Drop)"
COM_WOWGALLERY_FIELD_LIMIT="Max immagini (0 = tutte)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Immagine filigrana"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Testo filigrana"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Opacità filigrana"
COM_WOWGALLERY_INHERITED="(Ereditato)"
COM_WOWGALLERY_IMAGES="Immagini"
COM_WOWGALLERY_IMAGE_COUNT="%d Immagini"
COM_WOWGALLERY_LAST_SYNC="Ultima Sincronizzazione"
COM_WOWGALLERY_NEVER="Mai"
COM_WOWGALLERY_BTN_SYNC="Sincronizza"
COM_WOWGALLERY_BTN_SAVE="Salva"
COM_WOWGALLERY_BTN_DELETE="Elimina"
COM_WOWGALLERY_BTN_BACK="Indietro"
COM_WOWGALLERY_CONFIRM_DELETE="Sei sicuro di voler eliminare questo album e tutti i dati delle immagini associati?"
COM_WOWGALLERY_ALBUM_DETAILS="Dettagli Album"
COM_WOWGALLERY_CASCADING_SETTINGS="Impostazioni di visualizzazione (A cascata)"
COM_WOWGALLERY_CONFIG_DESC="Impostazioni predefinite globali per tutti gli album. Possono essere sovrascritte per ogni album."
COM_WOWGALLERY_CONFIG_LABEL="Impostazioni Globali Galleria"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Mostra le didascalie delle immagini (al passaggio del mouse o sotto)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Numero di colonne per Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Immagine di copertina selezionata"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Mostra il pulsante di download nella lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Percorso cartella"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Percorso relativo alla root di Joomla. Se vuoto, nessuna sincronizzazione automatica."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Navigazione da tastiera nella lightbox (tasti freccia)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Seleziona il layout di visualizzazione."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Apri le immagini in una lightbox a schermo intero (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Numero massimo di immagini da mostrare. 0 = illimitato."
COM_WOWGALLERY_FIELD_ORDER_DESC="Come devono essere ordinate le immagini?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Dimensione delle miniature generate. Usato solo come fallback per i browser più vecchi."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Abilita la filigrana sulle immagini della lightbox."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Percorso per una filigrana PNG trasparente."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Opacità della filigrana (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Testo per la filigrana (se non è selezionata un'immagine)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Griglia)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carosello)"
COM_WOWGALLERY_NO_PARENT="- Nessun album genitore -"
COM_WOWGALLERY_ORDER_CUSTOM="Manuale (Drag & Drop)"
COM_WOWGALLERY_ORDER_DATE="Per data (EXIF)"
COM_WOWGALLERY_ORDER_NAME="Per nome file"
COM_WOWGALLERY_ORDER_RANDOM="Casuale"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medio (400px)"
COM_WOWGALLERY_SIZE_SMALL="Piccolo (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Generato automaticamente"
COM_WOWGALLERY_CASCADING_HINT="Lascia i campi su '(Ereditato)' per usare le impostazioni globali del componente."
COM_WOWGALLERY_COVER_AUTO_DESC="Seleziona automaticamente la prima immagine orizzontale come copertina durante la sincronizzazione."
COM_WOWGALLERY_NO_IMAGES_SYNCED="Questo album non ha ancora immagini. Seleziona un percorso cartella sopra e clicca su 'Sincronizza'."
COM_WOWGALLERY_INFO="Informazioni sull'Album"
COM_WOWGALLERY_BACK_TO_LIST="Torna alla lista"
COM_WOWGALLERY_SYNC="Sincronizza"
COM_WOWGALLERY_COVER="Copertina"
COM_WOWGALLERY_ACTIONS="Azioni"
COM_WOWGALLERY_IN="in"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Formato Immagine (Miniature)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Formato delle miniature generate. WebP è moderno e più leggero, JPEG è supportato ovunque."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Ricostruisci miniature"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Eliminare tutte le miniature in questo album e ricostruirle completamente? (Questa operazione potrebbe richiedere del tempo)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Miniature ricostruite con successo."
COM_WOWGALLERY_CAPTIONS_HOVER="Al passaggio del mouse (Sovrapposizione)"
COM_WOWGALLERY_CAPTIONS_BELOW="Sotto l'immagine"
COM_WOWGALLERY_CAPTIONS_NONE="Nascondi"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Effetto Hover"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Effetto visivo quando si passa il mouse sulle miniature."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Predefinito)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Scala di grigi a colore"
COM_WOWGALLERY_HOVER_BLUR="Sfocato a nitido"
COM_WOWGALLERY_HOVER_SLIDE="Scorrimento sovrapposizione"
COM_WOWGALLERY_FIELD_PAGINATION="Paginazione"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Tipo di pagina quando ci sono molte immagini."
COM_WOWGALLERY_PAGINATION_NONE="Carica tutto (Nessuna paginazione)"
COM_WOWGALLERY_PAGINATION_PAGES="Pagine (Paginazione classica)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Carica altro (Pulsante Ajax)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Pulsanti di Condivisione"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Mostra pulsanti di condivisione (Facebook, X, WhatsApp) nella Lightbox."

COM_WOWGALLERY_FIELD_QUALITY_JPG="Qualità JPEG"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Qualità di compressione per le miniature JPEG (10-100). Predefinito 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="Qualità WebP"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Qualità di compressione per le miniature WebP (10-100). Predefinito 82."

COM_WOWGALLERY_HEADING_COLORS="Impostazioni Colori"
COM_WOWGALLERY_HEADING_WATERMARK="Filigrana (Watermark)"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Nessuna cartella da sincronizzare -"
COM_WOWGALLERY_IMAGE_MISSING="Mancante"
COM_WOWGALLERY_SELECT_ALL="Seleziona tutto"
COM_WOWGALLERY_SELECT_ALL_SHORT="Tutto"
COM_WOWGALLERY_PUBLISH_SELECTED="Pubblica selezionate"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Nascondi selezionate"
COM_WOWGALLERY_DELETE_SELECTED="Elimina selezionate"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Vuoi davvero eliminare le immagini selezionate (inclusi i file)?"
COM_WOWGALLERY_TIP_HEADER="Suggerimento di integrazione:"
COM_WOWGALLERY_TIP_TEXT="Copia lo shortcode {wowgallery id=X} (dove X è l'ID dell'album) e incollalo in un articolo o in un "Modulo Personalizzato" per visualizzare la galleria nel frontend!"
COM_WOWGALLERY_GUIDE_HEADER="Guida rapida: Usa WowGallery negli articoli"
COM_WOWGALLERY_GUIDE_INTRO="Usa i seguenti shortcode nei tuoi articoli Joomla per visualizzare le gallerie. Il Content Plugin WowGallery deve essere attivato!"
COM_WOWGALLERY_GUIDE_3_METHODS="I 3 Metodi Principali"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Tramite Album ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Mostra l'album #12 (Valori dal backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Tramite Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Sicuro, nel caso gli ID cambino."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Cartella spontanea"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Legge una cartella direttamente (relativa a images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Tutti gli override dei parametri disponibili"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Puoi aggiungere questi parametri allo shortcode per sovrascrivere le impostazioni del backend (Globali e Album) solo per questo singolo articolo."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parametro"
COM_WOWGALLERY_GUIDE_VALUES_COL="Valori Possibili"
COM_WOWGALLERY_GUIDE_DESC_COL="Descrizione"
COM_WOWGALLERY_GUIDE_PRIORITY="Importante da sapere: Le impostazioni vengono prioritarie in questo ordine: 1. Shortcode -> 2. Impostazioni Album -> 3. Configurazione Globale (Opzioni)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Determina la griglia di visualizzazione della galleria."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Abilita la filigrana impostata nelle opzioni sulle immagini originali."

COM_WOWGALLERY_EFFECT_FADE="Dissolvenza (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Dissolvenza (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Scorrimento (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Scorrimento (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Fioritura (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Fioritura (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configurazione WowGallery"

COM_WOWGALLERY_FIELD_TITLE_DESC="Codice HTML (come &lt;span&gt; o &lt;strong&gt;) è permesso."
COM_WOWGALLERY_FIELD_SUB_TITLE="Titolo Aggiuntivo (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Visualizzato nel singolo album sotto il titolo principale. Il codice HTML è permesso."

COM_WOWGALLERY_FIELD_COLOR_BG="Colore di sfondo (Scheda)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Colore di sfondo per l'elemento scheda. Lascia vuoto per predefinito/ereditato."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Colore del testo (Testo Sotto)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Colore del testo per la didascalia (Modalità: Sotto immagine). Lascia vuoto per predefinito/ereditato."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Colore di sfondo (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Colore di sfondo per l'overlay (Modalità: Hover). Lascia vuoto per predefinito/ereditato."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Colore del testo (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Colore del testo per la didascalia nell'overlay. Lascia vuoto per predefinito/ereditato."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Album non trovato."
COM_WOWGALLERY_ERROR_LOADING="Errore nel caricamento della galleria: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Album non trovato o nessun percorso cartella configurato."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s immagini pubblicate."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s immagini nascoste."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s immagini eliminate con successo."
COM_WOWGALLERY_NO_COVER="Nessuna Copertina"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Immagini"


=== END OF FILE ===



--- FILE: admin/language/it-IT/it-IT.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderna galleria di immagini con Justified Grid, Masonry, Slider e Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Dissolvenza (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Dissolvenza (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Scorrimento (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Scorrimento (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Fioritura (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Fioritura (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configurazione WowGallery"


=== END OF FILE ===



--- FILE: admin/language/nl-NL/nl-NL.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderne afbeeldingsgalerij met Justified Grid, Masonry, Slider en Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Album succesvol opgeslagen."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Fout bij het opslaan van het album."
COM_WOWGALLERY_ALBUM_DELETED="Album succesvol verwijderd."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Fout bij het verwijderen van het album."
COM_WOWGALLERY_SYNC_TRIGGERED="Synchronisatie gestart voor album #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d nieuwe afbeeldingen gesynchroniseerd."
COM_WOWGALLERY_SYNC_ERROR="Fout tijdens de synchronisatie."
COM_WOWGALLERY_NO_ALBUMS="Geen albums gevonden."
COM_WOWGALLERY_NEW_ALBUM="Nieuw Album"
COM_WOWGALLERY_EDIT_ALBUM="Album Bewerken"
COM_WOWGALLERY_ALBUMS="Albums"
COM_WOWGALLERY_FIELD_TITLE="Titel"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Hoofd-album"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Geen hoofd-album -"
COM_WOWGALLERY_FIELD_FOLDER="Map pad"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Pad relatief tot de Joomla root, bijv. images/galerij/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Beschrijving"
COM_WOWGALLERY_FIELD_COVER="Omslagafbeelding"
COM_WOWGALLERY_FIELD_COVER_AUTO="Automatisch omslagafbeelding selecteren"
COM_WOWGALLERY_FIELD_PUBLISHED="Gepubliceerd"
COM_WOWGALLERY_FIELD_LAYOUT="Lay-out"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid (Rooster)"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carrousel)"
COM_WOWGALLERY_FIELD_COLUMNS="Kolommen"
COM_WOWGALLERY_FIELD_SIZE="Miniatuur grootte (Fallback)"
COM_WOWGALLERY_FIELD_SIZE_S="Klein (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Medium (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Groot (800px)"
COM_WOWGALLERY_SIZE_SMALL="Klein (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medium (400px)"
COM_WOWGALLERY_SIZE_LARGE="Groot (800px)"
COM_WOWGALLERY_SIZE_XLARGE="X-Groot (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Lightbox Effect"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Visuele overgang bij het openen van de lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Vloeiende schaal)"
COM_WOWGALLERY_EFFECT_NONE="Geen effect (Direct)"
COM_WOWGALLERY_FIELD_CAPTIONS="Afbeelding bijschriften"
COM_WOWGALLERY_FIELD_DOWNLOAD="Download knop"
COM_WOWGALLERY_FIELD_WATERMARK="Watermerk"
COM_WOWGALLERY_FIELD_KEYBOARD="Toetsenbord navigatie"
COM_WOWGALLERY_FIELD_ORDER="Volgorde"
COM_WOWGALLERY_ORDER_NAME="Op bestandsnaam"
COM_WOWGALLERY_ORDER_DATE="Op datum (EXIF)"
COM_WOWGALLERY_ORDER_RANDOM="Willekeurig"
COM_WOWGALLERY_ORDER_CUSTOM="Handmatig (Drag & Drop)"
COM_WOWGALLERY_FIELD_LIMIT="Max afbeeldingen (0 = alle)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Watermerk afbeelding"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Watermerk tekst"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Watermerk dekking"
COM_WOWGALLERY_INHERITED="(Geërfd)"
COM_WOWGALLERY_IMAGES="Afbeeldingen"
COM_WOWGALLERY_IMAGE_COUNT="%d Afbeeldingen"
COM_WOWGALLERY_LAST_SYNC="Laatste Sync"
COM_WOWGALLERY_NEVER="Nooit"
COM_WOWGALLERY_BTN_SYNC="Synchroniseren"
COM_WOWGALLERY_BTN_SAVE="Opslaan"
COM_WOWGALLERY_BTN_DELETE="Verwijderen"
COM_WOWGALLERY_BTN_BACK="Terug"
COM_WOWGALLERY_CONFIRM_DELETE="Weet u zeker dat u dit album en alle bijbehorende afbeeldingsgegevens wilt verwijderen?"
COM_WOWGALLERY_ALBUM_DETAILS="Album Details"
COM_WOWGALLERY_CASCADING_SETTINGS="Weergave instellingen (Cascadering)"
COM_WOWGALLERY_CONFIG_DESC="Globale standaardinstellingen voor alle albums. Kan per album worden overschreven."
COM_WOWGALLERY_CONFIG_LABEL="Globale Galerij Instellingen"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Toon afbeelding bijschriften (bij hover of eronder)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Aantal kolommen voor Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Geselecteerde omslagafbeelding"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Toon de download knop in de lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Map pad"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Pad relatief tot de Joomla root. Indien leeg, is er geen auto-sync."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Toetsenbord navigatie in de lightbox (pijltjestoetsen)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Selecteer de weergave lay-out."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Open afbeeldingen in een fullscreen lightbox (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Max aantal te tonen afbeeldingen. 0 = onbeperkt."
COM_WOWGALLERY_FIELD_ORDER_DESC="Hoe moeten de afbeeldingen worden gesorteerd?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Grootte van gegenereerde miniaturen. Alleen gebruikt als fallback voor oudere browsers."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Activeer watermerk op lightbox afbeeldingen."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Pad naar een transparant PNG watermerk."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Dekking van het watermerk (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Tekst voor het watermerk (als er geen afbeelding is geselecteerd)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Rooster)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carrousel)"
COM_WOWGALLERY_NO_PARENT="- Geen hoofd-album -"
COM_WOWGALLERY_ORDER_CUSTOM="Handmatig (Drag & Drop)"
COM_WOWGALLERY_ORDER_DATE="Op datum (EXIF)"
COM_WOWGALLERY_ORDER_NAME="Op bestandsnaam"
COM_WOWGALLERY_ORDER_RANDOM="Willekeurig"
COM_WOWGALLERY_SIZE_LARGE="Groot (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Medium (400px)"
COM_WOWGALLERY_SIZE_SMALL="Klein (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Automatisch gegenereerd"
COM_WOWGALLERY_CASCADING_HINT="Laat velden op '(Geërfd)' staan om de globale component instellingen te gebruiken."
COM_WOWGALLERY_COVER_AUTO_DESC="Selecteert automatisch de eerste landschapsafbeelding als omslag tijdens synchronisatie."
COM_WOWGALLERY_NO_IMAGES_SYNCED="Dit album heeft nog geen afbeeldingen. Selecteer een map pad hierboven en klik op 'Synchroniseren'."
COM_WOWGALLERY_INFO="Album Informatie"
COM_WOWGALLERY_BACK_TO_LIST="Terug naar lijst"
COM_WOWGALLERY_SYNC="Synchroniseren"
COM_WOWGALLERY_COVER="Omslag"
COM_WOWGALLERY_ACTIONS="Acties"
COM_WOWGALLERY_IN="in"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Afbeeldingsformaat (Miniaturen)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Formaat van de gegenereerde miniaturen. WebP is modern en kleiner, JPEG wordt overal ondersteund."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Miniaturen herbouwen"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Alle miniaturen in dit album verwijderen en volledig opnieuw opbouwen? (Dit kan even duren)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Miniaturen succesvol herbouwd."
COM_WOWGALLERY_CAPTIONS_HOVER="Bij hover (Overlay)"
COM_WOWGALLERY_CAPTIONS_BELOW="Onder afbeelding"
COM_WOWGALLERY_CAPTIONS_NONE="Verbergen"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Hover Effect"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Visueel effect bij het zweven over miniaturen."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Standaard)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Grijswaarden naar kleur"
COM_WOWGALLERY_HOVER_BLUR="Vervaagd naar scherp"
COM_WOWGALLERY_HOVER_SLIDE="Overlay Schuiven"
COM_WOWGALLERY_FIELD_PAGINATION="Paginering"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Pagina type wanneer er veel afbeeldingen zijn."
COM_WOWGALLERY_PAGINATION_NONE="Laad alle (Geen paginering)"
COM_WOWGALLERY_PAGINATION_PAGES="Pagina's (Klassieke paginering)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Laad meer (Ajax knop)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Deelknoppen"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Toon deelknoppen (Facebook, X, WhatsApp) in de Lightbox."

COM_WOWGALLERY_FIELD_QUALITY_JPG="JPEG Kwaliteit"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Compressiekwaliteit voor JPEG miniaturen (10-100). Standaard is 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="WebP Kwaliteit"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Compressiekwaliteit voor WebP miniaturen (10-100). Standaard is 82."

COM_WOWGALLERY_HEADING_COLORS="Kleur Instellingen"
COM_WOWGALLERY_HEADING_WATERMARK="Watermerk"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Geen map synchroniseren -"
COM_WOWGALLERY_IMAGE_MISSING="Ontbreekt"
COM_WOWGALLERY_SELECT_ALL="Alles selecteren"
COM_WOWGALLERY_SELECT_ALL_SHORT="Alle"
COM_WOWGALLERY_PUBLISH_SELECTED="Geselecteerde publiceren"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Geselecteerde verbergen"
COM_WOWGALLERY_DELETE_SELECTED="Geselecteerde verwijderen"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Wilt u echt de geselecteerde afbeeldingen verwijderen (inclusief bestanden)?"
COM_WOWGALLERY_TIP_HEADER="Integratie tip:"
COM_WOWGALLERY_TIP_TEXT="Kopieer de shortcode {wowgallery id=X} (waar X de album ID is) en plak het in een artikel of een "Aangepaste Module" om de galerij op de website weer te geven!"
COM_WOWGALLERY_GUIDE_HEADER="Snelstart: Gebruik WowGallery in artikelen"
COM_WOWGALLERY_GUIDE_INTRO="Gebruik de volgende shortcodes in uw Joomla artikelen om galerijen weer te geven. De WowGallery Content Plugin moet hiervoor geactiveerd zijn!"
COM_WOWGALLERY_GUIDE_3_METHODS="De 3 hoofdmethoden"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Via Album ID"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Toont album #12 (Waarden uit de backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Via Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Veilig, als IDs veranderen."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Spontane map"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Leest een map direct (relatief tot images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Alle beschikbare parameter overschrijvingen"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="U kunt deze parameters toevoegen aan de shortcode om backend instellingen (Globaal & Album) alleen voor dit ene artikel te overschrijven."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parameter"
COM_WOWGALLERY_GUIDE_VALUES_COL="Mogelijke Waarden"
COM_WOWGALLERY_GUIDE_DESC_COL="Beschrijving"
COM_WOWGALLERY_GUIDE_PRIORITY="Belangrijk om te weten: Instellingen worden geprioriteerd in deze volgorde: 1. Shortcode -> 2. Album instellingen -> 3. Globale Configuratie (Opties)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Bepaalt het weergave raster van de galerij."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Activeert het watermerk in de opties op originele afbeeldingen."

COM_WOWGALLERY_EFFECT_FADE="Vervagen (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Vervagen (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Omhoog schuiven (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Omhoog schuiven (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Opbloeien (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Opbloeien (Blossom)"

COM_WOWGALLERY_CONFIGURATION="WowGallery Configuratie"

COM_WOWGALLERY_FIELD_TITLE_DESC="HTML-code (zoals &lt;span&gt; of &lt;strong&gt;) is toegestaan."
COM_WOWGALLERY_FIELD_SUB_TITLE="Extra Kop (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Weergegeven in het enkele album onder de hoofdkop. HTML-code is toegestaan."

COM_WOWGALLERY_FIELD_COLOR_BG="Achtergrondkleur (Kaart)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Achtergrondkleur voor het kaart element. Laat leeg voor standaard/geërfd."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Tekstkleur (Tekst eronder)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Tekstkleur voor het bijschrift (Modus: Onder afbeelding). Laat leeg voor standaard/geërfd."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Achtergrondkleur (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Achtergrondkleur voor de overlay (Modus: Hover). Laat leeg voor standaard/geërfd."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Tekstkleur (Overlay)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Tekstkleur voor het bijschrift in de overlay. Laat leeg voor standaard/geërfd."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Album niet gevonden."
COM_WOWGALLERY_ERROR_LOADING="Fout bij het laden van galerij: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Album niet gevonden of geen map pad geconfigureerd."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s afbeeldingen gepubliceerd."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s afbeeldingen verborgen."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s afbeeldingen succesvol verwijderd."
COM_WOWGALLERY_NO_COVER="Geen Omslag"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Afbeeldingen"


=== END OF FILE ===



--- FILE: admin/language/nl-NL/nl-NL.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Moderne afbeeldingsgalerij met Justified Grid, Masonry, Slider en Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Vervagen (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Vervagen (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Omhoog schuiven (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Omhoog schuiven (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Opbloeien (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Opbloeien (Blossom)"

COM_WOWGALLERY_CONFIGURATION="WowGallery Configuratie"


=== END OF FILE ===



--- FILE: admin/language/pt-BR/pt-BR.com_wowgallery.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galeria de imagens moderna com Justified Grid, Masonry, Slider e Lightbox."
COM_WOWGALLERY_ALBUM_SAVED="Álbum salvo com sucesso."
COM_WOWGALLERY_ALBUM_SAVE_ERROR="Erro ao salvar o álbum."
COM_WOWGALLERY_ALBUM_DELETED="Álbum excluído com sucesso."
COM_WOWGALLERY_ALBUM_DELETE_ERROR="Erro ao excluir o álbum."
COM_WOWGALLERY_SYNC_TRIGGERED="Sincronização iniciada para o álbum #%d."
COM_WOWGALLERY_SYNC_COMPLETE="%d novas imagens sincronizadas."
COM_WOWGALLERY_SYNC_ERROR="Erro durante a sincronização."
COM_WOWGALLERY_NO_ALBUMS="Nenhum álbum encontrado."
COM_WOWGALLERY_NEW_ALBUM="Novo Álbum"
COM_WOWGALLERY_EDIT_ALBUM="Editar Álbum"
COM_WOWGALLERY_ALBUMS="Álbuns"
COM_WOWGALLERY_FIELD_TITLE="Título"
COM_WOWGALLERY_FIELD_ALIAS="Alias"
COM_WOWGALLERY_FIELD_PARENT="Álbum pai"
COM_WOWGALLERY_FIELD_PARENT_NONE="- Nenhum álbum pai -"
COM_WOWGALLERY_FIELD_FOLDER="Caminho da pasta"
COM_WOWGALLERY_FIELD_FOLDER_DESC="Caminho relativo à raiz do Joomla, ex. images/galeria/2026"
COM_WOWGALLERY_FIELD_DESCRIPTION="Descrição"
COM_WOWGALLERY_FIELD_COVER="Imagem de capa"
COM_WOWGALLERY_FIELD_COVER_AUTO="Selecionar capa automaticamente"
COM_WOWGALLERY_FIELD_PUBLISHED="Publicado"
COM_WOWGALLERY_FIELD_LAYOUT="Layout"
COM_WOWGALLERY_FIELD_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_FIELD_LAYOUT_GRID="Grid (Grade)"
COM_WOWGALLERY_FIELD_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_FIELD_LAYOUT_SLIDER="Slider (Carrossel)"
COM_WOWGALLERY_FIELD_COLUMNS="Colunas"
COM_WOWGALLERY_FIELD_SIZE="Tamanho da miniatura (Fallback)"
COM_WOWGALLERY_FIELD_SIZE_S="Pequeno (200px)"
COM_WOWGALLERY_FIELD_SIZE_M="Médio (400px)"
COM_WOWGALLERY_FIELD_SIZE_L="Grande (800px)"
COM_WOWGALLERY_SIZE_SMALL="Pequeno (200px)"
COM_WOWGALLERY_SIZE_MEDIUM="Médio (400px)"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_XLARGE="X-Grande (1280px)"
COM_WOWGALLERY_FIELD_LIGHTBOX="Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT="Efeito Lightbox"
COM_WOWGALLERY_FIELD_LIGHTBOX_EFFECT_DESC="Transição visual ao abrir a lightbox."
COM_WOWGALLERY_EFFECT_ZOOM="Zoom (Escala suave)"
COM_WOWGALLERY_EFFECT_NONE="Nenhum efeito (Instantâneo)"
COM_WOWGALLERY_FIELD_CAPTIONS="Legendas de imagem"
COM_WOWGALLERY_FIELD_DOWNLOAD="Botão de Download"
COM_WOWGALLERY_FIELD_WATERMARK="Marca d'água (Watermark)"
COM_WOWGALLERY_FIELD_KEYBOARD="Navegação por teclado"
COM_WOWGALLERY_FIELD_ORDER="Ordem"
COM_WOWGALLERY_ORDER_NAME="Por nome de arquivo"
COM_WOWGALLERY_ORDER_DATE="Por data (EXIF)"
COM_WOWGALLERY_ORDER_RANDOM="Aleatório"
COM_WOWGALLERY_ORDER_CUSTOM="Manual (Arrastar e Soltar)"
COM_WOWGALLERY_FIELD_LIMIT="Máximo de imagens (0 = todas)"
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE="Imagem de marca d'água"
COM_WOWGALLERY_FIELD_WATERMARK_TEXT="Texto de marca d'água"
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY="Opacidade da marca d'água"
COM_WOWGALLERY_INHERITED="(Herdado)"
COM_WOWGALLERY_IMAGES="Imagens"
COM_WOWGALLERY_IMAGE_COUNT="%d Imagens"
COM_WOWGALLERY_LAST_SYNC="Última Sincronização"
COM_WOWGALLERY_NEVER="Nunca"
COM_WOWGALLERY_BTN_SYNC="Sincronizar"
COM_WOWGALLERY_BTN_SAVE="Salvar"
COM_WOWGALLERY_BTN_DELETE="Excluir"
COM_WOWGALLERY_BTN_BACK="Voltar"
COM_WOWGALLERY_CONFIRM_DELETE="Tem certeza de que deseja excluir este álbum e todos os dados de imagem associados?"
COM_WOWGALLERY_ALBUM_DETAILS="Detalhes do Álbum"
COM_WOWGALLERY_CASCADING_SETTINGS="Configurações de exibição (Em cascata)"
COM_WOWGALLERY_CONFIG_DESC="Configurações padrão globais para todos os álbuns. Podem ser substituídas por álbum."
COM_WOWGALLERY_CONFIG_LABEL="Configurações Globais da Galeria"
COM_WOWGALLERY_FIELD_CAPTIONS_DESC="Mostrar legendas de imagens (ao passar o mouse ou abaixo)."
COM_WOWGALLERY_FIELD_COLUMNS_DESC="Número de colunas para Grid/Masonry."
COM_WOWGALLERY_FIELD_COVER_IMAGE="Imagem de capa selecionada"
COM_WOWGALLERY_FIELD_DOWNLOAD_DESC="Mostrar o botão de download na lightbox."
COM_WOWGALLERY_FIELD_FOLDER_PATH="Caminho da pasta"
COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC="Caminho relativo à raiz do Joomla. Se vazio, não haverá sincronização automática."
COM_WOWGALLERY_FIELD_KEYBOARD_DESC="Navegação por teclado na lightbox (teclas de seta)."
COM_WOWGALLERY_FIELD_LAYOUT_DESC="Selecione o layout de exibição."
COM_WOWGALLERY_FIELD_LIGHTBOX_DESC="Abra as imagens em uma lightbox em tela cheia (PhotoSwipe)."
COM_WOWGALLERY_FIELD_LIMIT_DESC="Número máximo de imagens a exibir. 0 = ilimitado."
COM_WOWGALLERY_FIELD_ORDER_DESC="Como as imagens devem ser ordenadas?"
COM_WOWGALLERY_FIELD_SIZE_DESC="Tamanho das miniaturas geradas. Usado apenas como fallback para navegadores mais antigos."
COM_WOWGALLERY_FIELD_WATERMARK_DESC="Ativar marca d'água nas imagens da lightbox."
COM_WOWGALLERY_FIELD_WATERMARK_IMAGE_DESC="Caminho para uma marca d'água PNG transparente."
COM_WOWGALLERY_FIELD_WATERMARK_OPACITY_DESC="Opacidade da marca d'água (0-100)."
COM_WOWGALLERY_FIELD_WATERMARK_TEXT_DESC="Texto para a marca d'água (se nenhuma imagem for selecionada)."
COM_WOWGALLERY_LAYOUT_GRID="Grid (Grade)"
COM_WOWGALLERY_LAYOUT_JUSTIFIED="Justified (Google Photos)"
COM_WOWGALLERY_LAYOUT_MASONRY="Masonry (Pinterest)"
COM_WOWGALLERY_LAYOUT_SLIDER="Slider (Carrossel)"
COM_WOWGALLERY_NO_PARENT="- Nenhum álbum pai -"
COM_WOWGALLERY_ORDER_CUSTOM="Manual (Arrastar e Soltar)"
COM_WOWGALLERY_ORDER_DATE="Por data (EXIF)"
COM_WOWGALLERY_ORDER_NAME="Por nome de arquivo"
COM_WOWGALLERY_ORDER_RANDOM="Aleatório"
COM_WOWGALLERY_SIZE_LARGE="Grande (800px)"
COM_WOWGALLERY_SIZE_MEDIUM="Médio (400px)"
COM_WOWGALLERY_SIZE_SMALL="Pequeno (200px)"
COM_WOWGALLERY_ALIAS_AUTO="Gerado automaticamente"
COM_WOWGALLERY_CASCADING_HINT="Deixe os campos em '(Herdado)' para usar as configurações globais do componente."
COM_WOWGALLERY_COVER_AUTO_DESC="Seleciona automaticamente a primeira imagem em formato paisagem como capa durante a sincronização."
COM_WOWGALLERY_NO_IMAGES_SYNCED="Este álbum ainda não tem imagens. Selecione um caminho de pasta acima e clique em 'Sincronizar'."
COM_WOWGALLERY_INFO="Informações do Álbum"
COM_WOWGALLERY_BACK_TO_LIST="Voltar para a lista"
COM_WOWGALLERY_SYNC="Sincronizar"
COM_WOWGALLERY_COVER="Capa"
COM_WOWGALLERY_ACTIONS="Ações"
COM_WOWGALLERY_IN="em"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT="Formato de Imagem (Miniaturas)"
COM_WOWGALLERY_FIELD_IMAGE_FORMAT_DESC="Formato das miniaturas geradas. WebP é moderno e menor, JPEG é suportado em todos os lugares."
COM_WOWGALLERY_FORMAT_JPG="JPEG (.jpg)"
COM_WOWGALLERY_FORMAT_WEBP="WebP (.webp)"
COM_WOWGALLERY_BTN_FORCESYNC="Reconstruir miniaturas"
COM_WOWGALLERY_CONFIRM_FORCESYNC="Excluir todas as miniaturas neste álbum e reconstruí-las completamente? (Isso pode levar algum tempo)"
COM_WOWGALLERY_THUMBNAILS_REBUILT="Miniaturas reconstruídas com sucesso."
COM_WOWGALLERY_CAPTIONS_HOVER="Ao passar o mouse (Sobreposição)"
COM_WOWGALLERY_CAPTIONS_BELOW="Abaixo da imagem"
COM_WOWGALLERY_CAPTIONS_NONE="Ocultar"

COM_WOWGALLERY_FIELD_HOVER_EFFECT="Efeito Hover"
COM_WOWGALLERY_FIELD_HOVER_EFFECT_DESC="Efeito visual ao passar o mouse sobre as miniaturas."
COM_WOWGALLERY_HOVER_ZOOM="Zoom (Padrão)"
COM_WOWGALLERY_HOVER_GRAYSCALE="Escala de cinza para cor"
COM_WOWGALLERY_HOVER_BLUR="Desfocado para nítido"
COM_WOWGALLERY_HOVER_SLIDE="Deslizar Sobreposição"
COM_WOWGALLERY_FIELD_PAGINATION="Paginação"
COM_WOWGALLERY_FIELD_PAGINATION_DESC="Tipo de página quando há muitas imagens."
COM_WOWGALLERY_PAGINATION_NONE="Carregar tudo (Sem paginação)"
COM_WOWGALLERY_PAGINATION_PAGES="Páginas (Paginação clássica)"
COM_WOWGALLERY_PAGINATION_LOADMORE="Carregar mais (Botão Ajax)"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE="Botões de Compartilhamento"
COM_WOWGALLERY_FIELD_SOCIAL_SHARE_DESC="Mostrar botões de compartilhamento (Facebook, X, WhatsApp) na Lightbox."

COM_WOWGALLERY_FIELD_QUALITY_JPG="Qualidade JPEG"
COM_WOWGALLERY_FIELD_QUALITY_JPG_DESC="Qualidade de compressão para miniaturas JPEG (10-100). Padrão é 82."
COM_WOWGALLERY_FIELD_QUALITY_WEBP="Qualidade WebP"
COM_WOWGALLERY_FIELD_QUALITY_WEBP_DESC="Qualidade de compressão para miniaturas WebP (10-100). Padrão é 82."

COM_WOWGALLERY_HEADING_COLORS="Configurações de Cores"
COM_WOWGALLERY_HEADING_WATERMARK="Marca d'água"
COM_WOWGALLERY_NO_FOLDER_SYNC="- Nenhuma pasta para sincronizar -"
COM_WOWGALLERY_IMAGE_MISSING="Ausente"
COM_WOWGALLERY_SELECT_ALL="Selecionar tudo"
COM_WOWGALLERY_SELECT_ALL_SHORT="Tudo"
COM_WOWGALLERY_PUBLISH_SELECTED="Publicar selecionadas"
COM_WOWGALLERY_UNPUBLISH_SELECTED="Ocultar selecionadas"
COM_WOWGALLERY_DELETE_SELECTED="Excluir selecionadas"
COM_WOWGALLERY_CONFIRM_DELETE_SELECTED="Tem certeza de que deseja excluir as imagens selecionadas (incluindo arquivos)?"
COM_WOWGALLERY_TIP_HEADER="Dica de integração:"
COM_WOWGALLERY_TIP_TEXT="Copie o shortcode {wowgallery id=X} (onde X é o ID do álbum) e cole-o em um artigo ou em um "Módulo Personalizado" para exibir a galeria no frontend!"
COM_WOWGALLERY_GUIDE_HEADER="Guia Rápido: Usar WowGallery em artigos"
COM_WOWGALLERY_GUIDE_INTRO="Use os seguintes shortcodes nos seus artigos Joomla para exibir galerias. O WowGallery Content Plugin deve estar ativado!"
COM_WOWGALLERY_GUIDE_3_METHODS="Os 3 Métodos Principais"
COM_WOWGALLERY_GUIDE_METHOD_1="1. Por ID do Álbum"
COM_WOWGALLERY_GUIDE_METHOD_1_DESC="Mostra o álbum #12 (Valores do backend)."
COM_WOWGALLERY_GUIDE_METHOD_2="2. Por Alias"
COM_WOWGALLERY_GUIDE_METHOD_2_DESC="Seguro, caso os IDs mudem."
COM_WOWGALLERY_GUIDE_METHOD_3="3. Pasta espontânea"
COM_WOWGALLERY_GUIDE_METHOD_3_DESC="Lê uma pasta diretamente (relativa a images/)."
COM_WOWGALLERY_GUIDE_PARAMS="Todos os overrides de parâmetros disponíveis"
COM_WOWGALLERY_GUIDE_PARAMS_DESC="Você pode adicionar esses parâmetros ao shortcode para substituir as configurações do backend (Global e Álbum) apenas para este artigo."
COM_WOWGALLERY_GUIDE_PARAM_COL="Parâmetro"
COM_WOWGALLERY_GUIDE_VALUES_COL="Valores Possíveis"
COM_WOWGALLERY_GUIDE_DESC_COL="Descrição"
COM_WOWGALLERY_GUIDE_PRIORITY="Importante saber: As configurações são priorizadas nesta ordem: 1. Shortcode -> 2. Configurações do Álbum -> 3. Configuração Global (Opções)."

COM_WOWGALLERY_GUIDE_LAYOUT_DESC="Determina a grade de exibição da galeria."
COM_WOWGALLERY_GUIDE_WATERMARK_DESC="Ativa a marca d'água definida nas opções sobre imagens originais."

COM_WOWGALLERY_EFFECT_FADE="Desvanecer (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Desvanecer (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Deslizar para cima (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Deslizar para cima (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Florescer (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Florescer (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuração do WowGallery"

COM_WOWGALLERY_FIELD_TITLE_DESC="Código HTML (como &lt;span&gt; ou &lt;strong&gt;) é permitido."
COM_WOWGALLERY_FIELD_SUB_TITLE="Título Adicional (Sub-Title)"
COM_WOWGALLERY_FIELD_SUB_TITLE_DESC="Exibido no álbum único abaixo do título principal. O código HTML é permitido."

COM_WOWGALLERY_FIELD_COLOR_BG="Cor de fundo (Cartão)"
COM_WOWGALLERY_FIELD_COLOR_BG_DESC="Cor de fundo para o elemento do cartão. Deixe vazio para padrão/herdado."
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW="Cor do texto (Texto Abaixo)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_BELOW_DESC="Cor do texto para a legenda (Modo: Abaixo da imagem). Deixe vazio para padrão/herdado."
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY="Cor de fundo (Sobreposição)"
COM_WOWGALLERY_FIELD_COLOR_BG_OVERLAY_DESC="Cor de fundo para a sobreposição (Modo: Hover). Deixe vazio para padrão/herdado."
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY="Cor do texto (Sobreposição)"
COM_WOWGALLERY_FIELD_COLOR_TEXT_OVERLAY_DESC="Cor do texto para a legenda na sobreposição. Deixe vazio para padrão/herdado."

COM_WOWGALLERY_ALBUM_NOT_FOUND="Álbum não encontrado."
COM_WOWGALLERY_ERROR_LOADING="Erro ao carregar a galeria: %s"
COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND="Álbum não encontrado ou nenhum caminho de pasta configurado."
COM_WOWGALLERY_MSG_IMAGES_PUBLISHED="%s imagens publicadas."
COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED="%s imagens ocultas."
COM_WOWGALLERY_MSG_IMAGES_DELETED="%s imagens excluídas com sucesso."
COM_WOWGALLERY_NO_COVER="Sem Capa"
COM_WOWGALLERY_IMAGE_COUNT_LABEL="%s Imagens"


=== END OF FILE ===



--- FILE: admin/language/pt-BR/pt-BR.com_wowgallery.sys.ini ---

COM_WOWGALLERY="WowGallery"
COM_WOWGALLERY_XML_DESCRIPTION="WowGallery - Galeria de imagens moderna com Justified Grid, Masonry, Slider e Lightbox."

COM_WOWGALLERY_EFFECT_FADE="Desvanecer (Fade)"
COM_WOWGALLERY_LIGHTBOX_FADE="Desvanecer (Fade)"

COM_WOWGALLERY_EFFECT_SLIDE="Deslizar para cima (Slide Up)"
COM_WOWGALLERY_LIGHTBOX_SLIDE="Deslizar para cima (Slide Up)"

COM_WOWGALLERY_EFFECT_BLOSSOM="Florescer (Blossom)"
COM_WOWGALLERY_LIGHTBOX_BLOSSOM="Florescer (Blossom)"

COM_WOWGALLERY_CONFIGURATION="Configuração do WowGallery"


=== END OF FILE ===



--- FILE: admin/services/provider.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Extension\WowGalleryComponent;

require_once __DIR__ . '/../src/Extension/WowGalleryComponent.php';

return new class implements ServiceProviderInterface {
	public function register(Container $container): void
	{
		$container->registerServiceProvider(new MVCFactory('\\ITServiceHarpstedt\\Component\\WowGallery'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\ITServiceHarpstedt\\Component\\WowGallery'));

		$container->set(
			ComponentInterface::class,
			static function (Container $container): ComponentInterface {
				$component = new WowGalleryComponent($container->get(ComponentDispatcherFactoryInterface::class));
				$component->setMVCFactory($container->get(MVCFactoryInterface::class));

				return $component;
			}
		);

		// Register Services
		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class,
			function (Container $container) {
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService();
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class,
			function (Container $container) {
				$thumbService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class);
				$queueRepo = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService($thumbService, $queueRepo);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Console\SyncImagesCommand::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				$thumbService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class);
				$queueRepo = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Console\SyncImagesCommand($db, $thumbService, $queueRepo);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Console\DiscoverImagesCommand::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				$syncService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Console\DiscoverImagesCommand($db, $syncService);
			}
		);
	}
};


=== END OF FILE ===



--- FILE: admin/sql/install.mysql.utf8.sql ---

CREATE TABLE IF NOT EXISTS `#__wowgallery_albums` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `alias` varchar(255) NOT NULL,
  `description` text,
  `folder_path` varchar(500) DEFAULT NULL,
  `cover_image` varchar(500) DEFAULT NULL,
  `cover_auto` tinyint NOT NULL DEFAULT 1,
  `param_layout` varchar(20) DEFAULT NULL,
  `param_image_format` varchar(10) DEFAULT NULL,
  `param_quality_jpg` tinyint unsigned DEFAULT NULL,
  `param_quality_webp` tinyint unsigned DEFAULT NULL,
  `param_quality_avif` tinyint unsigned DEFAULT NULL,
  `param_columns` tinyint unsigned DEFAULT NULL,
  `param_columns_tablet` tinyint unsigned DEFAULT NULL,
  `param_columns_mobile` tinyint unsigned DEFAULT NULL,
  `param_row_height` tinyint unsigned DEFAULT NULL,
  `param_size` char(1) DEFAULT NULL,
  `param_lightbox` tinyint DEFAULT NULL,
  `param_lightbox_effect` varchar(20) DEFAULT NULL,
  `param_lightbox_duration` int DEFAULT NULL,
  `param_hover_effect` varchar(20) DEFAULT NULL,
  `param_captions` varchar(20) DEFAULT NULL,
  `param_color_bg` varchar(30) DEFAULT NULL,
  `param_color_text_below` varchar(30) DEFAULT NULL,
  `param_color_bg_overlay` varchar(30) DEFAULT NULL,
  `param_color_text_overlay` varchar(30) DEFAULT NULL,
  `param_download` tinyint DEFAULT NULL,
  `param_watermark` tinyint DEFAULT NULL,
  `watermark_image` varchar(500) DEFAULT NULL,
  `watermark_text` varchar(255) DEFAULT NULL,
  `watermark_opacity` tinyint unsigned DEFAULT NULL,
  `param_keyboard` tinyint DEFAULT NULL,
  `param_order` varchar(20) DEFAULT NULL,
  `param_pagination` varchar(20) DEFAULT NULL,
  `param_limit` int DEFAULT NULL,
  `param_step` int DEFAULT NULL,
  `param_social_share` tinyint DEFAULT NULL,
  `published` tinyint NOT NULL DEFAULT 1,
  `password` varchar(255) DEFAULT NULL,
  `smart_filter` text DEFAULT NULL,
  `ordering` int NOT NULL DEFAULT 1,
  `image_count` int unsigned NOT NULL DEFAULT 0,
  `last_sync` datetime DEFAULT NULL,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime DEFAULT NULL,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_alias` (`alias`),
  KEY `idx_parent` (`parent_id`),
  CONSTRAINT `fk_wowgallery_albums_parent`
    FOREIGN KEY (`parent_id`) REFERENCES `#__wowgallery_albums` (`id`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `album_id` int unsigned NOT NULL,
  `filename` varchar(500) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `width` smallint unsigned DEFAULT NULL,
  `height` smallint unsigned DEFAULT NULL,
  `filesize` int unsigned DEFAULT NULL,
  `source_hash` char(32) DEFAULT NULL,
  `sync_status` varchar(20) NOT NULL DEFAULT 'ok',
  `mime_type` varchar(50) DEFAULT NULL,
  `exif_date_taken` datetime DEFAULT NULL,
  `exif_camera` varchar(150) DEFAULT NULL,
  `exif_orientation` tinyint unsigned DEFAULT NULL,
  `published` tinyint NOT NULL DEFAULT 1,
  `ordering` int NOT NULL DEFAULT 1,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_album_filename` (`album_id`, `filename`(191)),
  KEY `idx_album_ordering` (`album_id`, `ordering`),
  KEY `idx_exif_date` (`exif_date_taken`),
  CONSTRAINT `fk_wowgallery_images_album`
    FOREIGN KEY (`album_id`) REFERENCES `#__wowgallery_albums` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_sync_queue` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `album_id` int(11) unsigned NOT NULL,
  `job_type` varchar(20) NOT NULL DEFAULT 'sync_album',
  `payload` text DEFAULT NULL,
  `dedupe_key` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `attempt_count` tinyint unsigned NOT NULL DEFAULT 0,
  `worker_id` varchar(64) DEFAULT NULL,
  `priority` tinyint unsigned NOT NULL DEFAULT 5,
  `result_code` int DEFAULT NULL,
  `error_message` text,
  `created_at` datetime NOT NULL,
  `claimed_at` datetime DEFAULT NULL,
  `claimed_until` datetime DEFAULT NULL,
  `started_at` datetime DEFAULT NULL,
  `finished_at` datetime DEFAULT NULL,
  `last_error_at` datetime DEFAULT NULL,
  `retry_after` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_dedupe` (`dedupe_key`),
  KEY `idx_status_priority` (`status`, `priority`, `created_at`),
  KEY `idx_album_id` (`album_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `alias` varchar(100) NOT NULL,
  `published` tinyint NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_alias` (`alias`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_image_tags` (
  `image_id` int unsigned NOT NULL,
  `tag_id` int unsigned NOT NULL,
  PRIMARY KEY (`image_id`, `tag_id`),
  CONSTRAINT `fk_wowgallery_imagetag_image`
    FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_wowgallery_imagetag_tag`
    FOREIGN KEY (`tag_id`) REFERENCES `#__wowgallery_tags` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_smart_album_images` (
  `smart_album_id` int unsigned NOT NULL,
  `image_id` int unsigned NOT NULL,
  PRIMARY KEY (`smart_album_id`, `image_id`),
  CONSTRAINT `fk_wowgallery_smartalbum_album`
    FOREIGN KEY (`smart_album_id`) REFERENCES `#__wowgallery_albums` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_wowgallery_smartalbum_image`
    FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wowgallery_derivatives` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `image_id` int unsigned NOT NULL,
  `variant_type` varchar(20) NOT NULL,
  `format` varchar(10) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `width` smallint unsigned DEFAULT NULL,
  `height` smallint unsigned DEFAULT NULL,
  `file_size` int unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `error_message` text DEFAULT NULL,
  `source_hash` char(32) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `generated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_image_variant` (`image_id`, `variant_type`),
  CONSTRAINT `fk_wowgallery_derivatives_image`
    FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


=== END OF FILE ===



--- FILE: admin/sql/uninstall.mysql.utf8.sql ---

DROP TABLE IF EXISTS `#__wowgallery_smart_album_images`;
DROP TABLE IF EXISTS `#__wowgallery_image_tags`;
DROP TABLE IF EXISTS `#__wowgallery_tags`;
DROP TABLE IF EXISTS `#__wowgallery_derivatives`;
DROP TABLE IF EXISTS `#__wowgallery_images`;
DROP TABLE IF EXISTS `#__wowgallery_albums`;
DROP TABLE IF EXISTS `#__wowgallery_sync_queue`;


=== END OF FILE ===



--- FILE: admin/src/Console/DiscoverImagesCommand.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Console;

defined('_JEXEC') or die;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService;

class DiscoverImagesCommand extends Command
{
	protected static $defaultName = 'wowgallery:discover';

	private DatabaseInterface $db;
	private SyncService $syncService;

	public function __construct(DatabaseInterface $db, SyncService $syncService)
	{
		parent::__construct();
		$this->db = $db;
		$this->syncService = $syncService;
	}

	protected function configure(): void
	{
		$this->setDescription('Discovers new or changed images in the album folders and adds them to the sync queue.')
			->setHelp('This command processes the folders and adds jobs to the queue. It does not generate thumbnails.')
			->addOption('album-id', null, InputOption::VALUE_OPTIONAL, 'Limit discovery to a specific album ID');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$io = new SymfonyStyle($input, $output);
		$io->title('WowGallery - Discover Images');

		$albumId = $input->getOption('album-id');

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_albums'))
			->where($this->db->quoteName('published') . ' = 1')
			->where($this->db->quoteName('folder_path') . ' IS NOT NULL');

		if ($albumId !== null) {
			$query->where($this->db->quoteName('id') . ' = ' . (int) $albumId);
		}

		$this->db->setQuery($query);
		$albums = $this->db->loadObjectList();

		if (empty($albums)) {
			$io->warning('No published albums found with a valid folder_path.');
			return Command::SUCCESS;
		}

		$totalJobsQueued = 0;

		foreach ($albums as $album) {
			try {
				$newJobs = $this->syncService->sync($album, $this->db, false);
				$totalJobsQueued += $newJobs;
				$io->text("Album ID {$album->id}: Queued {$newJobs} jobs.");
			} catch (\Exception $e) {
				$io->error("Error discovering Album ID {$album->id}: " . $e->getMessage());
			}
		}

		$io->success("Discovery complete! {$totalJobsQueued} items queued. Run wowgallery:sync to process them.");

		return Command::SUCCESS;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Console/SyncImagesCommand.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Console;

defined('_JEXEC') or die;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExifService;
use Symfony\Component\Console\Input\InputOption;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

class SyncImagesCommand extends Command
{
	/**
	 * The default command name
	 *
	 * @var string
	 */
	protected static $defaultName = 'wowgallery:sync';

	/**
	 * @var DatabaseInterface
	 */
	private $db;

	/**
	 * @var SyncQueueRepository
	 */
	private $queueRepo;

	/**
	 * @var ThumbnailService
	 */
	private $thumbService;

	public function __construct(DatabaseInterface $db, ThumbnailService $thumbService, SyncQueueRepository $queueRepo)
	{
		parent::__construct();
		$this->db = $db;
		$this->thumbService = $thumbService;
		$this->queueRepo = $queueRepo;
	}

	/**
	 * Configures the current command.
	 */
	protected function configure(): void
	{
		$this->setDescription('Processes the pending image synchronization queue in batches.')
			->setHelp('This command processes pending images in the wowgallery sync queue and generates thumbnails.')
			->addOption('max-time', null, InputOption::VALUE_OPTIONAL, 'Maximum execution time in seconds', 55);
	}

	/**
	 * Executes the current command.
	 */
	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$startTime = time();
		$maxTime = (int) $input->getOption('max-time');
		$io = new SymfonyStyle($input, $output);
		$io->title('WowGallery Sync Processor');

		$limit = 50;
		$jobs = $this->queueRepo->getPendingJobs($limit);

		if (empty($jobs)) {
			$io->success('No pending jobs found.');
			return Command::SUCCESS;
		}

		$io->writeln(sprintf('Processing %d jobs...', count($jobs)));

		// Pre-load parameters
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$format = $params->get('param_image_format', 'jpg');

		$processedCount = 0;
		$errorCount = 0;
		
		$albumCache = [];
		$settingsCache = [];
		$orderingCache = [];

		foreach ($jobs as $job) {
			if ((time() - $startTime) >= $maxTime) {
				$io->warning(sprintf('Max execution time of %d seconds reached. Stopping early.', $maxTime));
				break;
			}

			$this->queueRepo->updateJobStatus($job->id, 'processing');
			$albumId = (int) $job->album_id;

			try {
				if (!isset($albumCache[$albumId])) {
					$albumCache[$albumId] = $this->loadAlbum($albumId);
					if (!$albumCache[$albumId]) {
						throw new \Exception('Album not found.');
					}
					$orderingCache[$albumId] = $this->getMaxOrdering($albumId) + 1;
					// Cache settings to avoid redundant queries
					$settingsCache[$albumId] = SettingsResolver::resolve($albumCache[$albumId]);
				} else {
					$orderingCache[$albumId]++;
				}

				$this->processJob($job, $format, $albumCache[$albumId], $settingsCache[$albumId], $orderingCache[$albumId]);
				$this->queueRepo->updateJobStatus($job->id, 'completed');
				$processedCount++;
			} catch (\Exception $e) {
				$this->queueRepo->updateJobStatus($job->id, 'error', $e->getMessage());
				$io->error(sprintf('Error processing job ID %d: %s', $job->id, $e->getMessage()));
				$errorCount++;
			}

			if (function_exists('gc_collect_cycles')) {
				gc_collect_cycles();
			}
		}

		if ($errorCount > 0) {
			$io->warning(sprintf('Finished with %d successes and %d errors.', $processedCount, $errorCount));
		} else {
			$io->success(sprintf('Successfully processed %d jobs.', $processedCount));
		}

		return Command::SUCCESS;
	}

	private function loadAlbum(int $albumId): ?object
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_albums'))
			->where($this->db->quoteName('id') . ' = :albumId')
			->bind(':albumId', $albumId);
		$this->db->setQuery($query);
		return $this->db->loadObject();
	}

	private function getMaxOrdering(int $albumId): int
	{
		$query = $this->db->getQuery(true)
			->select('MAX(' . $this->db->quoteName('ordering') . ')')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = :albumId')
			->bind(':albumId', $albumId);
		$this->db->setQuery($query);
		return (int) $this->db->loadResult();
	}

	private function processJob($job, string $format, object $album, object $settings, int $ordering): void
	{
		$jobType = $job->job_type ?? 'insert';
		
		$handlers = [
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\ForceRebuildJobHandler($this->db, $this->queueRepo),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\SyncAlbumJobHandler($this->db, \Joomla\CMS\Factory::getApplication()->getContainer()->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class)),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\SmartAlbumJobHandler($this->db, $this->queueRepo, new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SmartAlbumSyncService($this->db)),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\ProcessImageJobHandler($this->db, $this->thumbService)
		];

		foreach ($handlers as $handler) {
			if ($handler->canHandle($jobType)) {
				$handler->handle($job, $album, $settings, $format, $ordering);
				return;
			}
		}

		throw new \Exception('No handler found for job_type: ' . $jobType);
	}


=== END OF FILE ===



--- FILE: admin/src/Controller/AlbumsController.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AlbumsController extends BaseController
{
	/**
	 * Save an album (create or update)
	 */
	public function save()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app   = Factory::getApplication();
		$input = $app->getInput();
		$data  = $input->get('jform', [], 'array');

		// Generate alias from title if empty
		if (empty($data['alias']) && !empty($data['title'])) {
			$data['alias'] = $this->generateAlias($data['title']);
		}

		// Sanitize alias
		$data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['alias']);

		$model  = $this->getModel('Albums');
		$result = $model->saveAlbum($data);

		// Save images data (title, published, ordering)
		$imagesData = $input->get('images', [], 'array');
		if (!empty($imagesData)) {
			$model->saveImages($imagesData);
		}

		if ($result) {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_SAVED'), 'success');
		} else {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_SAVE_ERROR'), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
	}

	/**
	 * Delete an album
	 */
	public function delete()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();

		// Authorization check
		if (!$app->getIdentity()->authorise('core.delete', 'com_wowgallery')) {
			$app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
			$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
			return;
		}

		$id = $this->input->getInt('id', 0);

		if ($id > 0) {
			$model  = $this->getModel('Albums');
			$result = $model->deleteAlbum($id);

			if ($result) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_DELETED'), 'success');
			} else {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_DELETE_ERROR'), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
	}

	/**
	 * Trigger sync for a specific album
	 */
	public function sync()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id  = $this->input->getInt('id', 0);

		if ($id > 0) {
			try {
				$model = $this->getModel('Albums');
				$album = $model->getAlbum($id);

				if ($album && !empty($album->folder_path)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					$repo->addSyncAlbumJob($id);
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_QUEUED'), 'success');
				} elseif ($album && empty($album->folder_path) && !empty($album->smart_filter)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					$repo->addSmartAlbumJob($id);
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_QUEUED'), 'success');
				} else {
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND'), 'warning');
				}
			} catch (\Throwable $e) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Trigger force sync (deletes cache folder and regenerates all thumbnails)
	 */
	public function forcesync()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id  = $this->input->getInt('id', 0);

		if ($id > 0) {
			try {
				$model = $this->getModel('Albums');
				$album = $model->getAlbum($id);

				if ($album && !empty($album->folder_path)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					
					// Nur einen Queue-Marker-Job einfügen, kein Dateisystem-Zugriff hier
					$repo->addForceRebuildJob($id);

					$app->enqueueMessage(Text::_('COM_WOWGALLERY_FORCE_REBUILD_QUEUED'), 'success');
				} else {
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND'), 'warning');
				}
			} catch (\Throwable $e) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Generate a URL-safe alias from a title
	 */
	private function generateAlias(string $title): string
	{
		$alias = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($title);

		if (empty($alias)) {
			$alias = Factory::getDate()->format('Y-m-d-H-i-s');
		}

		return $alias;
	}

	/**
	 * Publish selected images
	 */
	public function publishImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->publishImages($cid, 1);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_PUBLISHED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Unpublish selected images
	 */
	public function unpublishImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->publishImages($cid, 0);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Delete selected images
	 */
	public function deleteImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->deleteImages($cid, $id);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_DELETED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Get the current sync queue status for an album (JSON)
	 */
	public function queueStatus()
	{
		$app = Factory::getApplication();
		$id = $this->input->getInt('id', 0);
		
		$db = $app->getContainer()->get('DatabaseDriver');
		$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
		
		$count = $repo->getPendingCountByAlbum($id);
		
		echo json_encode(['pending' => $count]);
		$app->close();
	}

	/**
	 * Sync all albums
	 */
	public function syncAll()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$db = $app->getContainer()->get('DatabaseDriver');
		
		try {
			// Get all albums
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__wowgallery_albums'))
				->where($db->quoteName('published') . ' = 1');
			$albums = $db->setQuery($query)->loadObjectList();
			
			$queueRepo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
			
			$queuedCount = 0;
			foreach ($albums as $album) {
				if (!empty($album->folder_path)) {
					$queueRepo->addSyncAlbumJob((int) $album->id);
					$queuedCount++;
				} elseif (empty($album->folder_path) && !empty($album->smart_filter)) {
					$queueRepo->addSmartAlbumJob((int) $album->id);
					$queuedCount++;
				}
			}
			
			$app->enqueueMessage(Text::sprintf('Es wurden %d Alben zur asynchronen Synchronisation in die Warteschlange eingereiht.', $queuedCount), 'success');
		} catch (\Throwable $e) {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
	}

	/**
	 * Clear thumbnail cache
	 */
	public function clearCache()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		
		$cacheDir = JPATH_SITE . '/media/com_wowgallery/cache';
		if (\Joomla\Filesystem\Folder::exists($cacheDir)) {
			// Set all derivatives to stale in DB
			$db = $app->getContainer()->get('DatabaseDriver');
			$query = $db->getQuery(true)
				->update($db->quoteName('#__wowgallery_derivatives'))
				->set($db->quoteName('status') . ' = ' . $db->quote('stale'));
			$db->setQuery($query)->execute();
			
			\Joomla\Filesystem\Folder::delete($cacheDir);
			\Joomla\Filesystem\Folder::create($cacheDir);
		}
		
		$app->enqueueMessage(Text::_('COM_WOWGALLERY_CACHE_CLEARED'), 'success');
		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
	}

	/**
	 * Retry a failed sync job
	 */
	public function retryJob()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id = $this->input->getInt('id', 0);

		if ($id > 0) {
			$db = $app->getContainer()->get('DatabaseDriver');
			
			// Change status back to pending
			$query = $db->getQuery(true)
				->update($db->quoteName('#__wowgallery_sync_queue'))
				->set($db->quoteName('status') . ' = ' . $db->quote('pending'))
				->set($db->quoteName('error_message') . ' = NULL')
				->set($db->quoteName('attempt_count') . ' = 0') // Reset attempts to give it a fresh start
				->where($db->quoteName('id') . ' = ' . (int) $id);
				
			$db->setQuery($query)->execute();
			
			$app->enqueueMessage('Job #' . $id . ' queued for retry.', 'success');
		}

		// If it's an AJAX request (like from the dashboard table), close the app. Otherwise redirect.
		if ($this->input->get('format') === 'json' || $this->input->isAjax()) {
			echo new \Joomla\CMS\Response\JsonResponse(null, 'Job queued for retry.', false);
			$app->close();
		} else {
			$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/Controller/DisplayController.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DisplayController extends BaseController
{
	protected $default_view = 'dashboard';

	public function display($cachable = false, $urlparams = [])
	{
		$view = $this->input->getCmd('view', $this->default_view);
		$this->input->set('view', $view);

		return parent::display($cachable, $urlparams);
	}
}


=== END OF FILE ===



--- FILE: admin/src/Controller/ExportController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExportService;

class ExportController extends BaseController
{
    public function export()
    {
        $app = Factory::getApplication();
        
        // B5-08: Check ACL for security
        if (!$app->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            throw new \Exception(\Joomla\CMS\Language\Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        $db = Factory::getContainer()->get('DatabaseDriver');
        
        $exportService = new ExportService($db);
        $json = $exportService->generateExport();

        $filename = 'wowgallery_backup_' . date('Ymd_His') . '.json';

        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $app->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"', true);
        $app->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate', true);
        $app->setHeader('Pragma', 'no-cache', true);
        
        echo $json;
        $app->close();
    }
}


=== END OF FILE ===



--- FILE: admin/src/Controller/ImagesController.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService;

class ImagesController extends AdminController
{
    public function __construct($config = array())
    {
        parent::__construct($config);
    }

    public function getModel($name = 'Image', $prefix = 'Administrator', $config = array('ignore_request' => true))
    {
        return parent::getModel($name, $prefix, $config);
    }

    /**
     * AJAX endpoint to save order via drag & drop.
     */
    public function saveOrderAjax()
    {
        $this->checkToken('request');

        $pks   = $this->input->post->get('cid', [], 'array');
        $order = $this->input->post->get('order', [], 'array');

        $model = $this->getModel();

        $return = $model->saveorder($pks, $order);

        if ($return) {
            echo new JsonResponse(null, \Joomla\CMS\Language\Text::_('JLIB_APPLICATION_SUCCESS_ORDERING_SAVED'), false);
        } else {
            echo new JsonResponse(null, \Joomla\CMS\Language\Text::_('JLIB_APPLICATION_ERROR_ORDERING_FAILED'), true);
        }

        Factory::getApplication()->close();
    }
    
    /**
     * Override delete to also delete the physical files + thumbnails.
     * We'll use the ImageDeletionService for this.
     */
    public function delete()
    {
        $this->checkToken();

        $pks = $this->input->post->get('cid', array(), 'array');
        if (empty($pks)) {
            $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=images', false), \Joomla\CMS\Language\Text::_('JERROR_NO_ITEMS_SELECTED'), 'error');
            return false;
        }

        $deletionService = Factory::getContainer()->get(ImageDeletionService::class);
        $db = Factory::getContainer()->get('DatabaseDriver');
        
        // Group items by album_id so we can call deleteImages properly
        $query = $db->getQuery(true)
            ->select('id, album_id')
            ->from($db->quoteName('#__wowgallery_images'))
            ->whereIn($db->quoteName('id'), array_map('intval', $pks));
        $images = $db->setQuery($query)->loadObjectList();

        $byAlbum = [];
        foreach ($images as $img) {
            $byAlbum[(int) $img->album_id][] = (int) $img->id;
        }

        $successCount = 0;
        foreach ($byAlbum as $albumId => $ids) {
            if ($deletionService->deleteImages($ids, $albumId)) {
                $successCount += count($ids);
            }
        }
        
        $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=images', false), \Joomla\CMS\Language\Text::sprintf('COM_WOWGALLERY_N_ITEMS_DELETED', $successCount));
        return true;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Controller/ImportController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImportService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ImportController extends BaseController
{
    public function import()
    {
        $app = Factory::getApplication();
        
        // 4. CSRF-Token Check
        $this->checkToken();

        $input = $app->getInput();
        $file = $input->files->get('import_file');

        if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_NO_FILE'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 1. MIME-Type & Extension Check
        if ($file['type'] !== 'application/json' && $file['type'] !== 'text/plain') {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_MIME'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 2. Dateigröße Limit (max 10MB)
        if ($file['size'] > 10 * 1024 * 1024) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SIZE'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $jsonStr = file_get_contents($file['tmp_name']);
        if (!$jsonStr) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_READ'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $data = json_decode($jsonStr, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_INVALID_JSON'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 3. JSON-Schema-Validierung
        if (!isset($data['meta']) || !isset($data['meta']['version'])) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SCHEMA_META'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }
        
        if (!isset($data['albums']) || !is_array($data['albums'])) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SCHEMA_ALBUMS'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $db = Factory::getContainer()->get('DatabaseDriver');
        $queueRepo = new SyncQueueRepository($db);
        $policyService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService();
        $importService = new ImportService($db, $queueRepo, $policyService);

        try {
            $result = $importService->execute($data);
            $app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_IMPORT_SUCCESS', $result['albums_imported'], $result['images_imported'], $result['tags_imported']), 'success');
        } catch (\Throwable $e) {
            $app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_IMPORT_FAILED', $e->getMessage()), 'error');
        }

        $app->redirect('index.php?option=com_wowgallery&view=dashboard');
    }
}


=== END OF FILE ===



--- FILE: admin/src/Controller/TagController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

class TagController extends FormController
{
}


=== END OF FILE ===



--- FILE: admin/src/Controller/TagsController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

class TagsController extends AdminController
{
    public function getModel($name = 'Tag', $prefix = 'Administrator', $config = array('ignore_request' => true))
    {
        $model = parent::getModel($name, $prefix, $config);

        return $model;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Dto/AlbumDto.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

readonly class AlbumDto
{
    public int $id;
    public ?int $parent_id;
    public string $title;
    public string $sub_title;
    public string $alias;
    public string $description;
    public string $folder_path;
    public string $cover_image;
    public int $cover_auto;
    
    // Cascading Settings
    public ?string $param_layout;
    public ?string $param_image_format;
    public ?int $param_quality_jpg;
    public ?int $param_quality_webp;
    public ?int $param_quality_avif;
    public ?int $param_columns;
    public ?int $param_columns_tablet;
    public ?int $param_columns_mobile;
    public ?int $param_row_height;
    public ?string $param_size;
    public ?int $param_lightbox;
    public ?string $param_lightbox_effect;
    public ?int $param_lightbox_duration;
    public ?string $param_hover_effect;
    public ?string $param_captions;
    public ?string $param_color_bg;
    public ?string $param_color_text_below;
    public ?string $param_color_bg_overlay;
    public ?string $param_color_text_overlay;
    public ?int $param_download;
    public ?int $param_watermark;
    public ?string $watermark_image;
    public ?string $watermark_text;
    public ?int $watermark_opacity;
    public ?int $param_keyboard;
    public ?string $param_order;
    public ?string $param_pagination;
    public ?int $param_limit;
    public ?int $param_step;
    public ?int $param_social_share;
    public ?string $password;
    public ?string $smart_filter;
    
    public int $published;
    public int $ordering;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->parent_id = !empty($data['parent_id']) ? (int) $data['parent_id'] : null;
        $this->title = trim($data['title'] ?? '');
        $this->sub_title = trim($data['sub_title'] ?? '');
        $this->alias = trim($data['alias'] ?? '');
        $this->description = $data['description'] ?? '';
        $this->folder_path = $data['folder_path'] ?? '';
        $this->cover_image = $data['cover_image'] ?? '';
        $this->cover_auto = isset($data['cover_auto']) ? (int) $data['cover_auto'] : 1;
        
        $this->published = isset($data['published']) ? (int) $data['published'] : 1;
        $this->ordering = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;

        // Nullable param bindings
        $nullableStrings = [
            'param_layout', 'param_image_format', 'param_size', 'param_lightbox_effect',
            'param_hover_effect', 'param_captions', 'param_color_bg', 'param_color_text_below',
            'param_color_bg_overlay', 'param_color_text_overlay', 'param_order', 'param_pagination',
            'watermark_image', 'watermark_text', 'password', 'smart_filter'
        ];
        
        foreach ($nullableStrings as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $this->{$field} = (string) $data[$field];
            } else {
                $this->{$field} = null;
            }
        }

        $nullableInts = [
            'param_quality_jpg', 'param_quality_webp', 'param_quality_avif', 'param_columns',
            'param_columns_tablet', 'param_columns_mobile', 'param_row_height',
            'param_lightbox', 'param_lightbox_duration', 'param_download', 'param_watermark',
            'watermark_opacity', 'param_keyboard', 'param_limit', 'param_step', 'param_social_share'
        ];

        foreach ($nullableInts as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $this->{$field} = (int) $data[$field];
            } else {
                $this->{$field} = null;
            }
        }
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function($value) {
            return $value !== null;
        });
    }
}


=== END OF FILE ===



--- FILE: admin/src/Dto/ImageDto.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

readonly class ImageDto
{
    public int $id;
    public int $album_id;
    public string $filename;
    public string $title;
    public string $description;
    public ?int $width;
    public ?int $height;
    public ?int $filesize;
    public ?string $mime_type;
    public ?string $exif_date_taken;
    public ?string $exif_camera;
    public ?int $exif_orientation;
    public int $published;
    public int $ordering;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->album_id = (int) ($data['album_id'] ?? 0);
        $this->filename = trim($data['filename'] ?? '');
        $this->title = trim($data['title'] ?? '');
        $this->description = $data['description'] ?? '';
        
        $this->width = isset($data['width']) && $data['width'] !== '' ? (int) $data['width'] : null;
        $this->height = isset($data['height']) && $data['height'] !== '' ? (int) $data['height'] : null;
        $this->filesize = isset($data['filesize']) && $data['filesize'] !== '' ? (int) $data['filesize'] : null;
        
        $this->mime_type = !empty($data['mime_type']) ? (string) $data['mime_type'] : null;
        $this->exif_date_taken = !empty($data['exif_date_taken']) ? (string) $data['exif_date_taken'] : null;
        $this->exif_camera = !empty($data['exif_camera']) ? (string) $data['exif_camera'] : null;
        $this->exif_orientation = isset($data['exif_orientation']) && $data['exif_orientation'] !== '' ? (int) $data['exif_orientation'] : null;

        $this->published = isset($data['published']) ? (int) $data['published'] : 1;
        $this->ordering = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function($value) {
            return $value !== null;
        });
    }
}


=== END OF FILE ===



--- FILE: admin/src/Dto/ReconciliationResult.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

class ReconciliationResult
{
	/**
	 * @var array<array{filename: string, type: string}>
	 */
	private array $newJobs = [];

	/**
	 * @var array<array{filename: string, type: string}>
	 */
	private array $updateJobs = [];

	/**
	 * @var int[]
	 */
	private array $removedImageIds = [];

	public function addNewJob(string $filename): void
	{
		$this->newJobs[] = ['filename' => $filename, 'type' => 'insert'];
	}

	public function addUpdateJob(string $filename): void
	{
		$this->updateJobs[] = ['filename' => $filename, 'type' => 'update'];
	}

	public function addRemovedImageId(int $id): void
	{
		$this->removedImageIds[] = $id;
	}

	public function getNewJobs(): array
	{
		return $this->newJobs;
	}

	public function getUpdateJobs(): array
	{
		return $this->updateJobs;
	}

	public function getRemovedImageIds(): array
	{
		return $this->removedImageIds;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Dto/ScannedFileInfo.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

class ScannedFileInfo
{
	public string $filename;
	public string $extension;
	public int $mtime;
	public int $size;

	public function __construct(string $filename, string $extension, int $mtime, int $size)
	{
		$this->filename = $filename;
		$this->extension = $extension;
		$this->mtime = $mtime;
		$this->size = $size;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Exception/InvalidPathException.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Exception;

defined('_JEXEC') or die;

class InvalidPathException extends \RuntimeException
{
}


=== END OF FILE ===



--- FILE: admin/src/Extension/WowGalleryComponent.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;

class WowGalleryComponent extends MVCComponent
{
}


=== END OF FILE ===



--- FILE: admin/src/Field/CoverPickerField.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

class CoverPickerField extends FormField
{
    protected $type = 'CoverPicker';

    protected function getInput()
    {
        HTMLHelper::_('script', 'com_wowgallery/wowgallery-cover-picker.js', ['version' => 'auto', 'relative' => true]);

        $html = [];
        $html[] = '<div class="wowgallery-cover-picker" id="' . $this->id . '_container">';
        
        // The hidden input that actually stores the value (the filename)
        $html[] = '<input type="hidden" name="' . $this->name . '" id="' . $this->id . '" value="' . htmlspecialchars($this->value, ENT_COMPAT, 'UTF-8') . '" />';
        
        $albumId = $this->form->getValue('id');
        
        if (empty($albumId)) {
            $html[] = '<div class="alert alert-info">' . Text::_('COM_WOWGALLERY_SAVE_ALBUM_FOR_COVER') . '</div>';
        } else {
            // Load the first 50 images to show in a grid
            $db = Factory::getContainer()->get('DatabaseDriver');
            $query = $db->getQuery(true)
                ->select('*')
                ->from($db->quoteName('#__wowgallery_images'))
                ->where($db->quoteName('album_id') . ' = ' . (int) $albumId)
                ->order($db->quoteName('ordering') . ' ASC');
            $images = $db->setQuery($query, 0, 50)->loadObjectList() ?: [];
            
            if (!empty($images)) {
                $factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
                
                $fakeSettings = new \stdClass();
                $fakeSettings->image_format = 'jpg';
                
                // Map the images to MediaViewModel
                $images = $factory->createFromImages($images, $fakeSettings);
            }
            
            if (empty($images)) {
                $html[] = '<div class="alert alert-warning">' . Text::_('COM_WOWGALLERY_NO_IMAGES_FOR_COVER') . '</div>';
            } else {
                $html[] = '<div class="cover-grid" style="display: flex; flex-wrap: wrap; gap: 10px; max-height: 300px; overflow-y: auto; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">';
                
                $siteUrl = rtrim(\Joomla\CMS\Uri\Uri::root(), '/') . '/';
                
                foreach ($images as $img) {
                    $isSelected = ($this->value === $img->getFilename());
                    $border = $isSelected ? 'border: 3px solid #0d6efd;' : 'border: 3px solid transparent;';
                    
                    // Thumb URL via MediaViewModel
                    $thumbUrl = $img->getPreviewUrl('s', 'jpg');
                    if (!preg_match('#^https?://#i', $thumbUrl)) {
                        $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
                    }
                    
                    $html[] = '<div class="cover-item" data-filename="' . htmlspecialchars($img->getFilename(), ENT_QUOTES, 'UTF-8') . '" style="cursor: pointer; ' . $border . ' border-radius: 4px; overflow: hidden; width: 100px; height: 100px;">';
                    $html[] = '<img src="' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;" title="' . htmlspecialchars($img->getTitle() ?: $img->getFilename(), ENT_QUOTES, 'UTF-8') . '" />';
                    $html[] = '</div>';
                }
                
                $html[] = '</div>';
                $html[] = '<div class="mt-2"><button type="button" class="btn btn-sm btn-outline-danger btn-clear-cover">' . Text::_('JCLEAR') . '</button></div>';
            }
        }
        
        $html[] = '</div>';

        return implode('', $html);
    }
}


=== END OF FILE ===



--- FILE: admin/src/Field/ManageImagesField.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

class ManageImagesField extends FormField
{
    protected $type = 'ManageImages';

    protected function getInput()
    {
        $albumId = $this->form->getValue('id');
        
        if (empty($albumId)) {
            return '<div class="alert alert-info mb-0">' . Text::_('COM_WOWGALLERY_SAVE_ALBUM_FIRST') . '</div>';
        }

        $url = Route::_('index.php?option=com_wowgallery&view=images&filter[album_id]=' . (int)$albumId);
        
        return '<a href="' . $url . '" class="btn btn-primary"><span class="icon-images me-1"></span>' . Text::_('COM_WOWGALLERY_MANAGE_IMAGES_BTN') . '</a>';
    }
}


=== END OF FILE ===



--- FILE: admin/src/Field/WowfolderlistField.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Filesystem\Folder;

/**
 * Custom field to display a recursive list of all image folders.
 */
class WowfolderlistField extends ListField
{
	protected $type = 'Wowfolderlist';

	protected function getOptions()
	{
		$options = parent::getOptions();
		
		$base = JPATH_ROOT . '/images';
		$realBase = realpath($base);
		
		if ($realBase && is_dir($realBase)) {
			try {
				@set_time_limit(5);
				$iterator = new \RecursiveIteratorIterator(
					new \RecursiveDirectoryIterator($realBase, \RecursiveDirectoryIterator::SKIP_DOTS),
					\RecursiveIteratorIterator::SELF_FIRST
				);
				
				// Limit recursion depth to 3 to prevent OOM errors on large servers
				$iterator->setMaxDepth(3);

				$folderPaths = [];

				foreach ($iterator as $path => $dir) {
					if ($dir->isDir()) {
						$realPath = realpath($path);
						if ($realPath === false || !str_starts_with($realPath, $realBase)) {
							continue;
						}

					    // Skip specific Joomla/hidden directories if necessary
					    $basename = $dir->getBasename();
					    if (str_starts_with($basename, '.') || in_array($basename, ['CVS', '__MACOSX'])) {
					        continue;
					    }
						$folderPaths[] = $realPath;
					}
				}
				
				if (!empty($folderPaths)) {
					sort($folderPaths);
					$rootPath = realpath(JPATH_ROOT);
					foreach ($folderPaths as $folder) {
						$rel = str_replace($rootPath . DIRECTORY_SEPARATOR, '', $folder);
						$rel = str_replace('\\', '/', $rel); // normalize for HTML value
						$options[] = HTMLHelper::_('select.option', $rel, $rel);
					}
				}
			} catch (\Exception $e) {
				// Handle permission/read errors gracefully
			}
		}
		
		return $options;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Model/AlbumsModel.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class AlbumsModel extends BaseDatabaseModel
{
	private \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository $repository;

	public function __construct($config = [])
	{
		parent::__construct($config);
		$this->repository = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository($this->getDatabase());
	}

	public function getItems(): array
	{
		return $this->repository->getItems();
	}

	public function getAlbum(int $id): ?object
	{
		return $this->repository->getAlbum($id);
	}

	public function getImages(int $albumId): array
	{
		return $this->repository->getImages($albumId);
	}

	public function getParentOptions(int $excludeId = 0): array
	{
		return $this->repository->getParentOptions($excludeId);
	}

	public function saveAlbum(array $data): bool
	{
		$dto = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\AlbumDto($data);
		$userId = (int) Factory::getApplication()->getIdentity()->id;
		return $this->repository->saveAlbum($dto, $userId);
	}

	public function deleteAlbum(int $id): bool
	{
		$deletionService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService($this->getDatabase(), $this->repository);
		return $deletionService->deleteAlbum($id);
	}

	public function saveImages(array $imagesData): bool
	{
		return $this->repository->saveImagesBatch($imagesData);
	}

	public function publishImages(array $ids, int $state): bool
	{
		return $this->repository->publishImages($ids, $state);
	}

	public function deleteImages(array $ids, int $albumId): bool
	{
		$deletionService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService($this->getDatabase(), $this->repository);
		return $deletionService->deleteImages($ids, $albumId);
	}
}


=== END OF FILE ===



--- FILE: admin/src/Model/DashboardModel.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;
use Joomla\Filesystem\Folder;
use Joomla\Filesystem\File;

class DashboardModel extends BaseDatabaseModel
{
    public function getStats(): object
    {
        $db = $this->getDatabase();
        
        // Count Albums
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_albums'));
        $albumCount = (int) $db->setQuery($query)->loadResult();

        // Count Images and SUM filesize
        $query = $db->getQuery(true)
            ->select('COUNT(id) as img_count, SUM(filesize) as total_size')
            ->from($db->quoteName('#__wowgallery_images'));
        $imgStats = $db->setQuery($query)->loadObject();

        $imageCount = (int) ($imgStats->img_count ?? 0);
        $totalSize = (int) ($imgStats->total_size ?? 0);

        // Jobs
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_sync_queue'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('pending'));
        $pendingJobs = (int) $db->setQuery($query)->loadResult();

        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_sync_queue'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('error'));
        $failedJobs = (int) $db->setQuery($query)->loadResult();

        // Calculate cache size
        $cacheSize = $this->getCacheSize();

        return (object)[
            'albums' => $albumCount,
            'images' => $imageCount,
            'total_size' => $totalSize,
            'pending_jobs' => $pendingJobs,
            'failed_jobs' => $failedJobs,
            'cache_size' => $cacheSize
        ];
    }

    public function getFailedJobs(): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('q.*, a.title as album_title')
            ->from($db->quoteName('#__wowgallery_sync_queue', 'q'))
            ->join('LEFT', $db->quoteName('#__wowgallery_albums', 'a') . ' ON a.id = q.album_id')
            ->where($db->quoteName('q.status') . ' = ' . $db->quote('error'))
            ->order($db->quoteName('q.created_at') . ' DESC')
            ->setLimit(10);
            
        return $db->setQuery($query)->loadObjectList() ?: [];
    }

    private function getCacheSize(): int
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('COALESCE(SUM(file_size), 0)')
            ->from($db->quoteName('#__wowgallery_derivatives'));
            
        return (int) $db->setQuery($query)->loadResult();
    }
}


=== END OF FILE ===



--- FILE: admin/src/Model/ImageModel.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;

class ImageModel extends AdminModel
{
    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm('com_wowgallery.image', 'image', array('control' => 'jform', 'load_data' => $loadData));

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_wowgallery.edit.image.data', array());

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }
    
    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        
        if ($item && $item->id > 0) {
            // Load tags
            $db = $this->getDatabase();
            $query = $db->getQuery(true)
                ->select($db->quoteName('tag_id'))
                ->from($db->quoteName('#__wowgallery_image_tags'))
                ->where($db->quoteName('image_id') . ' = ' . (int) $item->id);
                
            $item->tags = $db->setQuery($query)->loadColumn();
        }
        
        return $item;
    }

    public function save($data)
    {
        // Extract tags to save them separately since they are in a pivot table
        $tags = isset($data['tags']) ? (array) $data['tags'] : [];
        unset($data['tags']);



        $data['modified'] = Factory::getDate()->toSql();

        if (parent::save($data)) {
            $id = $this->getState($this->getName() . '.id');
            $this->saveTags($id, $tags);
            return true;
        }

        return false;
    }

    private function saveTags($imageId, array $tags)
    {
        $db = $this->getDatabase();

        // Delete existing tags
        $query = $db->getQuery(true)
            ->delete($db->quoteName('#__wowgallery_image_tags'))
            ->where($db->quoteName('image_id') . ' = ' . (int) $imageId);
        $db->setQuery($query)->execute();

        // Insert new tags
        if (!empty($tags)) {
            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__wowgallery_image_tags'))
                ->columns([$db->quoteName('image_id'), $db->quoteName('tag_id')]);
                
            foreach ($tags as $tagId) {
                if ($tagId > 0) {
                    $query->values((int) $imageId . ', ' . (int) $tagId);
                }
            }
            $db->setQuery($query)->execute();
        }
    }
}


=== END OF FILE ===



--- FILE: admin/src/Model/ImagesModel.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

class ImagesModel extends ListModel
{
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id', 'a.id',
                'title', 'a.title',
                'filename', 'a.filename',
                'published', 'a.published',
                'ordering', 'a.ordering',
                'album_id', 'a.album_id',
                'created', 'a.created'
            );
        }

        parent::__construct($config);
    }

    protected function populateState($ordering = null, $direction = null)
    {
        $search = $this->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

        $albumId = $this->getUserStateFromRequest($this->context . '.filter.album_id', 'filter_album_id');
        $this->setState('filter.album_id', $albumId);

        $published = $this->getUserStateFromRequest($this->context . '.filter.published', 'filter_published', '');
        $this->setState('filter.published', $published);

        parent::populateState('a.album_id, a.ordering', 'ASC');
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select(
            $this->getState(
                'list.select',
                'a.id, a.album_id, a.filename, a.title, a.published, a.ordering, a.created, a.filesize, a.width, a.height, a.mime_type, ' .
                'al.title as album_title'
            )
        );

        $query->from($db->quoteName('#__wowgallery_images', 'a'));
        $query->join('LEFT', $db->quoteName('#__wowgallery_albums', 'al') . ' ON al.id = a.album_id');

        // Filter by album
        $albumId = $this->getState('filter.album_id');
        if (is_numeric($albumId)) {
            $query->where($db->quoteName('a.album_id') . ' = :album_id')
                  ->bind(':album_id', $albumId, ParameterType::INTEGER);
        }

        // Filter by published state
        $published = $this->getState('filter.published');
        if (is_numeric($published)) {
            $query->where($db->quoteName('a.published') . ' = :published')
                  ->bind(':published', $published, ParameterType::INTEGER);
        } elseif ($published === '') {
            $query->where($db->quoteName('a.published') . ' IN (0, 1)');
        }

        // Filter by search
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $search = '%' . strtolower($search) . '%';
            $query->where('(' . $db->quoteName('a.title') . ' LIKE :search1 OR ' . $db->quoteName('a.filename') . ' LIKE :search2)')
                  ->bind(':search1', $search)
                  ->bind(':search2', $search);
        }

        $query->order($db->escape($this->getState('list.ordering', 'a.album_id')) . ' ' . $db->escape($this->getState('list.direction', 'ASC')));
        if ($this->getState('list.ordering', 'a.album_id') === 'a.album_id') {
            $query->order($db->quoteName('a.ordering') . ' ASC');
        }

        return $query;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Model/TagModel.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;

class TagModel extends AdminModel
{
    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm('com_wowgallery.tag', 'tag', array('control' => 'jform', 'load_data' => $loadData));

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_wowgallery.edit.tag.data', array());

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }

    public function save($data)
    {
        if (empty($data['alias']) && !empty($data['title'])) {
            $data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['title']);
        } else {
            $data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['alias']);
        }
        
        return parent::save($data);
    }
}


=== END OF FILE ===



--- FILE: admin/src/Model/TagsModel.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

class TagsModel extends ListModel
{
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id', 'a.id',
                'title', 'a.title',
                'alias', 'a.alias',
                'published', 'a.published'
            );
        }

        parent::__construct($config);
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select(
            $this->getState(
                'list.select',
                'a.id, a.title, a.alias, a.published'
            )
        );
        $query->from($db->quoteName('#__wowgallery_tags', 'a'));

        // Filter by search in title
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            if (stripos($search, 'id:') === 0) {
                $query->where('a.id = ' . (int) substr($search, 3));
            } else {
                $search = $db->quote('%' . str_replace(' ', '%', $db->escape(trim($search), true) . '%'));
                $query->where('(a.title LIKE ' . $search . ' OR a.alias LIKE ' . $search . ')');
            }
        }

        // Add the list ordering clause.
        $orderCol  = $this->state->get('list.ordering', 'a.title');
        $orderDirn = $this->state->get('list.direction', 'ASC');

        $query->order($db->escape($orderCol . ' ' . $orderDirn));

        return $query;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Repository/AlbumRepository.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class AlbumRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getApplication()->getContainer()->get(DatabaseInterface::class);
	}

	public function getItems(): array
	{
		$query = $this->db->getQuery(true);

		$query->select([
			'a.*',
			$this->db->quoteName('p.title', 'parent_title'),
		])
			->from($this->db->quoteName('#__wowgallery_albums', 'a'))
			->join('LEFT', $this->db->quoteName('#__wowgallery_albums', 'p') . ' ON ' . $this->db->quoteName('a.parent_id') . ' = ' . $this->db->quoteName('p.id'))
			->order([
				'CASE WHEN ' . $this->db->quoteName('a.parent_id') . ' IS NULL THEN 0 ELSE 1 END ASC',
				$this->db->quoteName('p.ordering') . ' ASC',
				$this->db->quoteName('a.parent_id') . ' ASC',
				$this->db->quoteName('a.ordering') . ' ASC',
			]);

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function getAlbum(int $id): ?object
	{
		$query = $this->db->getQuery(true);

		$query->select('a.*')
			->from($this->db->quoteName('#__wowgallery_albums', 'a'))
			->where($this->db->quoteName('a.id') . ' = ' . (int) $id);

		$this->db->setQuery($query);
		return $this->db->loadObject() ?: null;
	}

	public function getImages(int $albumId): array
	{
		$query = $this->db->getQuery(true);

		$query->select('*')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->order($this->db->quoteName('ordering') . ' ASC');

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function getParentOptions(int $excludeId = 0): array
	{
		$query = $this->db->getQuery(true);

		$query->select([$this->db->quoteName('id'), $this->db->quoteName('title')])
			->from($this->db->quoteName('#__wowgallery_albums'))
			->order($this->db->quoteName('title') . ' ASC');

		if ($excludeId > 0) {
			$query->where($this->db->quoteName('id') . ' != ' . (int) $excludeId);
		}

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function publishImages(array $ids, int $state): bool
	{
		if (empty($ids)) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_images'))
			->set($this->db->quoteName('published') . ' = ' . (int) $state)
			->whereIn($this->db->quoteName('id'), array_map('intval', $ids));

		$this->db->setQuery($query);
		return $this->db->execute();
	}

	public function saveImagesBatch(array $imagesData): bool
	{
		if (empty($imagesData)) {
			return true;
		}

		$casesTitle = [];
		$casesPublished = [];
		$casesOrdering = [];
		$validIds = [];

		foreach ($imagesData as $id => $data) {
			$id = (int) $id;
			if ($id <= 0) continue;

			$title     = isset($data['title']) ? $this->db->quote($data['title']) : "''";
			$published = isset($data['published']) ? 1 : 0;
			$ordering  = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;

			$casesTitle[] = "WHEN $id THEN $title";
			$casesPublished[] = "WHEN $id THEN $published";
			$casesOrdering[] = "WHEN $id THEN $ordering";
			$validIds[] = $id;
		}

		if (empty($validIds)) {
			return true;
		}

		$idList = implode(',', $validIds);
		
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_images'))
			->set($this->db->quoteName('title') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesTitle) . ' END')
			->set($this->db->quoteName('published') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesPublished) . ' END')
			->set($this->db->quoteName('ordering') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesOrdering) . ' END')
			->where($this->db->quoteName('id') . ' IN (' . $idList . ')');

		$this->db->transactionStart();
		try {
			$this->db->setQuery($query);
			$result = $this->db->execute();
			$this->db->transactionCommit();
			return $result;
		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
	
	public function saveAlbum(\ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\AlbumDto $dto, int $userId): bool
	{
		$data = $dto->toArray();
		
		$policyService = \Joomla\CMS\Factory::getApplication()->getContainer()->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService::class);
		if (!$policyService) {
			$policyService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService();
		}
		$data = $policyService->applyPolicies($data, $dto->id <= 0);

		try {
			if ($dto->id > 0) {
				$data['modified'] = Factory::getDate()->toSql();
				$data['modified_by'] = $userId;
				return $this->db->updateObject('#__wowgallery_albums', (object)$data, 'id');
			} else {
				$data['created'] = Factory::getDate()->toSql();
				$data['created_by'] = $userId;
				return $this->db->insertObject('#__wowgallery_albums', (object)$data, 'id');
			}
		} catch (\Exception $e) {
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/Repository/SyncQueueRepository.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class SyncQueueRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getApplication()->getContainer()->get(DatabaseInterface::class);
	}

	public function addJob(int $albumId, string $filename): void
	{
		$this->addJobsBatchExtended($albumId, [['filename' => $filename, 'type' => 'process_image']]);
	}

	public function addForceRebuildJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'force_rebuild', ['filename' => '__force_rebuild__'], 1);
	}

	public function addSyncAlbumJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'sync_album', ['filename' => '__sync_album__'], 2);
	}

	public function addSmartAlbumJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'smart_album', ['filename' => '__smart_album__'], 2);
	}

	private function addUniqueJob(int $albumId, string $jobType, array $payload, int $priority): void
	{
		$dedupeString = $albumId . '|' . $jobType . '|' . json_encode($payload);
		$dedupeKey = md5($dedupeString);
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		$query = $this->db->getQuery(true)
			->insert($this->db->quoteName('#__wowgallery_sync_queue'))
			->columns([
				$this->db->quoteName('album_id'),
				$this->db->quoteName('job_type'),
				$this->db->quoteName('payload'),
				$this->db->quoteName('dedupe_key'),
				$this->db->quoteName('status'),
				$this->db->quoteName('priority'),
				$this->db->quoteName('created_at')
			])
			->values(implode(', ', [
				(int) $albumId,
				$this->db->quote($jobType),
				$this->db->quote(json_encode($payload)),
				$this->db->quote($dedupeKey),
				$this->db->quote('pending'),
				(int) $priority,
				$this->db->quote($now)
			]));

		try {
			$this->db->setQuery($query);
			$this->db->execute();
		} catch (\Exception $e) {
			if (strpos($e->getMessage(), 'Duplicate entry') === false) {
				throw $e;
			}
		}
	}

	public function getPendingJobs(int $limit = 50): array
	{
		$this->db->transactionStart();
		try {
			$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
			
			$query = $this->db->getQuery(true)
				->select('*')
				->from($this->db->quoteName('#__wowgallery_sync_queue'))
				->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < 3))')
				->order($this->db->quoteName('priority') . ' ASC, ' . $this->db->quoteName('created_at') . ' ASC')
				->setLimit($limit);

			$sql = (string) $query . ' FOR UPDATE SKIP LOCKED';
			
			$this->db->setQuery($sql);
			$jobs = $this->db->loadObjectList() ?: [];

			if (!empty($jobs)) {
				$claimedUntil = (new \DateTime('now', new \DateTimeZone('UTC')))->modify('+5 minutes')->format('Y-m-d H:i:s');
				$ids = array_map('intval', array_column($jobs, 'id'));
				
				$updateQuery = $this->db->getQuery(true)
					->update($this->db->quoteName('#__wowgallery_sync_queue'))
					->set($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
					->set($this->db->quoteName('claimed_at') . ' = ' . $this->db->quote($nowStr))
					->set($this->db->quoteName('claimed_until') . ' = ' . $this->db->quote($claimedUntil))
					->set($this->db->quoteName('started_at') . ' = ' . $this->db->quote($nowStr))
					->whereIn($this->db->quoteName('id'), $ids);
				
				$this->db->setQuery($updateQuery)->execute();
			}

			$this->db->transactionCommit();
			return $jobs;

		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			if (strpos($e->getMessage(), 'SKIP LOCKED') !== false || strpos($e->getMessage(), 'syntax') !== false) {
				return $this->getPendingJobsFallback($limit);
			}
			throw $e;
		}
	}

	private function getPendingJobsFallback(int $limit): array
	{
		$workerId = uniqid('worker_', true);
		$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		$claimedUntil = (new \DateTime('now', new \DateTimeZone('UTC')))->modify('+5 minutes')->format('Y-m-d H:i:s');

		$this->db->transactionStart();
		try {
			$updateQuery = $this->db->getQuery(true)
				->update($this->db->quoteName('#__wowgallery_sync_queue'))
				->set($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
				->set($this->db->quoteName('worker_id') . ' = ' . $this->db->quote($workerId))
				->set($this->db->quoteName('claimed_at') . ' = ' . $this->db->quote($nowStr))
				->set($this->db->quoteName('claimed_until') . ' = ' . $this->db->quote($claimedUntil))
				->set($this->db->quoteName('started_at') . ' = ' . $this->db->quote($nowStr))
				->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < 3))')
				->order($this->db->quoteName('priority') . ' ASC, ' . $this->db->quoteName('created_at') . ' ASC');
			
			$sql = (string) $updateQuery . ' LIMIT ' . $limit;
			$this->db->setQuery($sql)->execute();

			if ($this->db->getAffectedRows() > 0) {
				$selectQuery = $this->db->getQuery(true)
					->select('*')
					->from($this->db->quoteName('#__wowgallery_sync_queue'))
					->where($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
					->where($this->db->quoteName('worker_id') . ' = ' . $this->db->quote($workerId));

				$this->db->setQuery($selectQuery);
				$jobs = $this->db->loadObjectList() ?: [];

				if (!empty($jobs)) {
					$ids = array_map('intval', array_column($jobs, 'id'));
					$clearQuery = $this->db->getQuery(true)
						->update($this->db->quoteName('#__wowgallery_sync_queue'))
						->set($this->db->quoteName('worker_id') . ' = NULL')
						->whereIn($this->db->quoteName('id'), $ids);
					$this->db->setQuery($clearQuery)->execute();
				}
				
				$this->db->transactionCommit();
				return $jobs;
			}
			$this->db->transactionCommit();
			return [];
		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			throw $e;
		}
	}

	public function getPendingFilenamesByAlbum(int $albumId): array
	{
		$query = $this->db->getQuery(true)
			->select($this->db->quoteName('payload'))
			->from($this->db->quoteName('#__wowgallery_sync_queue'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('pending'));

		$this->db->setQuery($query);
		$payloads = $this->db->loadColumn() ?: [];
		
		$filenames = [];
		foreach ($payloads as $json) {
			$data = json_decode($json, true);
			if (isset($data['filename'])) {
				$filenames[] = $data['filename'];
			}
		}
		return $filenames;
	}

	public function addJobsBatch(int $albumId, array $filenames): void
	{
		$jobs = array_map(function($f) { return ['filename' => $f, 'type' => 'process_image']; }, $filenames);
		$this->addJobsBatchExtended($albumId, $jobs);
	}

	public function addJobsBatchExtended(int $albumId, array $jobs): void
	{
		if (empty($jobs)) {
			return;
		}

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		$sql = "INSERT IGNORE INTO " . $this->db->quoteName('#__wowgallery_sync_queue') . " (" . 
			$this->db->quoteName('album_id') . ", " .
			$this->db->quoteName('job_type') . ", " .
			$this->db->quoteName('payload') . ", " .
			$this->db->quoteName('dedupe_key') . ", " .
			$this->db->quoteName('status') . ", " .
			$this->db->quoteName('created_at') . ") VALUES ";

		$values = [];
		foreach ($jobs as $job) {
			$jobType = $job['type'] ?? 'process_image';
			$payload = json_encode(['filename' => $job['filename']]);
			$dedupeKey = md5($albumId . '|' . $jobType . '|' . $payload);

			$values[] = "(" . implode(', ', [
				(int) $albumId,
				$this->db->quote($jobType),
				$this->db->quote($payload),
				$this->db->quote($dedupeKey),
				$this->db->quote('pending'),
				$this->db->quote($now)
			]) . ")";
		}

		$sql .= implode(', ', $values);
		$this->db->setQuery($sql)->execute();
	}

	public function updateJobStatus(int $id, string $status, string $errorMessage = null, int $resultCode = null): void
	{
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_sync_queue'))
			->set($this->db->quoteName('status') . ' = ' . $this->db->quote($status))
			->where($this->db->quoteName('id') . ' = ' . (int) $id);

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		if ($status === 'completed' || $status === 'error') {
			$query->set($this->db->quoteName('finished_at') . ' = ' . $this->db->quote($now));
		}

		if ($status === 'error') {
			$query->set($this->db->quoteName('last_error_at') . ' = ' . $this->db->quote($now));
			$query->set($this->db->quoteName('attempt_count') . ' = ' . $this->db->quoteName('attempt_count') . ' + 1');
			// Set retry_after to now + attempt_count * 5 mins
			$query->set($this->db->quoteName('retry_after') . ' = DATE_ADD(' . $this->db->quote($now) . ', INTERVAL (' . $this->db->quoteName('attempt_count') . ' * 5) MINUTE)');
			
			// If attempt_count will be >= 3, clear dedupe_key so a fresh job can be triggered later
			$query->set($this->db->quoteName('dedupe_key') . ' = IF(' . $this->db->quoteName('attempt_count') . ' >= 3, NULL, ' . $this->db->quoteName('dedupe_key') . ')');
		}
		
		if ($status === 'completed') {
			// Clear dedupe_key so the exact same job can be triggered again in the future if needed
			$query->set($this->db->quoteName('dedupe_key') . ' = NULL');
		}

		if ($errorMessage !== null) {
			$query->set($this->db->quoteName('error_message') . ' = ' . $this->db->quote($errorMessage));
		}

		if ($resultCode !== null) {
			$query->set($this->db->quoteName('result_code') . ' = ' . (int)$resultCode);
		}

		$this->db->setQuery($query);
		$this->db->execute();
	}
	
	public function getPendingCountByAlbum(int $albumId): int
	{
		$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__wowgallery_sync_queue'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < 3))');

		$this->db->setQuery($query);
		return (int) $this->db->loadResult();
	}
}
}


=== END OF FILE ===



--- FILE: admin/src/Service/AlbumFilesystemScanner.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ScannedFileInfo;

class AlbumFilesystemScanner
{
	private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'mp4', 'webm'];

	/**
	 * @return ScannedFileInfo[]
	 */
	public function scan(string $absPath): array
	{
		$files = [];
		$iterator = new \DirectoryIterator($absPath);

		foreach ($iterator as $fileInfo) {
			if ($fileInfo->isDot() || !$fileInfo->isFile()) {
				continue;
			}

			$filename = $fileInfo->getFilename();

			if (str_starts_with($filename, '.')) {
				continue;
			}

			$ext = strtolower($fileInfo->getExtension());

			if (in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
				$files[] = new ScannedFileInfo(
					$filename,
					$ext,
					$fileInfo->getMTime(),
					$fileInfo->getSize()
				);
			}
		}

		usort($files, function(ScannedFileInfo $a, ScannedFileInfo $b) {
			return strnatcasecmp($a->filename, $b->filename);
		});

		return $files;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/AlbumPolicyService.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

class AlbumPolicyService
{
	/**
	 * Apply policies to album data before saving.
	 * 
	 * @param array $data The raw album data array.
	 * @param bool $isNew True if this is a new album, false if updating.
	 * @return array The processed album data array.
	 */
	public function applyPolicies(array $data, bool $isNew): array
	{
		// 1. Password Hashing
		if (!empty($data['password'])) {
			$info = password_get_info($data['password']);
			if ($info['algo'] === 0) { // 0 usually means password_hash was not used yet (e.g. UNKNOWN)
				$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
			}
		} elseif (!$isNew) {
			unset($data['password']); // Empty means "do not change" for existing albums
		}

		// 2. Smart Filter Validation
		if (!empty($data['smart_filter'])) {
			$filterDecoded = json_decode($data['smart_filter'], true);
			if (json_last_error() === JSON_ERROR_NONE && is_array($filterDecoded)) {
				$sanitizedFilter = [];
				$allowedFields = ['tags', 'date', 'title', 'filename', 'ordering'];
				$allowedOperators = ['=', '!=', 'LIKE', 'IN', '>', '<', '>=', '<='];
				
				foreach ($filterDecoded as $rule) {
					if (is_array($rule) && isset($rule['field'], $rule['operator'])) {
						if (in_array($rule['field'], $allowedFields, true) && in_array(strtoupper($rule['operator']), $allowedOperators, true)) {
							$sanitizedFilter[] = [
								'field' => $rule['field'],
								'operator' => strtoupper($rule['operator']),
								'value' => $rule['value'] ?? ''
							];
						}
					}
				}
				$data['smart_filter'] = empty($sanitizedFilter) ? null : json_encode($sanitizedFilter);
			} else {
				$data['smart_filter'] = null;
			}
		}

		return $data;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/AlbumReconciliationService.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ScannedFileInfo;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ReconciliationResult;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class AlbumReconciliationService
{
	/**
	 * Reconcile scanned files against database state.
	 *
	 * @param int $albumId
	 * @param string $absPath
	 * @param ScannedFileInfo[] $scannedFiles
	 * @param DatabaseInterface $db
	 * @param SyncQueueRepository $queueRepository
	 * @param bool $force
	 * @return ReconciliationResult
	 */
	public function reconcile(
		int $albumId,
		string $absPath,
		array $scannedFiles,
		DatabaseInterface $db,
		SyncQueueRepository $queueRepository,
		bool $force = false
	): ReconciliationResult {
		$result = new ReconciliationResult();

		// Load existing images from DB
		$existingImages = $this->loadExistingImages($albumId, $db);

		// Get pending jobs
		$pendingFilenames = $queueRepository->getPendingFilenamesByAlbum($albumId);
		$pendingMap = array_flip($pendingFilenames);

		$scannedMap = [];

		foreach ($scannedFiles as $fileInfo) {
			$lowerFilename = strtolower($fileInfo->filename);
			$scannedMap[$lowerFilename] = true;
			$fullPath = $absPath . '/' . $fileInfo->filename;

			if (!isset($existingImages[$lowerFilename])) {
				if (!isset($pendingMap[$fileInfo->filename])) {
					$result->addNewJob($fileInfo->filename);
				}
			} else {
				$imageRow = $existingImages[$lowerFilename];
				$currentHash = md5_file($fullPath) ?: null;

				$hashChanged = ($force || ($currentHash !== null && $imageRow->source_hash !== $currentHash));
				if ($hashChanged) {
					// Source hash has changed. We must invalidate old derivatives atomically.
					$db->transactionStart();
					try {
						$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
						
						// Update source_hash and modified date
						$updateImageQuery = $db->getQuery(true)
							->update($db->quoteName('#__wowgallery_images'))
							->set($db->quoteName('source_hash') . ' = ' . $db->quote($currentHash))
							->set($db->quoteName('modified') . ' = ' . $db->quote($now))
							->where($db->quoteName('id') . ' = ' . (int) $imageRow->id);
						$db->setQuery($updateImageQuery)->execute();

						// Mark all derivatives as stale
						$derivativeRepo = new \ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository($db);
						$derivativeRepo->markDerivativesStale((int) $imageRow->id);

						$db->transactionCommit();
					} catch (\Throwable $e) {
						$db->transactionRollback();
						throw $e;
					}

					// Immer queuen, auch wenn schon pending, weil Hash sich geändert hat
					$result->addUpdateJob($fileInfo->filename);
				}
			}
		}

		// Check for missing files
		foreach ($existingImages as $lowerFilename => $imageRow) {
			if (!isset($scannedMap[$lowerFilename]) && (int) $imageRow->published === 1) {
				$result->addRemovedImageId((int) $imageRow->id);
			}
		}

		return $result;
	}

	/**
	 * @return array<string, object>
	 */
	private function loadExistingImages(int $albumId, DatabaseInterface $db): array
	{
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = :albumId')
			->bind(':albumId', $albumId);

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		$map = [];
		foreach ($rows as $row) {
			$map[strtolower($row->filename)] = $row;
		}

		return $map;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/ExifService.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

/**
 * Service to read EXIF metadata from image files.
 *
 * Extracts DateTimeOriginal, camera Model, and Orientation from JPEG files
 * using PHP's exif_read_data(). Handles missing extension and errors gracefully.
 *
 * @since 1.0.0
 */
class ExifService
{
    /**
     * Read EXIF data from an image file.
     *
     * @param   string  $filePath  Absolute path to the image file.
     *
     * @return  array  Associative array with keys: date_taken, camera, orientation.
     *
     * @since   1.0.0
     */
    public static function read(string $filePath): array
    {
        $result = [
            'date_taken'  => null,
            'camera'      => null,
            'orientation' => null,
        ];

        // Check that the file exists
        if (!is_file($filePath) || !is_readable($filePath)) {
            return $result;
        }

        // EXIF data is only available for JPEG/TIFF files
        if (!self::isJpeg($filePath)) {
            return $result;
        }

        // Check that the exif extension is loaded
        if (!function_exists('exif_read_data')) {
            return $result;
        }

        try {
            $exif = @exif_read_data($filePath, 'ANY_TAG', true);

            if ($exif === false) {
                return $result;
            }

            // Extract DateTimeOriginal
            $result['date_taken'] = self::extractDateTaken($exif);

            // Extract camera model
            $result['camera'] = self::extractCamera($exif);

            // Extract orientation
            $result['orientation'] = self::extractOrientation($exif);
        } catch (\Throwable $e) {
            // Silently ignore any errors – return defaults
        }

        return $result;
    }

    /**
     * Check whether the given file is a JPEG image.
     *
     * @param   string  $filePath  Absolute path to the file.
     *
     * @return  bool
     *
     * @since   1.0.0
     */
    private static function isJpeg(string $filePath): bool
    {
        // Try finfo_file first
        if (function_exists('finfo_open')) {
            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = @finfo_file($finfo, $filePath);
                finfo_close($finfo);
                if ($mime !== false) {
                    return in_array($mime, ['image/jpeg', 'image/tiff'], true);
                }
            }
        }

        // Fallback: check file extension
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'tif', 'tiff'], true);
    }

    /**
     * Extract the date the photo was taken from EXIF sections.
     *
     * @param   array  $exif  Raw EXIF data array.
     *
     * @return  string|null  DateTime string (Y-m-d H:i:s) or null.
     *
     * @since   1.0.0
     */
    private static function extractDateTaken(array $exif): ?string
    {
        // Try multiple EXIF tags in order of preference
        $candidates = [
            ['EXIF', 'DateTimeOriginal'],
            ['EXIF', 'DateTimeDigitized'],
            ['IFD0', 'DateTime'],
        ];

        foreach ($candidates as [$section, $tag]) {
            if (!empty($exif[$section][$tag])) {
                $raw = trim($exif[$section][$tag]);

                // EXIF date format: "YYYY:MM:DD HH:MM:SS"
                $dt = \DateTime::createFromFormat('Y:m:d H:i:s', $raw);

                if ($dt !== false) {
                    return $dt->format('Y-m-d H:i:s');
                }
            }
        }

        return null;
    }

    /**
     * Extract the camera model from EXIF data.
     *
     * @param   array  $exif  Raw EXIF data array.
     *
     * @return  string|null  Camera model string or null.
     *
     * @since   1.0.0
     */
    private static function extractCamera(array $exif): ?string
    {
        // Try IFD0.Model first, then IFD0.Make as fallback
        $model = $exif['IFD0']['Model'] ?? $exif['IFD0']['Make'] ?? null;

        if ($model !== null) {
            $model = trim((string) $model);

            return $model !== '' ? $model : null;
        }

        return null;
    }

    /**
     * Extract the orientation tag from EXIF data.
     *
     * @param   array  $exif  Raw EXIF data array.
     *
     * @return  int|null  Orientation value (1–8) or null.
     *
     * @since   1.0.0
     */
    private static function extractOrientation(array $exif): ?int
    {
        $orientation = $exif['IFD0']['Orientation'] ?? $exif['EXIF']['Orientation'] ?? null;

        if ($orientation !== null) {
            $orientation = (int) $orientation;

            return ($orientation >= 1 && $orientation <= 8) ? $orientation : null;
        }

        return null;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/ExportService.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class ExportService
{
    private DatabaseInterface $db;

    public function __construct(DatabaseInterface $db)
    {
        $this->db = $db;
    }

    public function generateExport(): string
    {
        $data = [
            'meta' => [
                'version' => '1.0',
                'exported_at' => (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z'),
                'joomla_version' => (new \Joomla\CMS\Version)->getShortVersion()
            ],
            'albums' => $this->getAlbums(),
            'tags' => $this->getTags(),
            'images' => $this->getImages(),
            'image_tags' => $this->getImageTags(),
            // smart_album_images is intentionally omitted (B5-06)
        ];

        $data['meta']['total_albums'] = count($data['albums']);
        $data['meta']['total_images'] = count($data['images']);

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function getAlbums(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_albums'));
        $this->db->setQuery($query);
        $albums = $this->db->loadAssocList();

        // Mask passwords
        foreach ($albums as &$album) {
            if (!empty($album['password'])) {
                $album['password'] = '[PROTECTED]';
            }
        }

        return $albums;
    }

    private function getTags(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_tags'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }

    private function getImages(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_images'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }

    private function getImageTags(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_image_tags'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/ImageDeletionService.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\File;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository;

class ImageDeletionService
{
	private DatabaseInterface $db;
	private AlbumRepository $albumRepository;

	public function __construct(DatabaseInterface $db, AlbumRepository $albumRepository)
	{
		$this->db = $db;
		$this->albumRepository = $albumRepository;
	}

	/**
	 * Delete multiple images (from DB and filesystem)
	 *
	 * @param array $ids Array of image IDs
	 * @param int $albumId The album ID (for cache path)
	 * @return bool
	 */
	public function deleteImages(array $ids, int $albumId): bool
	{
		if (empty($ids) || $albumId <= 0) {
			return true;
		}

		$ids = array_map('intval', $ids);

		// Phase 1: Delete from wowgallery_derivatives first and get file paths
		$repo = new \ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository($this->db);
		$derivativesMap = $repo->getDerivativesForImages($ids);
		$derivativesPaths = [];
		foreach ($derivativesMap as $imgId => $derivs) {
			foreach ($derivs as $deriv) {
				$derivativesPaths[] = JPATH_ROOT . '/' . ltrim($deriv->file_path, '/');
			}
		}

		$this->db->transactionStart();
		try {
			// Delete from database
			$query = $this->db->getQuery(true)
				->delete($this->db->quoteName('#__wowgallery_images'))
				->whereIn($this->db->quoteName('id'), array_map('intval', $ids));

			$this->db->setQuery($query);
			$this->db->execute();

			$this->recalculateAlbumCount($albumId);
			$this->db->transactionCommit();
			
			// Delete physical derivative files after DB commit
			foreach ($derivativesPaths as $path) {
				if (is_file($path)) {
					File::delete($path);
				}
			}

			return true;
		} catch (\Exception $e) {
			$this->db->transactionRollback();
			\Joomla\CMS\Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}

	/**
	 * Recalculate the image_count for an album
	 */
	private function recalculateAlbumCount(int $albumId): void
	{
		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . $albumId)
			->where($this->db->quoteName('published') . ' = 1');
		
		$this->db->setQuery($query);
		$count = (int) $this->db->loadResult();

		$update = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_albums'))
			->set($this->db->quoteName('image_count') . ' = ' . $count)
			->where($this->db->quoteName('id') . ' = ' . $albumId);
		
		$this->db->setQuery($update)->execute();
	}

	/**
	 * Delete an album by ID and optionally clean up filesystem
	 *
	 * @param int $id
	 * @return bool
	 */
	public function deleteAlbum(int $id): bool
	{
		$images = $this->albumRepository->getImages($id);
		$imageIds = array_column($images, 'id');
		
		if (!empty($imageIds)) {
			$this->deleteImages($imageIds, $id);
		}

		try {
			$query = $this->db->getQuery(true)
				->delete($this->db->quoteName('#__wowgallery_albums'))
				->where($this->db->quoteName('id') . ' = ' . (int) $id);

			$this->db->setQuery($query);
			$this->db->execute();

			// Clear cache dir
			$cacheDir = JPATH_ROOT . '/media/com_wowgallery/cache/' . $id;
			if (is_dir($cacheDir)) {
				\Joomla\CMS\Filesystem\Folder::delete($cacheDir);
			}

			return true;
		} catch (\Exception $e) {
			\Joomla\CMS\Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/ImportService.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ImportService
{
    private const ALLOWED_ALBUM_COLUMNS = ['title', 'alias', 'description', 'folder_path', 'password', 'smart_filter', 'param_columns_tablet', 'param_columns_mobile', 'param_quality_avif', 'published', 'ordering', 'created', 'created_by', 'modified', 'modified_by'];
    private const ALLOWED_TAG_COLUMNS = ['title', 'alias', 'published'];
    private const ALLOWED_IMAGE_COLUMNS = ['album_id', 'filename', 'title', 'description', 'width', 'height', 'filesize', 'mimetype', 'exifdatetaken', 'exifcamera', 'exiforientation', 'published', 'ordering', 'sourcehash', 'syncstatus', 'created', 'created_by', 'modified', 'modified_by'];

    private DatabaseInterface $db;
    private SyncQueueRepository $queueRepo;
    private AlbumPolicyService $policyService;

    public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepo, AlbumPolicyService $policyService)
    {
        $this->db = $db;
        $this->queueRepo = $queueRepo;
        $this->policyService = $policyService;
    }

    public function execute(array $data): array
    {
        $this->db->transactionStart();

        try {
            $albumMap = $this->importAlbums($data['albums'] ?? []);
            $tagMap   = $this->importTags($data['tags'] ?? []);
            $imageMap = $this->importImages($data['images'] ?? [], $albumMap);
            
            $this->importImageTags($data['image_tags'] ?? [], $imageMap, $tagMap);
            
            $this->db->transactionCommit();
            
            return [
                'success' => true,
                'albums_imported' => count($albumMap),
                'images_imported' => count($imageMap),
                'tags_imported'   => count($tagMap)
            ];
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }

    private function importAlbums(array $albums): array
    {
        $map = []; // old_id => new_id
        
        foreach ($albums as $albumData) {
            $oldId = $albumData['id'];
            unset($albumData['id']); // We don't insert old ID
            
            // Do not override password if it is masked or empty
            if (isset($albumData['password']) && $albumData['password'] === '[PROTECTED]') {
                unset($albumData['password']);
            }
            
            $isSmart = empty($albumData['folder_path']) && !empty($albumData['smart_filter']);
            
            // Match
            $query = $this->db->getQuery(true)->select('id')->from($this->db->quoteName('#__wowgallery_albums'));
            
            if ($isSmart) {
                $query->where($this->db->quoteName('title') . ' = ' . $this->db->quote($albumData['title']))
                      ->where($this->db->quoteName('smart_filter') . ' IS NOT NULL')
                      ->where('(' . $this->db->quoteName('folder_path') . ' IS NULL OR ' . $this->db->quoteName('folder_path') . ' = "")');
            } else {
                $query->where($this->db->quoteName('folder_path') . ' = ' . $this->db->quote($albumData['folder_path']));
            }
            
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                // Update
                $albumData = $this->policyService->applyPolicies($albumData, false);
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_albums'));
                foreach ($albumData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_ALBUM_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                // Insert
                $albumData = $this->policyService->applyPolicies($albumData, true);
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_albums'));
                $columns = [];
                $values = [];
                foreach ($albumData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_ALBUM_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
            
            // If smart album, queue a sync job to recalculate smart_album_images
            if ($isSmart) {
                $this->queueRepo->addSmartAlbumJob($map[$oldId]);
            }
        }
        
        return $map;
    }

    private function importTags(array $tags): array
    {
        $map = [];
        
        foreach ($tags as $tagData) {
            $oldId = $tagData['id'];
            unset($tagData['id']);
            
            $query = $this->db->getQuery(true)
                ->select('id')
                ->from($this->db->quoteName('#__wowgallery_tags'))
                ->where($this->db->quoteName('alias') . ' = ' . $this->db->quote($tagData['alias']));
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_tags'));
                foreach ($tagData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_TAG_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_tags'));
                $columns = [];
                $values = [];
                foreach ($tagData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_TAG_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
        }
        
        return $map;
    }

    private function importImages(array $images, array $albumMap): array
    {
        $map = [];
        
        foreach ($images as $imageData) {
            $oldId = $imageData['id'];
            $oldAlbumId = $imageData['album_id'];
            
            if (!isset($albumMap[$oldAlbumId])) {
                continue; // Album not imported
            }
            
            $newAlbumId = $albumMap[$oldAlbumId];
            unset($imageData['id']);
            $imageData['album_id'] = $newAlbumId;
            
            $query = $this->db->getQuery(true)
                ->select('id')
                ->from($this->db->quoteName('#__wowgallery_images'))
                ->where($this->db->quoteName('album_id') . ' = ' . (int) $newAlbumId)
                ->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($imageData['filename']));
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_images'));
                foreach ($imageData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_IMAGE_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_images'));
                $columns = [];
                $values = [];
                foreach ($imageData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_IMAGE_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
        }
        
        return $map;
    }

    private function importImageTags(array $imageTags, array $imageMap, array $tagMap): void
    {
        foreach ($imageTags as $pivot) {
            $oldImageId = $pivot['image_id'];
            $oldTagId = $pivot['tag_id'];
            
            if (!isset($imageMap[$oldImageId]) || !isset($tagMap[$oldTagId])) {
                continue;
            }
            
            $newImageId = $imageMap[$oldImageId];
            $newTagId = $tagMap[$oldTagId];
            
            $query = $this->db->getQuery(true)
                ->select('COUNT(*)')
                ->from($this->db->quoteName('#__wowgallery_image_tags'))
                ->where($this->db->quoteName('image_id') . ' = ' . (int) $newImageId)
                ->where($this->db->quoteName('tag_id') . ' = ' . (int) $newTagId);
            $this->db->setQuery($query);
            
            if ((int) $this->db->loadResult() === 0) {
                $insertQuery = $this->db->getQuery(true)
                    ->insert($this->db->quoteName('#__wowgallery_image_tags'))
                    ->columns([$this->db->quoteName('image_id'), $this->db->quoteName('tag_id')])
                    ->values((int) $newImageId . ', ' . (int) $newTagId);
                $this->db->setQuery($insertQuery)->execute();
            }
        }
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/JobHandler/ForceRebuildJobHandler.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ForceRebuildJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private SyncQueueRepository $queueRepo;

	public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepo)
	{
		$this->db = $db;
		$this->queueRepo = $queueRepo;
	}

	public function canHandle(string $jobType): bool
	{
		return $jobType === 'force_rebuild';
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$albumId = (int) $job->album_id;

		// Phase 3: Instead of physical delete, mark derivatives as stale
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_derivatives') . ' AS d')
			->innerJoin($this->db->quoteName('#__wowgallery_images') . ' AS i ON d.image_id = i.id')
			->set($this->db->quoteName('d.status') . ' = ' . $this->db->quote('stale'))
			->where($this->db->quoteName('i.album_id') . ' = ' . $albumId);
		
		$this->db->setQuery($query)->execute();

		// Queue update jobs for all images
		$query = $this->db->getQuery(true)
			->select('filename')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . $albumId);
		
		$this->db->setQuery($query);
		$images = $this->db->loadObjectList();

		if (!empty($images)) {
			$jobs = array_map(function($img) {
				return ['filename' => $img->filename, 'type' => 'update'];
			}, $images);
			$this->queueRepo->addJobsBatchExtended($albumId, $jobs);
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/JobHandler/JobHandlerInterface.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

interface JobHandlerInterface
{
	public function canHandle(string $jobType): bool;
	
	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void;
}


=== END OF FILE ===



--- FILE: admin/src/Service/JobHandler/ProcessImageJobHandler.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExifService;

class ProcessImageJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private ThumbnailService $thumbService;

	public function __construct(DatabaseInterface $db, ThumbnailService $thumbService)
	{
		$this->db = $db;
		$this->thumbService = $thumbService;
	}

	public function canHandle(string $jobType): bool
	{
		return in_array($jobType, ['insert', 'update', 'process_image'], true);
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$albumId = (int) $job->album_id;
		$filename = $job->filename;

		$folderPath = rtrim($album->folder_path, '/\\');
		$absPath = JPATH_ROOT . '/' . ltrim($folderPath, '/');
		$fullPath = $absPath . '/' . $filename;

		if (!is_file($fullPath)) {
			throw new \Exception('File not found on disk: ' . $fullPath);
		}

		// Read Image Info
		$width = 0;
		$height = 0;
		$filesize = @filesize($fullPath) ?: 0;
		$sourceHash = md5_file($fullPath) ?: null;

		$mime_type = null;
		$isVideo = false;
		$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

		if (in_array($ext, ['mp4', 'webm'], true)) {
			$isVideo = true;
			$mime_type = 'video/' . $ext;
		} else {
			$info = @getimagesize($fullPath);
			if ($info !== false) {
				$width = (int) $info[0];
				$height = (int) $info[1];
				$mime_type = $info['mime'] ?? null;
			}
		}

		$exif = ExifService::read($fullPath);
		$baseName = pathinfo($filename, PATHINFO_FILENAME);
		$title = ucfirst(trim(str_replace(['_', '-'], ' ', $baseName)));
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		$jobType = $job->job_type ?? 'insert';
		$newId = 0;

		if ($jobType === 'insert' || $jobType === 'process_image') {
			// Actually check if it exists first, just to be completely safe against race conditions
			$query = $this->db->getQuery(true)
				->select('id')
				->from($this->db->quoteName('#__wowgallery_images'))
				->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
				->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($filename));
			
			$this->db->setQuery($query);
			$existingId = (int) $this->db->loadResult();

			if ($existingId > 0) {
				$jobType = 'update';
			}
		}

		if ($jobType === 'insert' || $jobType === 'process_image') {
			$record = (object) [
				'album_id'         => $albumId,
				'filename'         => $filename,
				'title'            => $title,
				'description'      => '',
				'width'            => $width,
				'height'           => $height,
				'filesize'         => $filesize,
				'source_hash'      => $sourceHash,
				'sync_status'      => 'ok',
				'mime_type'        => $mime_type,
				'exif_date_taken'  => $exif['date_taken'],
				'exif_camera'      => $exif['camera'],
				'exif_orientation' => $exif['orientation'],
				'ordering'         => $ordering,
				'published'        => 1,
				'created'          => $now,
				'modified'         => $now,
			];

			$this->db->insertObject('#__wowgallery_images', $record, 'id');
			$newId = $this->db->insertid();
		} elseif ($jobType === 'update') {
			$query = $this->db->getQuery(true)
				->select('id')
				->from($this->db->quoteName('#__wowgallery_images'))
				->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
				->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($filename));
			
			$this->db->setQuery($query);
			$existingId = (int) $this->db->loadResult();
			
			if ($existingId > 0) {
				$record = (object) [
					'id'               => $existingId,
					'width'            => $width,
					'height'           => $height,
					'filesize'         => $filesize,
					'source_hash'      => $sourceHash,
					'sync_status'      => 'ok',
					'mime_type'        => $mime_type,
					'exif_date_taken'  => $exif['date_taken'],
					'exif_camera'      => $exif['camera'],
					'exif_orientation' => $exif['orientation'],
					'modified'         => $now,
				];
				$this->db->updateObject('#__wowgallery_images', $record, 'id');
				$newId = $existingId;
			}
		}

		if ($newId > 0 && !$isVideo) {
			// Generate Thumbnails
			$this->thumbService->generate($fullPath, $albumId, $filename, $exif['orientation'], $format, $settings);
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/JobHandler/SmartAlbumJobHandler.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

\defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SmartAlbumSyncService;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class SmartAlbumJobHandler implements JobHandlerInterface
{
    private DatabaseInterface $db;
    private SyncQueueRepository $queueRepository;
    private SmartAlbumSyncService $smartAlbumSyncService;

    public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepository, SmartAlbumSyncService $smartAlbumSyncService)
    {
        $this->db = $db;
        $this->queueRepository = $queueRepository;
        $this->smartAlbumSyncService = $smartAlbumSyncService;
    }

    public function canHandle(string $jobType): bool
    {
        return $jobType === 'smart_album';
    }

    public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
    {
        if (!empty($album->folder_path) || empty($album->smart_filter)) {
            // Not a smart album
            return;
        }

        try {
            $count = $this->smartAlbumSyncService->sync($album);
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/JobHandler/SyncAlbumJobHandler.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService;

class SyncAlbumJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private SyncService $syncService;

	public function __construct(DatabaseInterface $db, SyncService $syncService)
	{
		$this->db = $db;
		$this->syncService = $syncService;
	}

	public function canHandle(string $jobType): bool
	{
		return $jobType === 'sync_album';
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$this->syncService->sync($album, $this->db);
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/LegacyThumbnailCleanupService.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Filesystem\File;
use Joomla\Database\DatabaseInterface;

/**
 * @deprecated since 1.1.0
 */
class LegacyThumbnailCleanupService
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db)
	{
		$this->db = $db;
	}

	/**
	 * Scans the cache directory and deletes any files that are not registered
	 * in the wowgallery_derivatives table.
	 *
	 * @return int Number of deleted orphaned files.
	 */
	public function cleanupOrphans(): int
	{
		$cacheDir = JPATH_SITE . '/media/com_wowgallery/cache';
		
		if (!Folder::exists($cacheDir)) {
			return 0;
		}

		// 1. Load all registered file paths from the database into a Set (Hash Map)
		$query = $this->db->getQuery(true)
			->select($this->db->quoteName('file_path'))
			->from($this->db->quoteName('#__wowgallery_derivatives'));
			
		$this->db->setQuery($query);
		$registeredPaths = $this->db->loadColumn() ?: [];
		
		// Create a lookup table (set) for O(1) checks. Convert DB paths to absolute paths for comparison.
		$validFilesSet = [];
		foreach ($registeredPaths as $relPath) {
			$absPath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/' . ltrim($relPath, '/'));
			$validFilesSet[$absPath] = true;
		}

		// 2. Iterate through the filesystem and check against the Set
		$deletedCount = 0;
		$files = Folder::files($cacheDir, '.', true, true);
		
		foreach ($files as $file) {
			// Skip index.html files used to prevent directory listing
			if (basename($file) === 'index.html') {
				continue;
			}
			
			$cleanFile = \Joomla\CMS\Filesystem\Path::clean($file);
			if (!isset($validFilesSet[$cleanFile])) {
				if (File::delete($cleanFile)) {
					$deletedCount++;
				}
			}
		}

		return $deletedCount;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/SmartAlbumSyncService.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class SmartAlbumSyncService
{
    private DatabaseInterface $db;

    public function __construct(DatabaseInterface $db = null)
    {
        $this->db = $db ?: Factory::getApplication()->getContainer()->get(DatabaseInterface::class);
    }

    /**
     * Executes the smart filter logic and updates #__wowgallery_smart_album_images
     *
     * @param object $album The smart album object
     * @return int Number of images matched
     */
    public function sync(object $album): int
    {
        if (!empty($album->folder_path) || empty($album->smart_filter)) {
            return 0; // Not a smart album
        }

        $filter = json_decode($album->smart_filter, true);
        if (!$filter) {
            return 0;
        }

        // Start transaction
        $this->db->transactionStart();
        try {
            // Delete old pivot entries for this album
            $query = $this->db->getQuery(true)
                ->delete($this->db->quoteName('#__wowgallery_smart_album_images'))
                ->where($this->db->quoteName('album_id') . ' = ' . (int) $album->id);
            $this->db->setQuery($query)->execute();

            // Build dynamic query based on filter
            $selectQuery = $this->db->getQuery(true)
                ->select($this->db->quoteName('id'))
                ->from($this->db->quoteName('#__wowgallery_images'))
                ->where($this->db->quoteName('album_id') . ' != ' . (int) $album->id);

            // Apply filters
            if (!empty($filter['tags'])) {
                // To filter by tags, we join the image_tags table
                $selectQuery->join('INNER', $this->db->quoteName('#__wowgallery_image_tags', 'it') . ' ON it.image_id = id')
                    ->where('it.tag_id IN (' . implode(',', array_map('intval', $filter['tags'])) . ')');
            }

            if (!empty($filter['min_size'])) {
                $selectQuery->where($this->db->quoteName('file_size') . ' >= ' . (int) $filter['min_size']);
            }

            if (!empty($filter['orientation'])) {
                // basic aspect ratio check
                if ($filter['orientation'] === 'landscape') {
                    $selectQuery->where($this->db->quoteName('width') . ' > ' . $this->db->quoteName('height'));
                } elseif ($filter['orientation'] === 'portrait') {
                    $selectQuery->where($this->db->quoteName('height') . ' > ' . $this->db->quoteName('width'));
                }
            }

            // Exclude smart albums from the search pool (prevent recursion)
            $selectQuery->where($this->db->quoteName('album_id') . ' IN (SELECT id FROM ' . $this->db->quoteName('#__wowgallery_albums') . ' WHERE folder_path IS NOT NULL AND folder_path != "")');

            // Insert into pivot
            $insertQuery = $this->db->getQuery(true)
                ->insert($this->db->quoteName('#__wowgallery_smart_album_images'))
                ->columns([$this->db->quoteName('album_id'), $this->db->quoteName('image_id')]);
            
            $this->db->setQuery($selectQuery);
            $imageIds = $this->db->loadColumn() ?: [];
            
            $count = 0;
            if (!empty($imageIds)) {
                $values = [];
                foreach ($imageIds as $imgId) {
                    $values[] = (int) $album->id . ', ' . (int) $imgId;
                    $count++;
                }
                
                // Batch insert
                $chunks = array_chunk($values, 100);
                foreach ($chunks as $chunk) {
                    $iq = clone $insertQuery;
                    $iq->values($chunk);
                    $this->db->setQuery($iq)->execute();
                }
            }

            $this->db->transactionCommit();
            return $count;
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/StoragePathResolver.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Exception\InvalidPathException;

class StoragePathResolver
{
	/**
	 * Resolves and validates an album folder path.
	 * 
	 * @param string $folderPath Relative path from Joomla Root
	 * @throws InvalidPathException
	 * @return string Absolute verified path
	 */
	public function resolve(string $folderPath): string
	{
		$folderPath = ltrim(trim($folderPath), '/\\');
		$targetPath = JPATH_ROOT . '/' . $folderPath;
		
		$realPath = realpath($targetPath);
		
		if ($realPath === false) {
			throw new InvalidPathException('Path does not exist: ' . $folderPath);
		}

		// Ensure it is still within the site root to prevent directory traversal
		$basePath = realpath(JPATH_ROOT);
		
		if (!str_starts_with($realPath, $basePath)) {
			throw new InvalidPathException('Path is outside allowed bounds: ' . $folderPath);
		}

		if (!is_dir($realPath)) {
			throw new InvalidPathException('Path is not a directory: ' . $folderPath);
		}

		return $realPath;
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/SyncService.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

/**
 * Service to synchronise an album's image folder with the database.
 *
 * Scans the album's folder_path for image files and reconciles the file system
 * state with the `#__wowgallery_images` table. New files are inserted, deleted
 * files are marked as unpublished, and existing records are left untouched
 * (titles, descriptions, and ordering are preserved).
 *
 * @since 1.0.0
 */
class SyncService
{
	private SyncQueueRepository $queueRepository;
	private StoragePathResolver $pathResolver;
	private AlbumFilesystemScanner $scanner;
	private AlbumReconciliationService $reconciler;

	public function __construct(
		SyncQueueRepository $queueRepository = null,
		StoragePathResolver $pathResolver = null,
		AlbumFilesystemScanner $scanner = null,
		AlbumReconciliationService $reconciler = null
	) {
		$this->queueRepository = $queueRepository ?: new SyncQueueRepository();
		$this->pathResolver = $pathResolver ?: new StoragePathResolver();
		$this->scanner = $scanner ?: new AlbumFilesystemScanner();
		$this->reconciler = $reconciler ?: new AlbumReconciliationService();
	}

	public function sync(object $album, DatabaseInterface $db, bool $force = false): int
	{
		$albumId = (int) $album->id;
		
		// 1. Resolve path safely
		try {
			$absPath = $this->pathResolver->resolve($album->folder_path);
		} catch (\ITServiceHarpstedt\Component\WowGallery\Administrator\Exception\InvalidPathException $e) {
			$msg = \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_INVALID_ALBUM_PATH') . ': ' . $e->getMessage();
			\Joomla\CMS\Log\Log::add('WowGallery SyncService: ' . $msg, \Joomla\CMS\Log\Log::WARNING, 'com_wowgallery');
			$app = \Joomla\CMS\Factory::getApplication();
			if ($app instanceof \Joomla\CMS\Application\CMSWebApplicationInterface) {
				$app->enqueueMessage($msg, 'warning');
			}
			return 0;
		}

		// 2. Scan files on disk
		$scannedFiles = $this->scanner->scan($absPath);

		// 3. Reconcile DB state and get result
		$result = $this->reconciler->reconcile($albumId, $absPath, $scannedFiles, $db, $this->queueRepository, $force);

		// 4. Enqueue jobs (new and updates)
		$newJobs = $result->getNewJobs();
		if (!empty($newJobs)) {
			$this->queueRepository->addJobsBatchExtended($albumId, $newJobs);
		}

		$updateJobs = $result->getUpdateJobs();
		if (!empty($updateJobs)) {
			$this->queueRepository->addJobsBatchExtended($albumId, $updateJobs);
		}

		// 5. Unpublish missing files
		$removedImageIds = $result->getRemovedImageIds();
		if (!empty($removedImageIds)) {
			$this->unpublishImages($removedImageIds, $db);
		}

		// 6. Update Album Metadata
		if (!empty($album->cover_auto) && (int) $album->cover_auto === 1) {
			$this->autoSelectCover($albumId, $db);
		}

		$this->updateAlbumMeta($albumId, $db);

		// 6. Return total jobs queued
		return count($newJobs) + count($updateJobs);
	}

	private function unpublishImages(array $imageIds, DatabaseInterface $db): void
	{
		if (empty($imageIds)) {
			return;
		}

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		// Unpublish in chunks or all at once since it's an array
		$ids = array_map('intval', $imageIds);
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__wowgallery_images'))
			->set($db->quoteName('published') . ' = 0')
			->set($db->quoteName('modified') . ' = :modified')
			->whereIn($db->quoteName('id'), $ids)
			->bind(':modified', $now);

		$db->setQuery($query)->execute();
	}

	private function autoSelectCover(int $albumId, DatabaseInterface $db): void
	{
		// Try landscape first (width > height)
		$query = $db->getQuery(true)
			->select($db->quoteName('filename'))
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = :albumId')
			->where($db->quoteName('published') . ' = 1')
			->where($db->quoteName('width') . ' > ' . $db->quoteName('height'))
			->order($db->quoteName('ordering') . ' ASC')
			->bind(':albumId', $albumId);

		$db->setQuery($query, 0, 1);
		$coverFilename = $db->loadResult();

		// Fallback: first published image regardless of orientation
		if ($coverFilename === null) {
			$query = $db->getQuery(true)
				->select($db->quoteName('filename'))
				->from($db->quoteName('#__wowgallery_images'))
				->where($db->quoteName('album_id') . ' = :albumId')
				->where($db->quoteName('published') . ' = 1')
				->order($db->quoteName('ordering') . ' ASC')
				->bind(':albumId', $albumId);

			$db->setQuery($query, 0, 1);
			$coverFilename = $db->loadResult();
		}

		if ($coverFilename !== null) {
			$query = $db->getQuery(true)
				->update($db->quoteName('#__wowgallery_albums'))
				->set($db->quoteName('cover_image') . ' = :cover')
				->where($db->quoteName('id') . ' = :albumId')
				->bind(':cover', $coverFilename)
				->bind(':albumId', $albumId);

			$db->setQuery($query)->execute();
		}
	}

	private function updateAlbumMeta(int $albumId, DatabaseInterface $db): void
	{
		// Count published images
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = :albumId')
			->where($db->quoteName('published') . ' = 1')
			->bind(':albumId', $albumId);

		$db->setQuery($query);
		$imageCount = (int) $db->loadResult();

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		$query = $db->getQuery(true)
			->update($db->quoteName('#__wowgallery_albums'))
			->set($db->quoteName('image_count') . ' = :count')
			->set($db->quoteName('last_sync') . ' = :lastSync')
			->where($db->quoteName('id') . ' = :albumId')
			->bind(':count', $imageCount)
			->bind(':lastSync', $now)
			->bind(':albumId', $albumId);

		$db->setQuery($query)->execute();
	}
}


=== END OF FILE ===



--- FILE: admin/src/Service/ThumbnailService.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

/**
 * Service to generate WebP thumbnails in multiple sizes.
 *
 * Creates small (200px), medium (400px), and large (800px) width thumbnails
 * using the GD library. Handles auto-rotation based on EXIF orientation and
 * caches results in media/com_wowgallery/cache/{album_id}/.
 *
 * @since 1.0.0
 */
class ThumbnailService
{
    private ?\Joomla\Database\DatabaseInterface $db;
    private WatermarkService $watermarkService;

    public function __construct(?\Joomla\Database\DatabaseInterface $db = null, ?WatermarkService $watermarkService = null)
    {
        $this->db = $db;
        $this->watermarkService = $watermarkService ?: new WatermarkService();
    }
    /**
     * Thumbnail size definitions: prefix => max width in pixels.
     *
     * @var array<string, int>
     * @since 1.0.0
     */
    private const SIZES = [
        's' => 200,
        'm' => 400,
        'l' => 800,
        'xl' => 1280,
    ];

    /**
     * Generate thumbnails for a source image in all three sizes.
     *
     * @param   string    $sourcePath   Absolute path to the source image.
     * @param   int       $albumId      Album ID (used for cache directory).
     * @param   string    $filename     Base filename (without path).
     * @param   int|null  $orientation  EXIF orientation value (1–8) or null.
     * @param   string    $format       Format: 'jpg' or 'webp'.
     *
     * @return  bool  True if all thumbnails were generated successfully.
     *
     * @since   1.0.0
     */
    public function generate(string $sourcePath, int $albumId, string $filename, ?int $orientation = null, string $format = 'jpg', ?object $settings = null): bool
    {
        // F-031: Safely increase memory limit for large images
        @ini_set('memory_limit', '512M');
        
        try {
            if (!is_file($sourcePath) || !is_readable($sourcePath)) {
                return false;
            }

            if (!extension_loaded('gd') && !extension_loaded('imagick')) {
                return false;
            }

            if ($orientation === null && function_exists('exif_read_data')) {
                $exif = @exif_read_data($sourcePath);
                if (isset($exif['Orientation'])) {
                    $orientation = (int) $exif['Orientation'];
                }
            }

            $hash = md5($filename);
            $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);
            
            $cacheDir = JPATH_ROOT . '/media/com_wowgallery/cache/' . $albumId . '/' . $shard;
            if (!is_dir($cacheDir)) {
                \Joomla\CMS\Filesystem\Folder::create($cacheDir);
            }
            $sourceMtime = filemtime($sourcePath);
            $allSuccess = true;

            $baseName = pathinfo($filename, PATHINFO_FILENAME);
            $cacheBaseName = $baseName;

            if ($settings === null) {
                $db = $this->db ?? \Joomla\CMS\Factory::getApplication()->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
                $query = $db->getQuery(true)
                    ->select('*')
                    ->from($db->quoteName('#__wowgallery_albums'))
                    ->where($db->quoteName('id') . ' = :id')
                    ->bind(':id', $albumId);
                $db->setQuery($query);
                $album = $db->loadObject();
                $settings = \ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver::resolve($album);
            }
            
            $watermarkConfig = null;
            if (!empty($settings->watermark)) {
                $watermarkConfig = [
                    'watermark_image'   => $settings->watermark_image ?? null,
                    'watermark_text'    => $settings->watermark_text ?? null,
                    'watermark_opacity' => $settings->watermark_opacity ?? null,
                ];
            }

            $jpgQuality = (int) ($settings->quality_jpg ?? 82);
            $webpQuality = (int) ($settings->quality_webp ?? 82);
            $avifQuality = (int) ($settings->quality_avif ?? 50);

            foreach (self::SIZES as $prefix => $maxWidth) {
                $outputPath = $cacheDir . '/' . $prefix . '_' . $cacheBaseName . '.' . $format;

                if (is_file($outputPath) && filemtime($outputPath) >= $sourceMtime) {
                    continue;
                }

                $wmCfg = null;
                if ($watermarkConfig !== null && in_array($prefix, ['l', 'xl'])) {
                    $wmCfg = $watermarkConfig;
                }

                if (!$this->generateSingle($sourcePath, $outputPath, $maxWidth, $orientation, $format, $wmCfg, $jpgQuality, $webpQuality, $avifQuality)) {
                    $allSuccess = false;
                }
            }

            return $allSuccess;
        } finally {
            // Restore original memory limit
            @ini_restore('memory_limit');
        }
    }

    /**
     * Generate a single thumbnail at the given maximum width.
     *
     * @param   string    $sourcePath   Absolute path to the source image.
     * @param   string    $outputPath   Absolute path for the output file.
     * @param   int       $maxWidth     Maximum width in pixels.
     * @param   int|null  $orientation  EXIF orientation value (1–8) or null.
     * @param   string    $format       Format: 'jpg' or 'webp'.
     * @param   array|null $watermarkConfig Configuration array for watermark, or null.
     * @param   int       $jpgQuality   JPEG Quality 10-100.
     * @param   int       $webpQuality  WebP Quality 10-100.
     *
     * @param   int       $avifQuality  AVIF Quality 10-100.
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function generateSingle(string $sourcePath, string $outputPath, int $maxWidth, ?int $orientation = null, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        if (extension_loaded('imagick')) {
            $success = $this->generateSingleImagick($sourcePath, $outputPath, $maxWidth, $format, $watermarkConfig, $jpgQuality, $webpQuality, $avifQuality);
            if ($success) {
                return true;
            }
            // If Imagick fails for any reason, fallback to GD
        }

        return $this->generateSingleGD($sourcePath, $outputPath, $maxWidth, $orientation, $format, $watermarkConfig, $jpgQuality, $webpQuality, $avifQuality);
    }

    /**
     * Generate a single thumbnail using Imagick.
     */
    private function generateSingleImagick(string $sourcePath, string $outputPath, int $maxWidth, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        try {
            $imagick = new \Imagick($sourcePath);

            // Auto-orient based on EXIF
            if (method_exists($imagick, 'autoOrient')) {
                $imagick->autoOrient();
            }

            // Strip profiles and comments to reduce file size (except color profiles if needed, but for thumbnails stripping is best)
            $imagick->stripImage();

            $srcWidth = $imagick->getImageWidth();
            $srcHeight = $imagick->getImageHeight();

            // Only downscale
            if (max($srcWidth, $srcHeight) > $maxWidth) {
                // width, height, bestfit, fill
                $imagick->thumbnailImage($maxWidth, $maxWidth, true);
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    $imagick->clear();
                    $imagick->destroy();
                    return false;
                }
            }

            if ($watermarkConfig !== null) {
                $opacity = max(10, min(100, (int) ($watermarkConfig['watermark_opacity'] ?? 50)));
                $watermarkImage = $watermarkConfig['watermark_image'] ?? null;
                $watermarkText  = $watermarkConfig['watermark_text'] ?? '';
                
                $applied = false;
                
                if ($watermarkImage !== null && $watermarkImage !== '') {
                    $fullPath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/' . ltrim($watermarkImage, '/'));
                    $realPath = realpath($fullPath);
                    $basePath = realpath(JPATH_ROOT);
                    
                    if ($realPath && str_starts_with($realPath, $basePath) && is_file($realPath)) {
                        $wm = new \Imagick($realPath);
                        $wmWidth = $wm->getImageWidth();
                        $wmHeight = $wm->getImageHeight();
                        
                        $srcWidth = $imagick->getImageWidth();
                        $srcHeight = $imagick->getImageHeight();
                        
                        $maxWmWidth = (int) ($srcWidth * 0.25);
                        if ($wmWidth > $maxWmWidth) {
                            $scale = $maxWmWidth / $wmWidth;
                            $wm->thumbnailImage($maxWmWidth, (int)($wmHeight * $scale), true);
                            $wmWidth = $wm->getImageWidth();
                            $wmHeight = $wm->getImageHeight();
                        }
                        
                        if ($opacity < 100) {
                            if (method_exists($wm, 'setImageOpacity')) {
                                $wm->setImageOpacity($opacity / 100);
                            } else {
                                $wm->evaluateImage(\Imagick::EVALUATE_MULTIPLY, $opacity / 100, \Imagick::CHANNEL_ALPHA);
                            }
                        }
                        
                        $destX = $srcWidth - $wmWidth - 20; // 20 is the MARGIN
                        $destY = $srcHeight - $wmHeight - 20;
                        
                        $imagick->compositeImage($wm, \Imagick::COMPOSITE_OVER, $destX, $destY);
                        $wm->clear();
                        $wm->destroy();
                        $applied = true;
                    }
                }
                
                // If there's only a text watermark, fallback to GD to reuse font rendering logic
                if (!$applied && $watermarkText !== '') {
                    $imagick->clear();
                    $imagick->destroy();
                    return false; // Force fallback to GD
                }
            }

            $imagick->setImageFormat($format);
            if ($format === 'webp') {
                $imagick->setImageCompressionQuality($webpQuality);
                $imagick->setOption('webp:lossless', 'false');
                $imagick->setOption('webp:method', '6'); // Max compression effort
            } elseif ($format === 'avif') {
                $imagick->setImageCompressionQuality($avifQuality);
            } else {
                $imagick->setImageCompressionQuality($jpgQuality);
                $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
            }

            $result = $imagick->writeImage($outputPath);
            
            $imagick->clear();
            $imagick->destroy();
            
            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Generate a single thumbnail using GD (Fallback).
     */
    private function generateSingleGD(string $sourcePath, string $outputPath, int $maxWidth, ?int $orientation = null, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        try {
            $source = $this->loadImage($sourcePath);

            if ($source === null) {
                return false;
            }

            // Auto-rotate based on EXIF orientation
            if ($orientation !== null && $orientation > 1) {
                $source = $this->autoRotate($source, $orientation);
            }

            $srcWidth  = imagesx($source);
            $srcHeight = imagesy($source);

            $longestSide = max($srcWidth, $srcHeight);

            // Only downscale, never upscale
            if ($longestSide <= $maxWidth) {
                $scaled = $source;
            } else {
                if ($srcWidth >= $srcHeight) {
                    $newWidth  = $maxWidth;
                    $newHeight = (int) round($srcHeight * ($maxWidth / $srcWidth));
                } else {
                    $newHeight = $maxWidth;
                    $newWidth  = (int) round($srcWidth * ($maxWidth / $srcHeight));
                }
                
                $scaled = imagescale($source, $newWidth, $newHeight, IMG_BICUBIC);

                if ($scaled === false) {
                    imagedestroy($source);

                    return false;
                }

                // Free the original if we created a new resource
                if ($scaled !== $source) {
                    imagedestroy($source);
                }
            }

            // Apply Watermark if requested
            if ($watermarkConfig !== null) {
                $this->watermarkService->applyToImageResource($scaled, $watermarkConfig);
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);

            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    imagedestroy($scaled);

                    return false;
                }
            }

            // Save as chosen format
            if ($format === 'avif' && function_exists('imageavif')) {
                $result = imageavif($scaled, $outputPath, $avifQuality);
            } elseif ($format === 'avif' && function_exists('imagewebp')) {
                // Fallback to WebP if AVIF is requested but not supported by GD
                $fallbackPath = preg_replace('/\.avif$/i', '.webp', $outputPath);
                $result = imagewebp($scaled, $fallbackPath, $webpQuality);
            } elseif ($format === 'webp' && function_exists('imagewebp')) {
                $result = imagewebp($scaled, $outputPath, $webpQuality);
            } else {
                // Final fallback to JPEG
                $fallbackPath = preg_replace('/\.(avif|webp)$/i', '.jpg', $outputPath);
                $result = imagejpeg($scaled, $fallbackPath, $jpgQuality);
            }
            imagedestroy($scaled);

            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Load an image from file into a GD resource.
     *
     * @param   string  $path  Absolute file path.
     *
     * @return  \GdImage|null  GD image resource or null on failure.
     *
     * @since   1.0.0
     */
    private function loadImage(string $path): ?\GdImage
    {
        $info = @getimagesize($path);

        if ($info === false) {
            return null;
        }

        $mime = $info['mime'] ?? '';

        $image = match ($mime) {
            'image/jpeg'          => @imagecreatefromjpeg($path),
            'image/png'           => @imagecreatefrompng($path),
            'image/gif'           => @imagecreatefromgif($path),
            'image/webp'          => @imagecreatefromwebp($path),
            default               => null,
        };

        if ($image === false) {
            return null;
        }

        // Preserve transparency for PNG/WebP/GIF
        if (in_array($mime, ['image/png', 'image/webp', 'image/gif'], true) && $image !== null) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        return $image;
    }

    /**
     * Apply auto-rotation based on EXIF orientation tag.
     *
     * @param   \GdImage  $image       GD image resource.
     * @param   int       $orientation EXIF orientation value (1–8).
     *
     * @return  \GdImage  Rotated/flipped image resource.
     *
     * @since   1.0.0
     */
    private function autoRotate(\GdImage $image, int $orientation): \GdImage
    {
        $rotated = match ($orientation) {
            2 => $this->flipImage($image, IMG_FLIP_HORIZONTAL),
            3 => imagerotate($image, 180, 0),
            4 => $this->flipImage($image, IMG_FLIP_VERTICAL),
            5 => $this->flipImage(imagerotate($image, 270, 0), IMG_FLIP_HORIZONTAL),
            6 => imagerotate($image, 270, 0),
            7 => $this->flipImage(imagerotate($image, 90, 0), IMG_FLIP_HORIZONTAL),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        // If a new image was created, destroy the old one
        if ($rotated !== false && $rotated !== $image) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /**
     * Flip an image in place and return it.
     *
     * @param   \GdImage  $image  GD image resource.
     * @param   int       $mode   IMG_FLIP_* constant.
     *
     * @return  \GdImage  The same image resource (flipped in place).
     *
     * @since   1.0.0
     */
    private function flipImage(\GdImage $image, int $mode): \GdImage
    {
        imageflip($image, $mode);

        return $image;
    }

    /**
     * Get the cache path for a specific thumbnail size.
     *
     * Utility method for use by other services to locate cached thumbnails.
     *
     * @param   int     $albumId   Album ID.
     * @param   string  $filename  Original filename.
     * @param   string  $size      Size prefix: 's', 'm', or 'l'.
     * @param   string  $format    Format: 'jpg' or 'webp'.
     *
     * @return  string  Absolute path to the cached thumbnail.
     *
     * @since   1.0.0
     */
    public static function getCachePath(int $albumId, string $filename, string $size = 'm', string $format = 'jpg'): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $hash = md5($filename);
        $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);

        return JPATH_ROOT . '/media/com_wowgallery/cache/' . $albumId . '/' . $shard . '/' . $size . '_' . $baseName . '.' . $format;
    }

    /**
     * Get the cache URL for a specific thumbnail size.
     *
     * @param   int     $albumId   Album ID.
     * @param   string  $filename  Original filename.
     * @param   string  $size      Size prefix: 's', 'm', or 'l'.
     * @param   string  $format    Format: 'jpg' or 'webp'.
     *
     * @return  string  Relative URL to the cached thumbnail.
     *
     * @since   1.0.0
     */
    public static function getCacheUrl(int $albumId, string $filename, string $size = 'm', string $format = 'jpg'): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $hash = md5($filename);
        $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);

        return 'media/com_wowgallery/cache/' . $albumId . '/' . $shard . '/' . $size . '_' . $baseName . '.' . $format;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Service/WatermarkService.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

/**
 * Service to apply watermarks to lightbox-size images.
 *
 * Supports PNG image overlays with transparency or text-based fallback
 * watermarks. Watermarks are placed bottom-right with configurable opacity.
 * Original files are never modified; output is always a new WebP file.
 *
 * @since 1.0.0
 */
class WatermarkService
{
    /**
     * Default margin from the image edge in pixels.
     *
     * @var int
     * @since 1.0.0
     */
    private const MARGIN = 20;

    /**
     * WebP output quality.
     *
     * @var int
     * @since 1.0.0
     */
    private const WEBP_QUALITY = 85;

    /**
     * Default font size for text watermarks (in points).
     *
     * @var float
     * @since 1.0.0
     */
    private const FONT_SIZE = 16.0;

    /**
     * Apply a watermark to the source image and save to a new file.
     *
     * @param   string  $sourcePath  Absolute path to the source image.
     * @param   string  $outputPath  Absolute path for the watermarked output.
     * @param   array   $config      Configuration array with keys:
     *                               - watermark_image:   string|null  Path to PNG watermark image.
     *                               - watermark_text:    string       Fallback text watermark.
     *                               - watermark_opacity: int          Opacity 10–100 (default 50).
     *
     * @return  bool  True on success, false on failure.
     *
     * @since   1.0.0
     */
    public function apply(string $sourcePath, string $outputPath, array $config): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        if (!is_file($sourcePath) || !is_readable($sourcePath)) {
            return false;
        }

        try {
            $source = $this->loadImage($sourcePath);

            if ($source === null) {
                return false;
            }

            $opacity = max(10, min(100, (int) ($config['watermark_opacity'] ?? 50)));
            $watermarkImage = $config['watermark_image'] ?? null;
            $watermarkText  = $config['watermark_text'] ?? '';

            // Try image watermark first, fall back to text
            if ($watermarkImage !== null && $watermarkImage !== '' && is_file($watermarkImage)) {
                $success = $this->applyImageWatermark($source, $watermarkImage, $opacity);
            } elseif ($watermarkText !== '') {
                $success = $this->applyTextWatermark($source, $watermarkText, $opacity);
            } else {
                // No watermark configured – just save a copy
                $success = true;
            }

            if (!$success) {
                imagedestroy($source);

                return false;
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);

            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    imagedestroy($source);

                    return false;
                }
            }

            $result = imagewebp($source, $outputPath, self::WEBP_QUALITY);
            imagedestroy($source);

            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Apply a watermark directly to a GD image resource.
     *
     * @param   \GdImage  $source  The GD image resource (modified in place).
     * @param   array     $config  Configuration array.
     *
     * @return  bool  True on success.
     *
     * @since   1.0.7
     */
    public function applyToImageResource(\GdImage $source, array $config): bool
    {
        $opacity = max(10, min(100, (int) ($config['watermark_opacity'] ?? 50)));
        $watermarkImage = $config['watermark_image'] ?? null;
        $watermarkText  = $config['watermark_text'] ?? '';

        if ($watermarkImage !== null && $watermarkImage !== '') {
            $fullPath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/' . ltrim($watermarkImage, '/'));
            $realPath = realpath($fullPath);
            $basePath = realpath(JPATH_ROOT);
            
            if ($realPath && str_starts_with($realPath, $basePath) && is_file($realPath)) {
                return $this->applyImageWatermark($source, $realPath, $opacity);
            }
        }

        if ($watermarkText !== '') {
            return $this->applyTextWatermark($source, $watermarkText, $opacity);
        }

        return true;
    }

    /**
     * Overlay a PNG watermark image onto the source at bottom-right.
     *
     * @param   \GdImage  $source         Source image resource (modified in-place).
     * @param   string    $watermarkPath  Absolute path to the watermark PNG.
     * @param   int       $opacity        Opacity percentage (10–100).
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function applyImageWatermark(\GdImage $source, string $watermarkPath, int $opacity): bool
    {
        $info = @getimagesize($watermarkPath);

        if ($info === false) {
            return false;
        }

        $watermark = match ($info['mime'] ?? '') {
            'image/png'  => @imagecreatefrompng($watermarkPath),
            'image/gif'  => @imagecreatefromgif($watermarkPath),
            'image/webp' => @imagecreatefromwebp($watermarkPath),
            default      => null,
        };

        if ($watermark === null || $watermark === false) {
            return false;
        }

        $srcWidth  = imagesx($source);
        $srcHeight = imagesy($source);
        $wmWidth   = imagesx($watermark);
        $wmHeight  = imagesy($watermark);

        // Scale watermark if it's larger than 25% of the source width
        $maxWmWidth = (int) ($srcWidth * 0.25);

        if ($wmWidth > $maxWmWidth) {
            $scale     = $maxWmWidth / $wmWidth;
            $newWidth  = $maxWmWidth;
            $newHeight = (int) round($wmHeight * $scale);
            $scaled    = imagescale($watermark, $newWidth, $newHeight, IMG_BICUBIC);

            if ($scaled !== false) {
                imagedestroy($watermark);
                $watermark = $scaled;
                $wmWidth   = $newWidth;
                $wmHeight  = $newHeight;
            }
        }

        // Position: bottom-right with margin
        $destX = $srcWidth - $wmWidth - self::MARGIN;
        $destY = $srcHeight - $wmHeight - self::MARGIN;

        // Apply with opacity
        $alphaPercent = (int) round((100 - $opacity) * 1.27); // Convert 0–100 to 0–127

        // Use imagecopymerge for opacity blending
        if ($opacity < 100) {
            // Create a temporary canvas for opacity blending
            $temp = imagecreatetruecolor($wmWidth, $wmHeight);
            imagealphablending($temp, false);
            imagesavealpha($temp, true);

            // Copy source region to temp
            imagecopy($temp, $source, 0, 0, $destX, $destY, $wmWidth, $wmHeight);

            // Blend watermark onto temp
            imagealphablending($temp, true);
            imagecopy($temp, $watermark, 0, 0, 0, 0, $wmWidth, $wmHeight);

            // Merge temp back with opacity
            imagecopymerge($source, $temp, $destX, $destY, 0, 0, $wmWidth, $wmHeight, $opacity);
            imagedestroy($temp);
        } else {
            imagealphablending($source, true);
            imagecopy($source, $watermark, $destX, $destY, 0, 0, $wmWidth, $wmHeight);
        }

        imagedestroy($watermark);

        return true;
    }

    /**
     * Render a text watermark onto the source image at bottom-right.
     *
     * Uses GD's built-in font if no TrueType font is available, or a bundled
     * TTF font for higher quality rendering with shadow effect.
     *
     * @param   \GdImage  $source   Source image resource (modified in-place).
     * @param   string    $text     Watermark text.
     * @param   int       $opacity  Opacity percentage (10–100).
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function applyTextWatermark(\GdImage $source, string $text, int $opacity): bool
    {
        $srcWidth  = imagesx($source);
        $srcHeight = imagesy($source);
        $alpha     = (int) round((100 - $opacity) * 1.27); // 0 = opaque, 127 = transparent

        // Handle entities and common mojibake
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        // If double encoded UTF-8 slipped in (e.g., Â© instead of ©)
        $text = str_replace(['Â©', 'Ã¤', 'Ã¶', 'Ã¼', 'Ã„', 'Ã–', 'Ãœ', 'ÃŸ'], ['©', 'ä', 'ö', 'ü', 'Ä', 'Ö', 'Ü', 'ß'], $text);

        // Try to find a usable TrueType font
        $fontPath = $this->findFont();

        if ($fontPath !== null && function_exists('imagettftext')) {
            return $this->applyTtfText($source, $text, $fontPath, $alpha, $srcWidth, $srcHeight);
        }

        // Fallback: use GD built-in fonts
        return $this->applyBuiltinText($source, $text, $alpha, $srcWidth, $srcHeight);
    }

    /**
     * Apply text watermark using a TrueType font.
     *
     * @param   \GdImage  $source     Source image resource.
     * @param   string    $text       Watermark text.
     * @param   string    $fontPath   Path to TTF font file.
     * @param   int       $alpha      Alpha value (0–127).
     * @param   int       $srcWidth   Source image width.
     * @param   int       $srcHeight  Source image height.
     *
     * @return  bool
     *
     * @since   1.0.0
     */
    private function applyTtfText(\GdImage $source, string $text, string $fontPath, int $alpha, int $srcWidth, int $srcHeight): bool
    {
        // Scale font size relative to image width
        $fontSize = max(12.0, min(self::FONT_SIZE, $srcWidth * 0.02));

        // Measure text bounding box
        $bbox = @imagettfbbox($fontSize, 0, $fontPath, $text);

        if ($bbox === false) {
            return $this->applyBuiltinText($source, $text, $alpha, $srcWidth, $srcHeight);
        }

        $textWidth  = abs($bbox[2] - $bbox[0]);
        $textHeight = abs($bbox[7] - $bbox[1]);

        $x = $srcWidth - $textWidth - self::MARGIN;
        $y = $srcHeight - self::MARGIN;

        // Shadow colour (dark, semi-transparent)
        $shadow = imagecolorallocatealpha($source, 0, 0, 0, (int) ($alpha * 0.6));

        // Text colour (white, with configured alpha)
        $white = imagecolorallocatealpha($source, 255, 255, 255, $alpha);

        // Draw shadow offset by 2px
        imagealphablending($source, true);
        imagettftext($source, $fontSize, 0, $x + 2, $y + 2, $shadow, $fontPath, $text);

        // Draw main text
        imagettftext($source, $fontSize, 0, $x, $y, $white, $fontPath, $text);

        return true;
    }

    /**
     * Apply text watermark using GD built-in font (fallback).
     *
     * @param   \GdImage  $source     Source image resource.
     * @param   string    $text       Watermark text.
     * @param   int       $alpha      Alpha value (0–127).
     * @param   int       $srcWidth   Source image width.
     * @param   int       $srcHeight  Source image height.
     *
     * @return  bool
     *
     * @since   1.0.0
     */
    private function applyBuiltinText(\GdImage $source, string $text, int $alpha, int $srcWidth, int $srcHeight): bool
    {
        $font = 5; // Largest built-in font

        // Replace common entities and Mojibake artifacts
        $text = str_replace(['©', '&copy;', '&#169;', 'Â©'], '(c) ', $text);

        if (function_exists('mb_convert_encoding')) {
            // Most GD built-in fonts on Linux expect Latin1 (ISO-8859-1)
            $text = mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        } elseif (function_exists('utf8_decode')) {
            $text = utf8_decode($text);
        }

        // Clean up any remaining non-printable or weird characters that GD can't render (keep printable ASCII and Latin1)
        $text = preg_replace('/[^\x20-\x7E\xA0-\xFF]/', '', $text);

        $charWidth  = imagefontwidth($font);
        $charHeight = imagefontheight($font);
        $textWidth  = $charWidth * strlen($text);

        $x = $srcWidth - $textWidth - self::MARGIN;
        $y = $srcHeight - $charHeight - self::MARGIN;

        // Shadow
        $shadow = imagecolorallocatealpha($source, 0, 0, 0, (int) ($alpha * 0.6));
        imagestring($source, $font, $x + 1, $y + 1, $text, $shadow);

        // Main text
        $white = imagecolorallocatealpha($source, 255, 255, 255, $alpha);
        imagestring($source, $font, $x, $y, $text, $white);

        return true;
    }

    /**
     * Attempt to locate a TrueType font file.
     *
     * @return  string|null  Path to a TTF font or null if not found.
     *
     * @since   1.0.0
     */
    private function findFont(): ?string
    {
        // Check for a bundled font in the component's media folder
        $candidates = [
            JPATH_ROOT . '/media/com_wowgallery/fonts/watermark.ttf',
            dirname(__DIR__, 2) . '/media/fonts/watermark.ttf',
            JPATH_ROOT . '/media/vendor/joomla-custom-elements/css/min/fontawesome-webfont.ttf', // J4 fallback (icons mostly but might render some text)
            JPATH_ROOT . '/media/system/fonts/NotoSans-Regular.ttf', // Legacy
        ];

        // Add common system font paths
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates[] = 'C:/Windows/Fonts/arial.ttf';
        } else {
            $candidates[] = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
            $candidates[] = '/usr/share/fonts/TTF/DejaVuSans.ttf';
        }

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Load an image from file into a GD resource.
     *
     * @param   string  $path  Absolute file path.
     *
     * @return  \GdImage|null  GD image resource or null on failure.
     *
     * @since   1.0.0
     */
    private function loadImage(string $path): ?\GdImage
    {
        $info = @getimagesize($path);

        if ($info === false) {
            return null;
        }

        $image = match ($info['mime'] ?? '') {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png'  => @imagecreatefrompng($path),
            'image/gif'  => @imagecreatefromgif($path),
            'image/webp' => @imagecreatefromwebp($path),
            default      => null,
        };

        if ($image === false) {
            return null;
        }

        if ($image !== null) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        return $image;
    }
}


=== END OF FILE ===



--- FILE: admin/src/Table/TagTable.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class TagTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__wowgallery_tags', 'id', $db);
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Album/HtmlView.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Album;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	protected $album;
	protected $images;
	protected $parentOptions;
	protected $pendingJobs = 0;

	public function display($tpl = null)
	{
		$app   = Factory::getApplication();
		$id    = $app->getInput()->getInt('id', 0);
		$model = $app->bootComponent('com_wowgallery')->getMVCFactory()->createModel('Albums', 'Administrator');

		if ($id > 0) {
			$this->album  = $model->getAlbum($id);
			$this->images = $model->getImages($id);
			
			$queueRepo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository();
			$this->pendingJobs = $queueRepo->getPendingCountByAlbum($id);
		} else {
			$this->album  = (object) [
				'id'             => 0,
				'parent_id'      => null,
				'title'          => '',
				'alias'          => '',
				'description'    => '',
				'folder_path'    => '',
				'cover_image'    => '',
				'cover_auto'     => 1,
				'param_layout'   => null,
				'param_columns'  => null,
				'param_size'     => null,
				'param_lightbox' => null,
				'param_captions' => null,
				'param_download' => null,
				'param_watermark'=> null,
				'param_keyboard' => null,
				'param_order'    => null,
				'param_limit'    => null,
				'published'      => 1,
				'ordering'       => 0,
				'image_count'    => 0,
				'last_sync'      => null,
			];
			$this->images = [];
		}

		$this->parentOptions = $model->getParentOptions($id);

		// Load and bind the form for dynamic rendering
		$this->form = Form::getInstance('com_wowgallery.album', JPATH_COMPONENT_ADMINISTRATOR . '/forms/album.xml', ['control' => 'jform']);
		if ($this->form) {
			$this->form->bind($this->album);
		}

		$this->addToolbar();
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		$isNew = ($this->album->id == 0);
		ToolbarHelper::title($isNew ? 'WowGallery – Neues Album' : 'WowGallery – Album bearbeiten', 'images');
	}
}


=== END OF FILE ===



--- FILE: admin/src/View/Albums/HtmlView.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Albums;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	protected $items;

	public function display($tpl = null)
	{
		$this->items = $this->get('Items');

		$this->addToolbar();
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		ToolbarHelper::title('WowGallery – Alben', 'images');
		
		$canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_wowgallery');
		
		if ($canDo->get('core.create')) {
			ToolbarHelper::link(
				\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=album&layout=edit'),
				\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_NEW_ALBUM'),
				'plus'
			);
		}
		
		if ($canDo->get('core.admin') || $canDo->get('core.options')) {
			ToolbarHelper::preferences('com_wowgallery');
		}
	}
}


=== END OF FILE ===



--- FILE: admin/src/View/Dashboard/HtmlView.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    public $stats;
    public $failedJobs;

    public function display($tpl = null)
    {
        $this->stats = $this->get('Stats');
        $this->failedJobs = $this->get('FailedJobs');

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_DASHBOARD'), 'dashboard');

        // Buttons
        ToolbarHelper::link('index.php?option=com_wowgallery&task=albums.syncAll', Text::_('COM_WOWGALLERY_SYNC_ALL'), 'loop');
        ToolbarHelper::link('index.php?option=com_wowgallery&task=albums.clearCache', Text::_('COM_WOWGALLERY_CLEAR_CACHE'), 'trash');
        
        ToolbarHelper::link('index.php?option=com_wowgallery&task=export.export', Text::_('COM_WOWGALLERY_EXPORT_JSON') ?? 'Export JSON', 'download');
        ToolbarHelper::link('index.php?option=com_wowgallery&view=import', Text::_('COM_WOWGALLERY_IMPORT_JSON') ?? 'Import JSON', 'upload');
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Image/HtmlView.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Image;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
    public $form;
    public $item;

    public function display($tpl = null)
    {
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        Factory::getApplication()->input->set('hidemainmenu', true);

        $isNew = ($this->item->id == 0);

        ToolbarHelper::title($isNew ? Text::_('COM_WOWGALLERY_IMAGE_NEW') : Text::_('COM_WOWGALLERY_IMAGE_EDIT'), 'image');

        $canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_wowgallery');

        if ($canDo->get('core.edit')) {
            ToolbarHelper::apply('image.apply');
            ToolbarHelper::save('image.save');
        }

        ToolbarHelper::cancel('image.cancel', 'JTOOLBAR_CLOSE');
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Images/HtmlView.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Images;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
    public $items;
    public $pagination;
    public $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null)
    {
        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterForm    = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_IMAGES'), 'images');

        $canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_wowgallery');

        if ($canDo->get('core.edit.state')) {
            ToolbarHelper::publish('images.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('images.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }

        if ($canDo->get('core.delete')) {
            ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'images.delete', 'JTOOLBAR_DELETE');
        }
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Import/HtmlView.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Import;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    public function display($tpl = null)
    {
        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_IMPORT'), 'upload');
        ToolbarHelper::cancel('dashboard.display', 'JTOOLBAR_CANCEL');
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Tag/HtmlView.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Tag;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;
    protected $state;

    public function display($tpl = null)
    {
        $this->form  = $this->get('Form');
        $this->item  = $this->get('Item');
        $this->state = $this->get('State');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        $isNew = ($this->item->id == 0);
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_TAG_EDIT'), 'tag');
        ToolbarHelper::apply('tag.apply');
        ToolbarHelper::save('tag.save');
        ToolbarHelper::cancel('tag.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
    }
}


=== END OF FILE ===



--- FILE: admin/src/View/Tags/HtmlView.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Tags;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null)
    {
        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterForm    = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_TAGS'), 'tags');
        ToolbarHelper::addNew('tag.add');
        ToolbarHelper::editList('tag.edit');
        ToolbarHelper::publish('tags.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('tags.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('', 'tags.delete');
    }
}


=== END OF FILE ===



--- FILE: admin/tmpl/album/edit.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$album         = $this->album;
$images        = $this->images;
$parentOptions = $this->parentOptions;
$isNew         = empty($album->id);

// Fix dummy album object for new entries to prevent undefined property warnings
$album->id = $album->id ?? 0;
$album->title = $album->title ?? '';
$album->alias = $album->alias ?? '';
$album->parent_id = $album->parent_id ?? 0;
$album->folder_path = $album->folder_path ?? '';
$album->published = $album->published ?? 1;
$album->ordering = $album->ordering ?? 1;
$album->cover_image = $album->cover_image ?? '';
$album->cover_auto = $album->cover_auto ?? 0;
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.save'); ?>"
      method="post" name="adminForm" id="adminForm" class="form-validate">

    <!-- Action Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=albums'); ?>"
           class="btn btn-outline-secondary">
            <span class="icon-arrow-left me-1"></span><?php echo Text::_('COM_WOWGALLERY_BACK_TO_LIST'); ?>
        </a>
        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                <span class="icon-save me-1"></span><?php echo Text::_('JAPPLY'); ?>
            </button>
            <?php if (!$isNew) : ?>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.sync&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-info">
                    <span class="icon-loop me-1"></span><?php echo Text::_('COM_WOWGALLERY_SYNC'); ?>
                </a>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.forcesync&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-warning"
                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_FORCESYNC'); ?>');">
                    <span class="icon-refresh me-1"></span><?php echo Text::_('COM_WOWGALLERY_BTN_FORCESYNC'); ?>
                </a>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.delete&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-danger"
                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE'); ?>');">
                    <span class="icon-trash me-1"></span><?php echo Text::_('JACTION_DELETE'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <?php if ($this->pendingJobs > 0) : ?>
            <div class="col-12 mb-3">
                <div class="alert alert-warning d-flex align-items-center">
                    <span class="icon-loop me-2 fs-4 wowgallery-spin"></span>
                    <div>
                        <strong><?php echo Text::_('COM_WOWGALLERY_SYNC_PENDING'); ?></strong><br>
                        Es befinden sich derzeit <span id="wowgallery-queue-count" class="fw-bold"><?php echo $this->pendingJobs; ?></span> Bilder in der Warteschlange. Diese werden im Hintergrund verarbeitet.
                    </div>
                </div>
            </div>
            <style>
            @keyframes wowgallery-spin { 100% { transform: rotate(360deg); } }
            .wowgallery-spin { animation: wowgallery-spin 2s linear infinite; display: inline-block; }
            </style>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const checkQueue = function() {
                    fetch('index.php?option=com_wowgallery&task=albums.queueStatus&id=<?php echo (int) $album->id; ?>&format=json')
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.pending !== undefined) {
                                document.getElementById('wowgallery-queue-count').innerText = data.pending;
                                if (data.pending === 0) {
                                    window.location.reload();
                                } else {
                                    setTimeout(checkQueue, 3000);
                                }
                            }
                        })
                        .catch(err => console.error('Error polling queue status', err));
                };
                setTimeout(checkQueue, 3000);
            });
            </script>
        <?php endif; ?>

        <!-- Left Column: Album Details -->
        <div class="col-lg-8">
            <?php
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_details', [
                'album' => $album,
                'form' => $this->form,
                'parentOptions' => $parentOptions,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_settings', [
                'album' => $album,
                'form' => $this->form,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            
            echo \Joomla\CMS\Layout\LayoutHelper::render('image_manager', [
                'album' => $album,
                'images' => $images,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            ?>
        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-lg-4">
            <?php
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_sidebar', [
                'album' => $album,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            ?>
        </div>
    </div>

    <input type="hidden" name="task" value="albums.save">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Drag and Drop Logic
    const list = document.getElementById('wowgallery-image-list');
    if (list) {
        let draggedItem = null;

        list.addEventListener('dragstart', function(e) {
            draggedItem = e.target.closest('.wowgallery-sortable-item');
            if (draggedItem) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', ''); // Required for Firefox
                setTimeout(() => {
                    draggedItem.style.opacity = '0.5';
                }, 0);
            }
        });

        list.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            const overItem = e.target.closest('.wowgallery-sortable-item');
            if (overItem && overItem !== draggedItem) {
                const rect = overItem.getBoundingClientRect();
                const next = (e.clientX - rect.left) > (rect.width / 2);
                if (next) {
                    list.insertBefore(draggedItem, overItem.nextSibling);
                } else {
                    list.insertBefore(draggedItem, overItem);
                }
            }
        });

        list.addEventListener('dragend', function(e) {
            if (draggedItem) {
                draggedItem.style.opacity = '1';
                draggedItem = null;
                updateOrdering();
            }
        });

        function updateOrdering() {
            const items = list.querySelectorAll('.wowgallery-sortable-item');
            items.forEach((item, index) => {
                const input = item.querySelector('input[name*="[ordering]"]');
                if (input) {
                    input.value = index + 1;
                }
            });
        }

        // Listen for manual manual input changes
        const orderInputs = list.querySelectorAll('input[name*="[ordering]"]');
        orderInputs.forEach(input => {
            // Prevent Enter from submitting the whole album form
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.blur(); // Trigger the change event
                }
            });

            input.addEventListener('change', function() {
                let newPos = parseInt(this.value, 10);
                if (isNaN(newPos) || newPos < 1) newPos = 1;
                
                const itemToMove = this.closest('.wowgallery-sortable-item');
                const items = Array.from(list.querySelectorAll('.wowgallery-sortable-item'));
                const maxPos = items.length;
                if (newPos > maxPos) newPos = maxPos;
                
                // Remove itemToMove from array
                const currentIndex = items.indexOf(itemToMove);
                if (currentIndex > -1) {
                    items.splice(currentIndex, 1);
                    // Insert itemToMove at newPos - 1
                    items.splice(newPos - 1, 0, itemToMove);
                    
                    // Re-append to DOM in new order
                    items.forEach(item => list.appendChild(item));
                    
                    // Normalize the values to 1, 2, 3...
                    updateOrdering();
                }
            });
        });
    }

    // Select All Checkbox
    const selectAll = document.getElementById('wowgallery-select-all');
    if (selectAll) {
        selectAll.addEventListener('change', function(e) {
            const cbs = document.querySelectorAll('.wowgallery-cb');
            cbs.forEach(cb => cb.checked = e.target.checked);
        });
    }
});
</script>
<style>
.wowgallery-sortable-item {
    cursor: grab;
}
.wowgallery-sortable-item:active {
    cursor: grabbing;
}
.wowgallery-sortable-item .input-group-text .icon-menu {
    cursor: grab;
}
</style>


=== END OF FILE ===



--- FILE: admin/tmpl/album/layouts/form_details.php ---

<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var object $album The album object
 * @var Joomla\CMS\Form\Form $form The form object
 * @var array $parentOptions Array of parent album options
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-folder me-1"></span><?php echo Text::_('COM_WOWGALLERY_ALBUM_DETAILS'); ?>
        </h5>
    </div>
    <div class="card-body">
        <input type="hidden" name="jform[id]" value="<?php echo (int) $album->id; ?>">

        <div class="mb-3">
            <label for="jform_title" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?> <span class="text-danger">*</span>
            </label>
            <input type="text" name="jform[title]" id="jform_title"
                   class="form-control" required
                   value="<?php echo htmlspecialchars($album->title, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
            <?php echo $form->renderField('sub_title'); ?>
        </div>

        <div class="mb-3">
            <label for="jform_alias" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_ALIAS'); ?>
            </label>
            <input type="text" name="jform[alias]" id="jform_alias"
                   class="form-control"
                   value="<?php echo htmlspecialchars($album->alias, ENT_QUOTES, 'UTF-8'); ?>"
                   <?php echo !$isNew ? 'readonly' : ''; ?>
                   placeholder="<?php echo Text::_('COM_WOWGALLERY_ALIAS_AUTO'); ?>">
        </div>

        <div class="mb-3">
            <label for="jform_parent_id" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_PARENT'); ?>
            </label>
            <select name="jform[parent_id]" id="jform_parent_id" class="form-select">
                <option value=""><?php echo Text::_('COM_WOWGALLERY_NO_PARENT'); ?></option>
                <?php foreach ($parentOptions as $parent) : ?>
                    <option value="<?php echo (int) $parent->id; ?>"
                        <?php echo ($album->parent_id == $parent->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($parent->title, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="jform_folder_path" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_FOLDER_PATH'); ?>
            </label>
            <select name="jform[folder_path]" id="jform_folder_path" class="form-select">
                <option value=""><?php echo Text::_('COM_WOWGALLERY_NO_FOLDER_SYNC'); ?></option>
                <?php
                $baseDir = JPATH_ROOT . '/images';
                if (is_dir($baseDir)) {
                    $folders = \Joomla\CMS\Filesystem\Folder::folders($baseDir, '.', true, true);
                    if ($folders) {
                        sort($folders);
                        foreach ($folders as $f) {
                            $relPath = str_replace(JPATH_ROOT . '/', '', str_replace('\\', '/', $f));
                            $selected = ($album->folder_path === $relPath) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($relPath, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($relPath, ENT_QUOTES, 'UTF-8') . '</option>';
                        }
                    }
                }
                ?>
            </select>
            <div class="form-text"><?php echo Text::_('COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC'); ?></div>
        </div>

        <div class="mb-3">
            <?php echo $form->renderField('description'); ?>
        </div>
    </div>
</div>


=== END OF FILE ===



--- FILE: admin/tmpl/album/layouts/form_settings.php ---

<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var Joomla\CMS\Form\Form $form The form object
 */
extract($displayData);
?>
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-cog me-1"></span><?php echo Text::_('COM_WOWGALLERY_CASCADING_SETTINGS'); ?>
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3"><?php echo Text::_('COM_WOWGALLERY_CASCADING_HINT'); ?></p>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_layout'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_columns'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_row_height'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_size'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_order'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_image_format'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox_effect'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox_duration'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_hover_effect'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_captions'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_pagination'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_limit'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_step'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_keyboard'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_download'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_social_share'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3"><hr><h6 class="fw-bold"><?php echo Text::_('COM_WOWGALLERY_HEADING_COLORS'); ?></h6></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_bg'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_text_below'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_bg_overlay'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_text_overlay'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3"><hr><h6 class="fw-bold"><?php echo Text::_('COM_WOWGALLERY_HEADING_WATERMARK'); ?></h6></div>
            <div class="col-md-12 mb-3"><?php echo $form->renderField('param_watermark'); ?></div>
            <div class="col-md-12 mb-3"><?php echo $form->renderField('watermark_image'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('watermark_text'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('watermark_opacity'); ?></div>
        </div>
    </div>
</div>


=== END OF FILE ===



--- FILE: admin/tmpl/album/layouts/form_sidebar.php ---

<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
 * @var object $album The album object
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<!-- Status & Ordering -->
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0"><?php echo Text::_('JSTATUS'); ?></h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="jform_published" class="form-label fw-semibold"><?php echo Text::_('JSTATUS'); ?></label>
            <select name="jform[published]" id="jform_published" class="form-select">
                <option value="1" <?php echo ($album->published == 1) ? 'selected' : ''; ?>><?php echo Text::_('JPUBLISHED'); ?></option>
                <option value="0" <?php echo ($album->published == 0) ? 'selected' : ''; ?>><?php echo Text::_('JUNPUBLISHED'); ?></option>
            </select>
        </div>
        <div class="mb-3">
            <label for="jform_ordering" class="form-label fw-semibold"><?php echo Text::_('JFIELD_ORDERING_LABEL'); ?></label>
            <input type="number" name="jform[ordering]" id="jform_ordering"
                   class="form-control" min="1"
                   value="<?php echo $isNew ? 1 : max(1, (int) $album->ordering); ?>">
        </div>
    </div>
</div>

<!-- Cover Image -->
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-image me-1"></span><?php echo Text::_('COM_WOWGALLERY_COVER'); ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($album->cover_image)) : ?>
            <div class="mb-3 text-center">
                <?php
                $coverSrc = $album->cover_image;
                if (strpos($coverSrc, '/') === false && !empty($album->folder_path)) {
                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . $album->folder_path . '/' . $coverSrc;
                } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                }
                ?>
                <img src="<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="Cover" class="img-fluid rounded" style="max-height:200px;">
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label for="jform_cover_image" class="form-label"><?php echo Text::_('COM_WOWGALLERY_FIELD_COVER_IMAGE'); ?></label>
            <input type="text" name="jform[cover_image]" id="jform_cover_image"
                   class="form-control"
                   value="<?php echo htmlspecialchars($album->cover_image, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="images/wowgallery/cover.jpg">
        </div>

        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox"
                   name="jform[cover_auto]" id="jform_cover_auto"
                   value="1"
                   <?php echo ($album->cover_auto) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="jform_cover_auto">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_COVER_AUTO'); ?>
            </label>
        </div>
        <div class="form-text"><?php echo Text::_('COM_WOWGALLERY_COVER_AUTO_DESC'); ?></div>
    </div>
</div>

<!-- Album Info (only when editing) -->
<?php if (!$isNew) : ?>
    <div class="card shadow-sm mb-3">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="icon-info-circle me-1"></span><?php echo Text::_('COM_WOWGALLERY_INFO'); ?>
            </h5>
        </div>
        <div class="card-body">
            <dl class="row mb-0 small">
                <dt class="col-5"><?php echo Text::_('COM_WOWGALLERY_IMAGES'); ?></dt>
                <dd class="col-7"><?php echo (int) ($album->image_count ?? 0); ?></dd>

                <dt class="col-5"><?php echo Text::_('COM_WOWGALLERY_LAST_SYNC'); ?></dt>
                <dd class="col-7">
                    <?php echo !empty($album->last_sync) ? HTMLHelper::_('date', $album->last_sync, 'd.m.Y H:i') : '–'; ?>
                </dd>

                <dt class="col-5">ID</dt>
                <dd class="col-7"><?php echo (int) $album->id; ?></dd>
            </dl>
        </div>
    </div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: admin/tmpl/album/layouts/image_manager.php ---

<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var object $album The album object
 * @var array $images Array of image objects
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<style>
.wowgallery-admin-thumb {
    transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.2s ease, padding 0.2s ease, background-color 0.2s ease;
    cursor: zoom-in;
    position: relative;
    z-index: 1;
}
.wowgallery-admin-thumb:hover {
    transform: scale(2.5);
    z-index: 9999;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    border-radius: 4px;
    background-color: transparent !important;
    padding: 0 !important;
}
</style>

<!-- Synced Images (only when editing existing album) -->
<?php if (!$isNew && !empty($images)) : ?>
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="card-title mb-2 mb-md-0">
                <span class="icon-images me-1"></span><?php echo Text::_('COM_WOWGALLERY_IMAGES'); ?>
                <span class="badge bg-secondary ms-2"><?php echo count($images); ?></span>
            </h5>
            <div class="d-flex align-items-center gap-2">
                <div class="form-check m-0 me-2">
                    <input class="form-check-input" type="checkbox" id="wowgallery-select-all" title="<?php echo Text::_('COM_WOWGALLERY_SELECT_ALL'); ?>">
                    <label class="form-check-label small" for="wowgallery-select-all"><?php echo Text::_('COM_WOWGALLERY_SELECT_ALL_SHORT'); ?></label>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-success" onclick="Joomla.submitbutton('albums.publishImages')" title="<?php echo Text::_('COM_WOWGALLERY_PUBLISH_SELECTED'); ?>">
                        <span class="icon-publish"></span>
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="Joomla.submitbutton('albums.unpublishImages')" title="<?php echo Text::_('COM_WOWGALLERY_UNPUBLISH_SELECTED'); ?>">
                        <span class="icon-unpublish"></span>
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="if(confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE_SELECTED'); ?>')) Joomla.submitbutton('albums.deleteImages')" title="<?php echo Text::_('COM_WOWGALLERY_DELETE_SELECTED'); ?>">
                        <span class="icon-trash"></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3" id="wowgallery-image-list">
                <?php foreach ($images as $img) : ?>
                    <div class="col-6 col-md-4 col-lg-3 wowgallery-sortable-item" draggable="true">
                        <div class="card h-100 border position-relative">
                            <div class="position-absolute top-0 start-0 m-1" style="z-index: 10;">
                                <input type="checkbox" name="cid[]" value="<?php echo (int) $img->id; ?>" class="form-check-input wowgallery-cb border-secondary">
                            </div>
                            <?php
                            $params    = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
                            $format    = $params->get('param_image_format', 'jpg');
                            $baseName  = pathinfo($img->filename, PATHINFO_FILENAME);
                            $thumbPath = \Joomla\CMS\Uri\Uri::root() . \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCacheUrl((int) $album->id, $img->filename, 's', $format);
                            $mThumbPath = \Joomla\CMS\Uri\Uri::root() . \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCacheUrl((int) $album->id, $img->filename, 'm', $format);
                            $absThumb  = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCachePath((int) $album->id, $img->filename, 's', $format);
                            $cacheBust = is_file($absThumb) ? filemtime($absThumb) : time();
                            $fallback  = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect width='100%25' height='100%25' fill='%23f8f9fa'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='14px' fill='%236c757d'%3EFehlt%3C/text%3E%3C/svg%3E";
                            ?>
                            <div style="height:120px; background-color:#f8f9fa; padding:5px; text-align:center; display:flex; align-items:center; justify-content:center; overflow:visible;">
                                <img src="<?php echo htmlspecialchars($thumbPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $cacheBust; ?>"
                                     data-hover="<?php echo htmlspecialchars($mThumbPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $cacheBust; ?>"
                                     onmouseenter="this.dataset.orig = this.src; this.src = this.dataset.hover;"
                                     onmouseleave="this.src = this.dataset.orig;"
                                     alt="<?php echo htmlspecialchars($img->title ?: $img->filename, ENT_QUOTES, 'UTF-8'); ?>"
                                     class="wowgallery-admin-thumb"
                                     style="max-height:100%; max-width:100%; object-fit:contain;"
                                     onerror="this.onerror=null; this.src='<?php echo htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8'); ?>';">
                            </div>
                            <div class="card-body p-2">
                                <input type="text"
                                       name="images[<?php echo (int) $img->id; ?>][title]"
                                       class="form-control form-control-sm mb-1"
                                       value="<?php echo htmlspecialchars($img->title, ENT_QUOTES, 'UTF-8'); ?>"
                                       placeholder="<?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?>">
                                
                                <div class="input-group input-group-sm mb-1">
                                    <span class="input-group-text" title="<?php echo Text::_('JFIELD_ORDERING_LABEL'); ?>"><span class="icon-menu"></span></span>
                                    <input type="number"
                                           name="images[<?php echo (int) $img->id; ?>][ordering]"
                                           class="form-control"
                                           value="<?php echo max(1, (int) $img->ordering); ?>"
                                           min="1"
                                           placeholder="<?php echo Text::_('JFIELD_ORDERING_LABEL'); ?>">
                                </div>

                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="images[<?php echo (int) $img->id; ?>][published]"
                                           value="1"
                                           <?php echo $img->published ? 'checked' : ''; ?>>
                                    <label class="form-check-label small">
                                        <?php echo Text::_('JPUBLISHED'); ?>
                                    </label>
                                </div>
                            </div>
                            <div class="card-footer p-1 text-center">
                                <small class="text-muted"><?php echo htmlspecialchars($img->filename, ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php elseif (!$isNew) : ?>
    <div class="alert alert-info">
        <span class="icon-info-circle me-1"></span><?php echo Text::_('COM_WOWGALLERY_NO_IMAGES_SYNCED'); ?>
    </div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: admin/tmpl/albums/default.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

HTMLHelper::_('script', 'com_wowgallery/wowgallery-admin-sort.js', ['version' => 'auto', 'relative' => true]);

?>
<form action="<?php echo Route::_('index.php?option=com_wowgallery&view=albums'); ?>" method="post" name="adminForm" id="adminForm">
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <span class="icon-images me-2"></span><?php echo Text::_('COM_WOWGALLERY_ALBUMS'); ?>
                </h3>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=album&layout=edit'); ?>"
                   class="btn btn-success btn-sm">
                    <span class="icon-plus me-1"></span><?php echo Text::_('COM_WOWGALLERY_NEW_ALBUM'); ?>
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($this->items)) : ?>
                    <div class="alert alert-info m-3"><?php echo Text::_('COM_WOWGALLERY_NO_ALBUMS'); ?></div>
                <?php else : ?>
                    <div class="alert alert-primary m-3 mb-0 d-flex align-items-center">
                        <span class="icon-info-circle fs-4 me-3"></span>
                        <div>
                            <strong><?php echo Text::_('COM_WOWGALLERY_TIP_HEADER'); ?></strong>
                            <?php echo Text::_('COM_WOWGALLERY_TIP_TEXT'); ?>
                        </div>
                    </div>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 1%;" class="text-center"><span class="icon-menu-2"></span></th>
                                    <th style="width: 3%;" class="text-center">#</th>
                                    <th style="width: 5%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_COVER'); ?></th>
                                    <th><?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?></th>
                                    <th style="width: 10%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_IMAGE_COUNT'); ?></th>
                                    <th style="width: 12%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_LAST_SYNC'); ?></th>
                                    <th style="width: 8%;" class="text-center"><?php echo Text::_('JSTATUS'); ?></th>
                                    <th style="width: 18%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_ACTIONS'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($this->items as $i => $item) : ?>
                                    <?php
                                    $isChild   = !empty($item->parent_id);
                                    $indent    = $isChild ? 'ps-4' : '';
                                    $editUrl   = Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . (int) $item->id);
                                    $syncUrl   = Route::_('index.php?option=com_wowgallery&task=albums.sync&id=' . (int) $item->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1');
                                    $deleteUrl = Route::_('index.php?option=com_wowgallery&task=albums.delete&id=' . (int) $item->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1');
                                    ?>
                                    <tr class="row<?php echo $i % 2; ?>" sortable-group-id="<?php echo $item->parent_id ?: 0; ?>" item-id="<?php echo $item->id; ?>">
                                        <td class="text-center">
                                            <span class="sortable-handler" style="cursor: move;">
                                                <span class="icon-menu" aria-hidden="true"></span>
                                            </span>
                                            <input type="text" style="display:none;" name="order[]" value="<?php echo $item->ordering; ?>" class="text-area-order" />
                                        </td>
                                        <td class="text-center text-muted"><?php echo (int) $item->id; ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($item->cover_image)) : ?>
                                                <?php
                                                $coverSrc = $item->cover_image;
                                                if (strpos($coverSrc, '/') === false && !empty($item->folder_path)) {
                                                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . $item->folder_path . '/' . $coverSrc;
                                                } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                                                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                                                }
                                                ?>
                                                <img src="<?php echo $this->escape($coverSrc); ?>"
                                                     alt="" style="width:40px; height:40px; object-fit:cover; border-radius:4px;">
                                            <?php else : ?>
                                                <span class="icon-image text-muted" style="font-size:1.5rem;"></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="<?php echo $indent; ?>">
                                            <?php if ($isChild) : ?>
                                                <span class="text-muted me-1">└</span>
                                            <?php endif; ?>
                                            <span class="icon-folder me-1 text-warning"></span>
                                            <a href="<?php echo $editUrl; ?>" class="fw-semibold text-decoration-none">
                                                <?php echo $this->escape($item->title); ?>
                                            </a>
                                            <?php if ($isChild && !empty($item->parent_title)) : ?>
                                                <br><small class="text-muted"><?php echo Text::_('COM_WOWGALLERY_IN'); ?> <?php echo $this->escape($item->parent_title); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary"><?php echo (int) $item->image_count; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($item->last_sync)) : ?>
                                                <small><?php echo HTMLHelper::_('date', $item->last_sync, 'd.m.Y H:i'); ?></small>
                                            <?php else : ?>
                                                <small class="text-muted">–</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($item->published) : ?>
                                                <span class="badge bg-success"><?php echo Text::_('JPUBLISHED'); ?></span>
                                            <?php else : ?>
                                                <span class="badge bg-danger"><?php echo Text::_('JUNPUBLISHED'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo $editUrl; ?>"
                                                   class="btn btn-outline-primary" title="<?php echo Text::_('JACTION_EDIT'); ?>">
                                                    <span class="icon-pencil-alt"></span>
                                                </a>
                                                <a href="<?php echo $syncUrl; ?>"
                                                   class="btn btn-outline-info" title="<?php echo Text::_('COM_WOWGALLERY_SYNC'); ?>">
                                                    <span class="icon-loop"></span>
                                                </a>
                                                <a href="<?php echo $deleteUrl; ?>"
                                                   class="btn btn-outline-danger"
                                                   title="<?php echo Text::_('JACTION_DELETE'); ?>"
                                                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE'); ?>');">
                                                    <span class="icon-trash"></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php echo HTMLHelper::_('form.token'); ?>
</form>

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-info">
            <div class="card-header bg-info text-white">
                <h4 class="card-title mb-0"><span class="icon-help me-2"></span><?php echo Text::_('COM_WOWGALLERY_GUIDE_HEADER'); ?></h4>
            </div>
            <div class="card-body">
                <p><?php echo Text::_('COM_WOWGALLERY_GUIDE_INTRO'); ?></p>
                
                <h5 class="text-primary mt-4 border-bottom pb-2"><?php echo Text::_('COM_WOWGALLERY_GUIDE_3_METHODS'); ?></h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light border rounded h-100">
                            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_1'); ?></strong><br>
                            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_1_DESC'); ?></span><br>
                            <code>{wowgallery 12}</code>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light border rounded h-100">
                            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_2'); ?></strong><br>
                            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_2_DESC'); ?></span><br>
                            <code>{wowgallery alias=mein-sommerfest}</code>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light border rounded h-100">
                            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_3'); ?></strong><br>
                            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_3_DESC'); ?></span><br>
                            <code>{wowgallery folder=schuetzenfest/2026}</code>
                        </div>
                    </div>
                </div>

                <h5 class="text-primary mt-4 border-bottom pb-2"><?php echo Text::_('COM_WOWGALLERY_GUIDE_PARAMS'); ?></h5>
                <p class="small text-muted mb-3"><?php echo Text::_('COM_WOWGALLERY_GUIDE_PARAMS_DESC'); ?></p>
                
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th><?php echo Text::_('COM_WOWGALLERY_GUIDE_PARAM_COL'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_GUIDE_VALUES_COL'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_GUIDE_DESC_COL'); ?></th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td><code>layout</code></td>
                                <td><code>justified</code>, <code>grid</code>, <code>masonry</code>, <code>slider</code></td>
                                <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_LAYOUT_DESC'); ?></td>
                            </tr>
                            <tr>
                                <td><code>columns</code></td>
                                <td><code>2</code>, <code>3</code>, <code>4</code>, <code>5</code>, <code>6</code></td>
                                <td>Anzahl der Bild-Spalten (wird im Slider/Justified ignoriert).</td>
                            </tr>
                            <tr>
                                <td><code>size</code></td>
                                <td><code>s</code> (Klein), <code>m</code> (Mittel), <code>l</code> (Groß), <code>xl</code> (Sehr Groß)</td>
                                <td>Größe der generierten Thumbnails (200px, 400px, 800px oder 1280px).</td>
                            </tr>
                            <tr>
                                <td><code>limit</code></td>
                                <td>Zahl (z.B. <code>10</code>) oder <code>0</code> (Alle)</td>
                                <td>Anzahl Bilder beim ersten Laden (0 = Deaktiviert / Alle Bilder laden).</td>
                            </tr>
                            <tr>
                                <td><code>step</code></td>
                                <td>Zahl (z.B. <code>12</code>)</td>
                                <td>Anzahl der Bilder, die beim Klick auf "Mehr laden" nachgeladen werden.</td>
                            </tr>
                            <tr>
                                <td><code>pagination</code></td>
                                <td><code>loadmore</code>, <code>infinite</code>, <code>none</code></td>
                                <td>Art des Nachladens: Button, Automatisches Scrollen oder gar nicht.</td>
                            </tr>
                            <tr>
                                <td><code>order</code></td>
                                <td><code>filename</code>, <code>date_taken</code>, <code>random</code>, <code>ordering</code></td>
                                <td>Sortierung: Dateiname, EXIF-Datum, Zufall oder manuell im Backend.</td>
                            </tr>
                            <tr>
                                <td><code>row_height</code></td>
                                <td><code>1</code> (Sehr klein) bis <code>5</code> (Sehr groß)</td>
                                <td>Die Grundhöhe der Bilder im Justified-Layout. Standard: <code>3</code>.</td>
                            </tr>
                            <tr>
                                <td><code>lightbox</code></td>
                                <td><code>1</code> / <code>yes</code> oder <code>0</code> / <code>no</code></td>
                                <td>Ob die Bilder bei Klick im großen Vollbild (PhotoSwipe) geöffnet werden.</td>
                            </tr>
                            <tr>
                                <td><code>lightbox_effect</code></td>
                                <td><code>zoom</code>, <code>fade</code>, <code>slide</code>, <code>blossom</code>, <code>none</code></td>
                                <td>Der visuelle Übergang, wenn sich die Lightbox öffnet.</td>
                            </tr>
                            <tr>
                                <td><code>lightbox_duration</code></td>
                                <td>Zahl (z.B. <code>333</code> oder <code>800</code>)</td>
                                <td>Dauer der Lightbox-Animation in Millisekunden.</td>
                            </tr>
                            <tr>
                                <td><code>hover_effect</code></td>
                                <td><code>zoom</code>, <code>lift</code>, <code>focus</code>, <code>tilt</code>, <code>iris</code>, <code>flash</code>, <code>none</code></td>
                                <td>Der Effekt beim Darübergleiten mit der Maus (Hover).</td>
                            </tr>
                            <tr>
                                <td><code>captions</code></td>
                                <td><code>hover</code>, <code>below</code>, <code>none</code></td>
                                <td>Zeigt die Bildtitel/Beschreibungen beim Hovern oder unter dem Bild an.</td>
                            </tr>
                            <tr>
                                <td><code>image_format</code></td>
                                <td><code>jpg</code>, <code>webp</code></td>
                                <td>Format der generierten Vorschaubilder (WebP oder JPEG).</td>
                            </tr>
                            <tr>
                                <td><code>quality_jpg</code></td>
                                <td>Zahl (z.B. <code>82</code>)</td>
                                <td>Kompressionsqualität für JPEG-Thumbnails (10-100).</td>
                            </tr>
                            <tr>
                                <td><code>quality_webp</code></td>
                                <td>Zahl (z.B. <code>82</code>)</td>
                                <td>Kompressionsqualität für WebP-Thumbnails (10-100).</td>
                            </tr>
                            <tr>
                                <td><code>download</code></td>
                                <td><code>1</code> / <code>yes</code> oder <code>0</code> / <code>no</code></td>
                                <td>Blendet einen Download-Button in der Lightbox-Toolbar oben rechts ein.</td>
                            </tr>
                            <tr>
                                <td><code>social_share</code></td>
                                <td><code>1</code> / <code>yes</code> oder <code>0</code> / <code>no</code></td>
                                <td>Zeigt Buttons zum Teilen (WhatsApp, Facebook, etc.) in der Lightbox an.</td>
                            </tr>
                            <tr>
                                <td><code>watermark</code></td>
                                <td><code>1</code> / <code>yes</code> oder <code>0</code> / <code>no</code></td>
                                <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_WATERMARK_DESC'); ?></td>
                            </tr>
                            <tr>
                                <td><code>keyboard</code></td>
                                <td><code>1</code> / <code>yes</code> oder <code>0</code> / <code>no</code></td>
                                <td>Erlaubt Steuerung via Pfeiltasten und ESC in Lightbox / Slider.</td>
                            </tr>
                            <tr>
                                <td><code>class</code></td>
                                <td>Beliebige CSS Klasse (z.B. <code>mt-4</code>)</td>
                                <td>Hängt eine eigene CSS Klasse an den Haupt-Wrapper der Galerie.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-warning mb-0 mt-3">
                    <span class="icon-warning me-2"></span><?php echo Text::_('COM_WOWGALLERY_GUIDE_PRIORITY'); ?>
                </div>
            </div>
        </div>
    </div>
</div>


=== END OF FILE ===



--- FILE: admin/tmpl/dashboard/default.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

HTMLHelper::_('behavior.core');

$stats = $this->stats;
$failedJobs = $this->failedJobs;

function formatBytes($bytes) {
    if ($bytes === 0) return '0 B';
    $k = 1024;
    $sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

?>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h3><?php echo $stats->albums; ?></h3>
                <div><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_ALBUMS'); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?option=com_wowgallery&view=albums"><?php echo Text::_('JGLOBAL_VIEW_DETAILS'); ?></a>
                <div class="small text-white"><span class="icon-angle-right"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h3><?php echo $stats->images; ?></h3>
                <div><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_IMAGES'); ?></div>
                <small><?php echo formatBytes($stats->total_size); ?></small>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?option=com_wowgallery&view=images"><?php echo Text::_('JGLOBAL_VIEW_DETAILS'); ?></a>
                <div class="small text-white"><span class="icon-angle-right"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <h3><?php echo formatBytes($stats->cache_size); ?></h3>
                <div><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_CACHE'); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?option=com_wowgallery&task=albums.clearCache"><?php echo Text::_('COM_WOWGALLERY_CLEAR_CACHE'); ?></a>
                <div class="small text-white"><span class="icon-trash"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card <?php echo $stats->failed_jobs > 0 ? 'bg-danger' : 'bg-info'; ?> text-white mb-4">
            <div class="card-body">
                <h3><?php echo $stats->pending_jobs; ?> Pending</h3>
                <div><?php echo $stats->failed_jobs; ?> Failed</div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">Sync-Queue</span>
                <div class="small text-white"><span class="icon-loop"></span></div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($failedJobs)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h4 class="card-title mb-0"><span class="icon-warning"></span> Failed Sync Jobs</h4>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Job ID</th>
                            <th>Album</th>
                            <th>Filename</th>
                            <th>Error</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($failedJobs as $job): ?>
                            <tr>
                                <td>#<?php echo $job->id; ?></td>
                                <td><?php echo $this->escape($job->album_title); ?></td>
                                <td><code><?php echo $this->escape($job->filename); ?></code></td>
                                <td><span class="text-danger"><?php echo $this->escape($job->error_message); ?></span></td>
                                <td><?php echo HTMLHelper::_('date', $job->created_at, Text::_('DATE_FORMAT_LC2')); ?></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="Joomla.request({url:'index.php?option=com_wowgallery&task=albums.retryJob&id=<?php echo $job->id; ?>&<?php echo Joomla\CMS\Session\Session::getFormToken(); ?>=1', onSuccess: function() { location.reload(); }})">
                                        Retry
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: admin/tmpl/image/edit.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

$siteUrl = rtrim(Uri::root(), '/') . '/';

$factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
$fakeSettings = new \stdClass();
$fakeSettings->image_format = 'jpg';
$vm = $factory->createFromImage($this->item, $fakeSettings);

$thumbUrl = $vm->getPreviewUrl('m', 'jpg');
if (!preg_match('#^https?://#i', $thumbUrl)) {
    $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
}

// If it's a video, show the video player or poster
$isVideo = $vm->isVideo();
$posterUrl = '';
if ($isVideo) {
    $posterUrl = $vm->getPreviewUrl('xl', 'jpg');
    if (!preg_match('#^https?://#i', $posterUrl)) {
        $posterUrl = $siteUrl . ltrim($posterUrl, '/');
    }
}
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="item-form" class="form-validate">

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <?php echo $this->form->renderField('filename'); ?>
                    <?php echo $this->form->renderField('title'); ?>
                    <?php echo $this->form->renderField('description'); ?>
                </div>
            </div>
            
            <?php if ($isVideo): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <strong><?php echo Text::_('COM_WOWGALLERY_VIDEO_THUMBNAIL_SETTINGS'); ?></strong>
                </div>
                <div class="card-body">
                    <p class="text-muted"><?php echo Text::_('COM_WOWGALLERY_VIDEO_THUMBNAIL_INFO'); ?></p>
                    <?php echo $this->form->renderField('thumbnail_path'); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <strong><?php echo Text::_('COM_WOWGALLERY_IMAGE_PREVIEW'); ?></strong>
                </div>
                <div class="card-body text-center bg-light">
                    <?php if ($isVideo): ?>
                        <div class="ratio ratio-16x9">
                            <video src="<?php echo $siteUrl . ltrim($this->item->filename, '/'); ?>" controls poster="<?php echo $posterUrl; ?>"></video>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo $thumbUrl; ?>" alt="Preview" class="img-fluid img-thumbnail" style="max-height: 300px;" />
                    <?php endif; ?>
                    <div class="mt-2 text-muted small">
                        <?php echo $this->item->width; ?>x<?php echo $this->item->height; ?> px
                        | <?php echo round($this->item->filesize / 1024, 1); ?> KB
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php echo $this->form->renderField('published'); ?>
                    <?php echo $this->form->renderField('tags'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>


=== END OF FILE ===



--- FILE: admin/tmpl/images/default.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');
HTMLHelper::_('script', 'com_wowgallery/wowgallery-admin-sort.js', ['version' => 'auto', 'relative' => true]);

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
$saveOrder = $listOrder == 'a.ordering';
if ($saveOrder) {
    $saveOrderingUrl = 'index.php?option=com_wowgallery&task=images.saveOrderAjax&tmpl=component';
    HTMLHelper::_('sortablelist.sortable', 'imageList', 'adminForm', strtolower($listDirn), $saveOrderingUrl);
}

// Ensure the helper is loaded for thumbnail generation
Joomla\CMS\Loader::register('ITServiceHarpstedt\Component\WowGallery\Site\Service\ThumbnailService', JPATH_SITE . '/components/com_wowgallery/src/Service/ThumbnailService.php');
$siteUrl = rtrim(Uri::root(), '/') . '/';

$factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
$fakeSettings = new \stdClass();
$fakeSettings->image_format = 'jpg';
$viewModels = $factory->createFromImages($this->items ?? [], $fakeSettings);
$vmMap = [];
foreach ($viewModels as $vm) {
    $vmMap[$vm->getId()] = $vm;
}
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&view=images'); ?>" method="post" name="adminForm" id="adminForm">
    
    <?php echo LayoutHelper::render('joomla.searchtools.default', array('view' => $this)); ?>
    
    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info">
            <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
            <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
        </div>
    <?php else : ?>
        <table class="table table-striped" id="imageList">
            <thead>
                <tr>
                    <th width="1%" class="text-center">
                        <?php echo HTMLHelper::_('searchtools.sort', '', 'a.ordering', $listDirn, $listOrder, null, 'asc', 'JGRID_HEADING_ORDERING', 'icon-menu-2'); ?>
                    </th>
                    <th width="1%" class="text-center">
                        <?php echo HTMLHelper::_('grid.checkall'); ?>
                    </th>
                    <th width="1%" class="text-center">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.published', $listDirn, $listOrder); ?>
                    </th>
                    <th width="10%">Thumb</th>
                    <th width="30%">
                        <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_FIELD_TITLE', 'a.title', $listDirn, $listOrder); ?>
                    </th>
                    <th width="30%">
                        <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_ALBUM', 'a.album_id', $listDirn, $listOrder); ?>
                    </th>
                    <th width="10%">
                        <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_FIELD_FILESIZE', 'a.filesize', $listDirn, $listOrder); ?>
                    </th>
                    <th width="1%" class="text-nowrap d-none d-md-table-cell">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : 
                    $canChange = true; 
                    
                    $vm = $vmMap[$item->id] ?? null;
                    $thumbUrl = $vm ? $vm->getPreviewUrl('s', 'jpg') : '';
                    if (!preg_match('#^https?://#i', $thumbUrl)) {
                        $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
                    }
                ?>
                    <tr class="row<?php echo $i % 2; ?>" sortable-group-id="<?php echo $item->album_id; ?>" item-id="<?php echo $item->id; ?>">
                        <td class="text-center">
                            <?php
                            $iconClass = '';
                            if (!$saveOrder) {
                                $iconClass = ' inactive tip-top hasTooltip" title="' . HTMLHelper::tooltipText('JORDERINGDISABLED');
                            }
                            ?>
                            <span class="sortable-handler <?php echo $iconClass; ?>">
                                <span class="icon-menu" aria-hidden="true"></span>
                            </span>
                            <?php if ($saveOrder) : ?>
                                <input type="text" style="display:none;" name="order[]" size="5" value="<?php echo $item->ordering; ?>" class="width-20 text-area-order" />
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php echo HTMLHelper::_('grid.id', $i, $item->id); ?>
                        </td>
                        <td class="text-center">
                            <?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'images.', $canChange, 'cb'); ?>
                        </td>
                        <td>
                            <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=image.edit&id=' . $item->id); ?>">
                                <img src="<?php echo $thumbUrl; ?>" alt="Thumb" style="max-height: 50px; max-width: 50px; object-fit: cover;" />
                            </a>
                        </td>
                        <td>
                            <div class="name">
                                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=image.edit&id=' . $item->id); ?>">
                                    <?php echo $this->escape($item->title ?: $item->filename); ?>
                                </a>
                            </div>
                            <div class="small">
                                <?php echo $this->escape($item->filename); ?>
                            </div>
                        </td>
                        <td>
                            <?php echo $this->escape($item->album_title); ?>
                        </td>
                        <td>
                            <?php echo round($item->filesize / 1024, 1); ?> KB
                        </td>
                        <td class="d-none d-md-table-cell">
                            <?php echo $item->id; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php echo $this->pagination->getListFooter(); ?>
    <?php endif; ?>
    
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="boxchecked" value="0" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>


=== END OF FILE ===



--- FILE: admin/tmpl/import/default.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

HTMLHelper::_('behavior.core');
?>
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><span class="icon-upload"></span> <?php echo Text::_('COM_WOWGALLERY_IMPORT_JSON'); ?></h3>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>Achtung:</strong>
                    Beim Importieren eines Backups werden vorhandene Alben (Anhand ihres Verzeichnispfads) und Bilder (Anhand ihres Dateinamens) 
                    automatisch <strong>aktualisiert und überschrieben</strong>. Fehlende Datensätze werden neu angelegt. 
                    <br><br>
                    <strong>Passwörter:</strong> Passwörter von geschützten Alben werden aus Sicherheitsgründen nicht exportiert und können nicht wiederhergestellt werden. 
                    Sie müssen nach einem Import manuell im betroffenen Album neu gesetzt werden!
                    <br><br>
                    <strong>Erstellungsdaten (Timestamps):</strong> Timestamps (Erstellt/Modifiziert am) werden exakt aus dem Backup übernommen und nicht auf das aktuelle Datum gesetzt.
                </div>

                <form action="<?php echo Route::_('index.php?option=com_wowgallery&task=import.import'); ?>" method="post" enctype="multipart/form-data" id="import-form">
                    
                    <div class="mb-3 mt-4">
                        <label for="import_file" class="form-label">WowGallery JSON-Backup auswählen (max 10MB)</label>
                        <input class="form-control" type="file" id="import_file" name="import_file" accept=".json,application/json" required>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <span class="icon-upload"></span> Jetzt importieren
                        </button>
                        <a href="index.php?option=com_wowgallery&view=dashboard" class="btn btn-secondary">Abbrechen</a>
                    </div>

                    <input type="hidden" name="task" value="import.import" />
                    <?php echo HTMLHelper::_('form.token'); ?>
                </form>
            </div>
        </div>
    </div>
</div>


=== END OF FILE ===



--- FILE: admin/tmpl/tag/edit.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');
?>
<form action="<?php echo Route::_('index.php?option=com_wowgallery&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="tag-form" class="form-validate">

    <div class="row-fluid">
        <div class="span9">
            <?php echo $this->form->renderFieldset('details'); ?>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>


=== END OF FILE ===



--- FILE: admin/tmpl/tags/default.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Layout\LayoutHelper;

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>
<form action="<?php echo Route::_('index.php?option=com_wowgallery&view=tags'); ?>" method="post" name="adminForm" id="adminForm">
    <div id="j-sidebar-container" class="span2">
        <?php echo \Joomla\CMS\Helpers\JHtmlSidebar::render(); ?>
    </div>
    <div id="j-main-container" class="span10">
        
        <?php echo LayoutHelper::render('joomla.searchtools.default', array('view' => $this)); ?>

        <table class="table table-striped" id="tagList">
            <thead>
                <tr>
                    <th width="1%" class="center">
                        <?php echo HTMLHelper::_('grid.checkall'); ?>
                    </th>
                    <th width="1%" class="center">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.published', $listDirn, $listOrder); ?>
                    </th>
                    <th>
                        <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.title', $listDirn, $listOrder); ?>
                    </th>
                    <th width="1%" class="center">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) :
                    $canEdit = true;
                    $canChange = true;
                ?>
                    <tr class="row<?php echo $i % 2; ?>">
                        <td class="center">
                            <?php echo HTMLHelper::_('grid.id', $i, $item->id); ?>
                        </td>
                        <td class="center">
                            <?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'tags.', $canChange); ?>
                        </td>
                        <td>
                            <?php if ($canEdit) : ?>
                                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=tag.edit&id=' . $item->id); ?>">
                                    <?php echo $this->escape($item->title); ?>
                                </a>
                            <?php else : ?>
                                <?php echo $this->escape($item->title); ?>
                            <?php endif; ?>
                            <div class="small">
                                <?php echo Text::_('JFIELD_ALIAS_LABEL'); ?>: <?php echo $this->escape($item->alias); ?>
                            </div>
                        </td>
                        <td class="center">
                            <?php echo $item->id; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">
                        <?php echo $this->pagination->getListFooter(); ?>
                    </td>
                </tr>
            </tfoot>
        </table>

        <input type="hidden" name="task" value="" />
        <input type="hidden" name="boxchecked" value="0" />
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>


=== END OF FILE ===



--- FILE: media/css/photoswipe/photoswipe.css ---

/*! PhotoSwipe main CSS by Dmytro Semenov | photoswipe.com */

.pswp {
  --pswp-bg: #000;
  --pswp-placeholder-bg: #222;
  

  --pswp-root-z-index: 100000;
  
  --pswp-preloader-color: rgba(79, 79, 79, 0.4);
  --pswp-preloader-color-secondary: rgba(255, 255, 255, 0.9);
  
  /* defined via js:
  --pswp-transition-duration: 333ms; */
  
  --pswp-icon-color: #fff;
  --pswp-icon-color-secondary: #4f4f4f;
  --pswp-icon-stroke-color: #4f4f4f;
  --pswp-icon-stroke-width: 2px;

  --pswp-error-text-color: var(--pswp-icon-color);
}


/*
	Styles for basic PhotoSwipe (pswp) functionality (sliding area, open/close transitions)
*/

.pswp {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: var(--pswp-root-z-index);
	display: none;
	touch-action: none;
	outline: 0;
	opacity: 0.003;
	contain: layout style size;
	-webkit-tap-highlight-color: rgba(0, 0, 0, 0);
}

/* Prevents focus outline on the root element,
  (it may be focused initially) */
.pswp:focus {
  outline: 0;
}

.pswp * {
  box-sizing: border-box;
}

.pswp img {
  max-width: none;
}

.pswp--open {
	display: block;
}

.pswp,
.pswp__bg {
	transform: translateZ(0);
	will-change: opacity;
}

.pswp__bg {
  opacity: 0.005;
	background: var(--pswp-bg);
}

.pswp,
.pswp__scroll-wrap {
	overflow: hidden;
}

.pswp__scroll-wrap,
.pswp__bg,
.pswp__container,
.pswp__item,
.pswp__content,
.pswp__img,
.pswp__zoom-wrap {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
}

.pswp__img,
.pswp__zoom-wrap {
	width: auto;
	height: auto;
}

.pswp--click-to-zoom.pswp--zoom-allowed .pswp__img {
	cursor: -webkit-zoom-in;
	cursor: -moz-zoom-in;
	cursor: zoom-in;
}

.pswp--click-to-zoom.pswp--zoomed-in .pswp__img {
	cursor: move;
	cursor: -webkit-grab;
	cursor: -moz-grab;
	cursor: grab;
}

.pswp--click-to-zoom.pswp--zoomed-in .pswp__img:active {
  cursor: -webkit-grabbing;
  cursor: -moz-grabbing;
  cursor: grabbing;
}

/* :active to override grabbing cursor */
.pswp--no-mouse-drag.pswp--zoomed-in .pswp__img,
.pswp--no-mouse-drag.pswp--zoomed-in .pswp__img:active,
.pswp__img {
	cursor: -webkit-zoom-out;
	cursor: -moz-zoom-out;
	cursor: zoom-out;
}


/* Prevent selection and tap highlights */
.pswp__container,
.pswp__img,
.pswp__button,
.pswp__counter {
	-webkit-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
	user-select: none;
}

.pswp__item {
	/* z-index for fade transition */
	z-index: 1;
	overflow: hidden;
}

.pswp__hidden {
	display: none !important;
}

/* Allow to click through pswp__content element, but not its children */
.pswp__content {
  pointer-events: none;
}
.pswp__content > * {
  pointer-events: auto;
}


/*

  PhotoSwipe UI

*/

/*
	Error message appears when image is not loaded
	(JS option errorMsg controls markup)
*/
.pswp__error-msg-container {
  display: grid;
}
.pswp__error-msg {
	margin: auto;
	font-size: 1em;
	line-height: 1;
	color: var(--pswp-error-text-color);
}

/*
class pswp__hide-on-close is applied to elements that
should hide (for example fade out) when PhotoSwipe is closed
and show (for example fade in) when PhotoSwipe is opened
 */
.pswp .pswp__hide-on-close {
	opacity: 0.005;
	will-change: opacity;
	transition: opacity var(--pswp-transition-duration) cubic-bezier(0.4, 0, 0.22, 1);
	z-index: 10; /* always overlap slide content */
	pointer-events: none; /* hidden elements should not be clickable */
}

/* class pswp--ui-visible is added when opening or closing transition starts */
.pswp--ui-visible .pswp__hide-on-close {
	opacity: 1;
	pointer-events: auto;
}

/* <button> styles, including css reset */
.pswp__button {
	position: relative;
	display: block;
	width: 50px;
	height: 60px;
	padding: 0;
	margin: 0;
	overflow: hidden;
	cursor: pointer;
	background: none;
	border: 0;
	box-shadow: none;
	opacity: 0.85;
	-webkit-appearance: none;
	-webkit-touch-callout: none;
}

.pswp__button:hover,
.pswp__button:active,
.pswp__button:focus {
  transition: none;
  padding: 0;
  background: none;
  border: 0;
  box-shadow: none;
  opacity: 1;
}

.pswp__button:disabled {
  opacity: 0.3;
  cursor: auto;
}

.pswp__icn {
  fill: var(--pswp-icon-color);
  color: var(--pswp-icon-color-secondary);
}

.pswp__icn {
  position: absolute;
  top: 14px;
  left: 9px;
  width: 32px;
  height: 32px;
  overflow: hidden;
  pointer-events: none;
}

.pswp__icn-shadow {
  stroke: var(--pswp-icon-stroke-color);
  stroke-width: var(--pswp-icon-stroke-width);
  fill: none;
}

.pswp__icn:focus {
	outline: 0;
}

/*
	div element that matches size of large image,
	large image loads on top of it,
	used when msrc is not provided
*/
div.pswp__img--placeholder,
.pswp__img--with-bg {
	background: var(--pswp-placeholder-bg);
}

.pswp__top-bar {
	position: absolute;
	left: 0;
	top: 0;
	width: 100%;
	height: 60px;
	display: flex;
  flex-direction: row;
  justify-content: flex-end;
	z-index: 10;

	/* allow events to pass through top bar itself */
	pointer-events: none !important;
}
.pswp__top-bar > * {
  pointer-events: auto;
  /* this makes transition significantly more smooth,
     even though inner elements are not animated */
  will-change: opacity;
}


/*

  Close button

*/
.pswp__button--close {
  margin-right: 6px;
}


/*

  Arrow buttons

*/
.pswp__button--arrow {
  position: absolute;
  top: 0;
  width: 75px;
  height: 100px;
  top: 50%;
  margin-top: -50px;
}

.pswp__button--arrow:disabled {
  display: none;
  cursor: default;
}

.pswp__button--arrow .pswp__icn {
  top: 50%;
  margin-top: -30px;
  width: 60px;
  height: 60px;
  background: none;
  border-radius: 0;
}

.pswp--one-slide .pswp__button--arrow {
  display: none;
}

/* hide arrows on touch screens */
.pswp--touch .pswp__button--arrow {
  visibility: hidden;
}

/* show arrows only after mouse was used */
.pswp--has_mouse .pswp__button--arrow {
  visibility: visible;
}

.pswp__button--arrow--prev {
  right: auto;
  left: 0px;
}

.pswp__button--arrow--next {
  right: 0px;
}
.pswp__button--arrow--next .pswp__icn {
  left: auto;
  right: 14px;
  /* flip horizontally */
  transform: scale(-1, 1);
}

/*

  Zoom button

*/
.pswp__button--zoom {
  display: none;
}

.pswp--zoom-allowed .pswp__button--zoom {
  display: block;
}

/* "+" => "-" */
.pswp--zoomed-in .pswp__zoom-icn-bar-v {
  display: none;
}


/*

  Loading indicator

*/
.pswp__preloader {
  position: relative;
  overflow: hidden;
  width: 50px;
  height: 60px;
  margin-right: auto;
}

.pswp__preloader .pswp__icn {
  opacity: 0;
  transition: opacity 0.2s linear;
  animation: pswp-clockwise 600ms linear infinite;
}

.pswp__preloader--active .pswp__icn {
  opacity: 0.85;
}

@keyframes pswp-clockwise {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}


/*

  "1 of 10" counter

*/
.pswp__counter {
  height: 30px;
  margin-top: 15px;
  margin-inline-start: 20px;
  font-size: 14px;
  line-height: 30px;
  color: var(--pswp-icon-color);
  text-shadow: 1px 1px 3px var(--pswp-icon-color-secondary);
  opacity: 0.85;
}

.pswp--one-slide .pswp__counter {
  display: none;
}


=== END OF FILE ===



--- FILE: media/css/wowgallery.css ---

/**
 * WowGallery – Complete CSS for all 4 layout modes.
 *
 * @copyright
 * Patrick Manneck · IT-Service-Harpstedt
 * Celler Ring 5, 27243 Harpstedt, Deutschland
 */

/* ==========================================================================
   1. CSS Custom Properties (Design Tokens)
   ========================================================================== */

:root {
    --wowgallery-gap: 6px;
    --wowgallery-radius: 4px;
    --wowgallery-caption-below-color: #333333;
    --wowgallery-columns: 3;
    --wowgallery-transition: 0.3s ease;
    --wowgallery-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    --wowgallery-shadow-hover: 0 8px 24px rgba(0, 0, 0, 0.25);
    --wowgallery-caption-bg: rgba(0, 0, 0, 0.65);
    --wowgallery-caption-color: #fff;
    --wowgallery-skeleton-base: #e0e0e0;
    --wowgallery-skeleton-shine: #f5f5f5;
    --wowgallery-btn-bg: #333;
    --wowgallery-btn-color: #fff;
    --wowgallery-btn-hover-bg: #555;
    --wowgallery-slider-height: 480px;
    --wowgallery-dot-size: 10px;
    --wowgallery-dot-color: rgba(255, 255, 255, 0.5);
    --wowgallery-dot-active: #fff;
}

/* ==========================================================================
   2. Base / Shared Styles
   ========================================================================== */

.wowgallery {
    position: relative;
    width: 100%;
    margin: 1.5rem 0;
    line-height: 1.4;
}

.wowgallery *,
.wowgallery *::before,
.wowgallery *::after {
    box-sizing: border-box;
}

.wowgallery-items {
    margin: 0;
    padding: 0;
}

.wowgallery-item {
    position: relative;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: var(--wowgallery-radius);
    background: var(--wowgallery-skeleton-base);
}

.wowgallery-item.wowgallery-overflow-visible {
    overflow: visible;
}

.wowgallery-link {
    display: block;
    text-decoration: none;
    color: inherit;
    outline-offset: 2px;
    width: 100%;
    height: 100%;
    flex: 1 1 auto;
}

.wowgallery-link:focus-visible {
    outline: 2px solid #4a90d9;
    outline-offset: 2px;
    border-radius: var(--wowgallery-radius);
}

/* ==========================================================================
   2.1 Hover Effects
   ========================================================================== */

/* Base transition for images */
.wowgallery-img {
    display: block;
    max-width: 100%;
    height: auto;
    transition: transform var(--wowgallery-transition), opacity var(--wowgallery-transition), filter var(--wowgallery-transition);
}

.wowgallery-img-cover {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.wowgallery-img-natural {
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* ==========================================================================
   2. Hover Effects (Desktop / Fine Pointer Only)
   ========================================================================== */

@media (hover: hover) and (pointer: fine) {
    /* Common item hover */
    .wowgallery-item:hover {
        box-shadow: var(--wowgallery-shadow-hover);
        z-index: 1;
    }

    /* 1. Zoom (Default) */
    .wowgallery-hover-zoom .wowgallery-img {
        /* Base is normal */
    }
    .wowgallery-item:hover .wowgallery-hover-zoom .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-zoom .wowgallery-img {
        transform: scale(1.05);
    }

    /* 2. Grayscale to Color */
    .wowgallery-hover-grayscale .wowgallery-img {
        filter: grayscale(100%);
    }
    .wowgallery-item:hover .wowgallery-hover-grayscale .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-grayscale .wowgallery-img {
        filter: grayscale(0%);
        transform: scale(1.02);
    }

    /* 3. Blur to Sharp */
    .wowgallery-hover-blur .wowgallery-img {
        filter: blur(4px);
        transform: scale(1.05); /* Prevents blurred edges from showing background */
    }
    .wowgallery-item:hover .wowgallery-hover-blur .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-blur .wowgallery-img {
        filter: blur(0px);
        transform: scale(1);
    }

    /* 4. Lift (Bild anheben) */
    .wowgallery-hover-lift .wowgallery-img {
        transform: translateY(0);
    }
    .wowgallery-item:hover .wowgallery-hover-lift .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-lift .wowgallery-img {
        transform: translateY(-8px);
    }

    /* 5. Focus (Andere abdunkeln) */
    @supports selector(:has(*)) {
        .wowgallery-items:has(.wowgallery-item:hover) .wowgallery-hover-focus .wowgallery-img {
            opacity: 0.5;
            transform: scale(0.98);
        }
        .wowgallery-items:has(.wowgallery-item:hover) .wowgallery-item:hover .wowgallery-hover-focus .wowgallery-img,
        .wowgallery-link:focus-visible .wowgallery-hover-focus .wowgallery-img {
            opacity: 1;
            transform: scale(1.05);
        }
    }

    /* 6. 3D Tilt (Kipp-Effekt) */
    .wowgallery-item.wowgallery-hover-tilt-item {
        transform: perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1);
        transform-style: preserve-3d;
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.5s ease, z-index 0s 0.5s;
        z-index: 1;
        will-change: transform;
    }
    .wowgallery-item.wowgallery-hover-tilt-item:hover,
    .wowgallery-item.wowgallery-hover-tilt-item:focus-within {
        transform: perspective(1000px) rotateX(14deg) rotateY(-10deg) scale(1.12);
        box-shadow: -15px 25px 40px rgba(0,0,0,0.4);
        z-index: 50;
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.5s ease, z-index 0s 0s;
    }
    .wowgallery-hover-tilt .wowgallery-img {
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .wowgallery-item:hover .wowgallery-hover-tilt .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-tilt .wowgallery-img {
        transform: scale(1.05);
    }

    /* 7. Iris (Spotlight / Circle Reveal) */
    .wowgallery-hover-iris .wowgallery-img {
        filter: brightness(0.7) blur(1px);
        clip-path: circle(120% at 50% 50%);
        transition: clip-path 0.5s ease, filter 0.4s ease;
    }
    .wowgallery-item:hover .wowgallery-hover-iris .wowgallery-img,
    .wowgallery-link:focus-visible .wowgallery-hover-iris .wowgallery-img {
        filter: brightness(1) blur(0px);
        clip-path: circle(150% at 50% 50%);
    }
    .wowgallery-hover-iris::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        box-shadow: inset 0 0 0 0 rgba(0,0,0,0);
        border-radius: 50%;
        transform: scale(3);
        pointer-events: none;
        transition: box-shadow 0.4s ease;
    }
    .wowgallery-item:hover .wowgallery-hover-iris::after {
        box-shadow: inset 0 0 0 20px rgba(0,0,0,0);
    }

    /* 8. Flash (Glanz-Effekt) */
    .wowgallery-hover-flash {
        position: relative;
    }
    .wowgallery-hover-flash::before {
        content: '';
        position: absolute;
        top: 0;
        left: -150%;
        width: 50%;
        height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
        transform: skewX(-25deg);
        z-index: 3;
        pointer-events: none;
    }
    .wowgallery-item:hover .wowgallery-hover-flash::before,
    .wowgallery-link:focus-visible .wowgallery-hover-flash::before {
        animation: wowgallery-flash-anim 0.6s ease-in-out;
    }
    @keyframes wowgallery-flash-anim {
        0% { left: -150%; }
        100% { left: 150%; }
    }
}

.wowgallery-thumb-wrapper {
    position: relative;
    overflow: hidden;
    background: var(--wowgallery-skeleton-base);
    flex-grow: 1;
    width: 100%;
    height: 100%;
}

/* Screen-reader only text */
.wowgallery-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* ==========================================================================
   3. Captions
   ========================================================================== */

/* Overlay caption (shown on hover) */
.wowgallery-caption-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 0.75rem 1rem;
    background: var(--wowgallery-caption-bg);
    color: var(--wowgallery-caption-color);
    transform: translateY(100%);
    transition: transform var(--wowgallery-transition);
    pointer-events: none;
    z-index: 2;
}

.wowgallery-item:hover .wowgallery-caption-overlay,
.wowgallery-link:focus-visible .wowgallery-caption-overlay {
    transform: translateY(0);
}

.wowgallery-caption-below {
    display: block;
    padding: 0.5rem 0.75rem;
    background: transparent;
    color: var(--wowgallery-caption-below-color, inherit);
    font-size: 0.875rem;
}

.wowgallery-caption-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.15rem;
    text-shadow: 0 1px 3px rgba(0,0,0,0.8);
}

.wowgallery-caption-desc {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 0.8rem;
    opacity: 0.85;
}

/* ==========================================================================
   4. Grid Layout
   ========================================================================== */

.wowgallery-grid .wowgallery-grid-items {
    display: grid;
    grid-template-columns: repeat(var(--wowgallery-columns, 3), 1fr);
    gap: var(--wowgallery-gap);
}

.wowgallery-item-grid {
    transition: box-shadow var(--wowgallery-transition), transform var(--wowgallery-transition);
}

.wowgallery-item-grid .wowgallery-thumb-wrapper {
    aspect-ratio: 1 / 1;
}

.wowgallery-link-grid {
    display: block;
}

/* ==========================================================================
   5. Justified Layout
   ========================================================================== */

.wowgallery-justified .wowgallery-items {
    display: flex;
    flex-wrap: wrap;
    gap: var(--wowgallery-gap);
}

.wowgallery-item-justified {
    flex-grow: var(--wowgallery-ratio, 1.5);
    flex-shrink: 1;
    flex-basis: calc(var(--wowgallery-row-height, 280px) * var(--wowgallery-ratio, 1.5));
    height: auto;
    transition: box-shadow var(--wowgallery-transition);
}

.wowgallery-item-justified .wowgallery-thumb-wrapper {
    height: auto;
    aspect-ratio: var(--wowgallery-ratio, 1.5);
}

.wowgallery-item-justified .wowgallery-link {
    display: block;
}

.wowgallery-item-justified .wowgallery-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Last row: prevent items from stretching too wide */
.wowgallery-justified .wowgallery-items::after {
    content: '';
    flex-grow: 9999;
}

/* ==========================================================================
   6. Masonry Layout
   ========================================================================== */

.wowgallery-masonry .wowgallery-masonry-items {
    column-count: var(--wowgallery-columns, 3);
    column-gap: var(--wowgallery-gap);
}

.wowgallery-item-masonry {
    display: inline-block;
    width: 100%;
    margin-bottom: var(--wowgallery-gap);
    break-inside: avoid;
    transition: box-shadow var(--wowgallery-transition);
}

.wowgallery-item-masonry .wowgallery-img {
    width: 100%;
    height: auto;
    display: block;
}

/* ==========================================================================
   7. Slider Layout
   ========================================================================== */

.wowgallery-slider {
    position: relative;
    overflow: hidden;
}

.wowgallery-slider-track {
    display: flex;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    gap: var(--wowgallery-gap);
    height: var(--wowgallery-slider-height);
    scrollbar-width: none; /* Firefox */
}

.wowgallery-slider-track::-webkit-scrollbar {
    display: none; /* Chrome / Safari */
}

.wowgallery-item-slider {
    flex: 0 0 auto;
    scroll-snap-align: center;
    width: auto;
    height: auto;
    background: transparent;
}
.wowgallery-item-slider .wowgallery-thumb-wrapper {
    height: 100%;
}

.wowgallery-item-slider .wowgallery-link {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}

.wowgallery-img-slider {
    max-height: 100%;
    width: auto;
    object-fit: contain;
}

/* Navigation arrows */
.wowgallery-slider-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: background var(--wowgallery-transition), opacity var(--wowgallery-transition);
    opacity: 0;
    padding: 0;
}

.wowgallery-slider:hover .wowgallery-slider-nav,
.wowgallery-slider-nav:focus-visible {
    opacity: 1;
}

.wowgallery-slider-nav:hover {
    background: rgba(0, 0, 0, 0.75);
}

.wowgallery-slider-prev {
    left: 12px;
}

.wowgallery-slider-next {
    right: 12px;
}

/* Dot indicators */
.wowgallery-slider-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    padding: 12px 0;
}

.wowgallery-slider-dot {
    width: var(--wowgallery-dot-size);
    height: var(--wowgallery-dot-size);
    border-radius: 50%;
    border: none;
    background: var(--wowgallery-dot-color);
    cursor: pointer;
    transition: background var(--wowgallery-transition), transform var(--wowgallery-transition);
    padding: 0;
}

.wowgallery-slider-dot:hover,
.wowgallery-slider-dot.is-active {
    background: var(--wowgallery-dot-active);
    transform: scale(1.3);
}

/* ==========================================================================
   8. Load More Button
   ========================================================================== */

.wowgallery-loadmore {
    display: flex;
    justify-content: center;
    padding: 1.5rem 0;
}

.wowgallery-loadmore-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 2rem;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--wowgallery-btn-color);
    background: var(--wowgallery-btn-bg);
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background var(--wowgallery-transition), transform 0.15s ease;
}

.wowgallery-loadmore-btn:hover {
    background: var(--wowgallery-btn-hover-bg);
    transform: translateY(-1px);
}

.wowgallery-loadmore-btn:active {
    transform: translateY(0);
}

.wowgallery-loadmore-btn:disabled {
    opacity: 0.5;
    cursor: default;
    transform: none;
}

/* ==========================================================================
   9. Loading Skeleton Animation
   ========================================================================== */

.wowgallery-skeleton {
    position: relative;
    overflow: hidden;
    background: var(--wowgallery-skeleton-base);
}

.wowgallery-skeleton::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent 0%,
        var(--wowgallery-skeleton-shine) 50%,
        transparent 100%
    );
    animation: wowgallery-skeleton-shine 1.5s ease-in-out infinite;
}

@keyframes wowgallery-skeleton-shine {
    0% {
        left: -100%;
    }
    100% {
        left: 100%;
    }
}

/* Stop skeleton animation when image is loaded */
@supports selector(:has(*)) {
    .wowgallery-skeleton:has(.wowgallery-loaded)::after {
        display: none;
        animation: none;
    }
}

/* Image loading state */
.wowgallery-img[data-wowgallery-loading="true"] {
    opacity: 0;
}

.wowgallery-img.wowgallery-loaded {
    opacity: 1;
    animation: wowgallery-fade-in 0.3s ease;
}

@keyframes wowgallery-fade-in {
    from { opacity: 0; }
    to   { opacity: 1; }
}

/* Empty state */
.wowgallery-empty {
    padding: 3rem 1.5rem;
    text-align: center;
    color: #666;
    font-size: 1rem;
}

.wowgallery-error {
    padding: 2rem 1.5rem;
    text-align: center;
    color: #b00;
    background: #fff0f0;
    border: 1px solid #fcc;
    border-radius: var(--wowgallery-radius);
}

/* ==========================================================================
   10. Responsive Breakpoints
   ========================================================================== */

/* Tablets */
@media (max-width: 1024px) {
    .wowgallery-grid .wowgallery-grid-items {
        grid-template-columns: repeat(var(--wowgallery-cols-tablet, 2), 1fr);
    }

    .wowgallery-masonry .wowgallery-masonry-items {
        column-count: var(--wowgallery-cols-tablet, 2);
    }

    :root {
        --wowgallery-slider-height: 380px;
    }
}

/* Mobile landscape */
@media (max-width: 768px) {
    .wowgallery-grid .wowgallery-grid-items {
        grid-template-columns: repeat(var(--wowgallery-cols-mobile, 1), 1fr);
    }

    .wowgallery-masonry .wowgallery-masonry-items {
        column-count: var(--wowgallery-cols-mobile, 1);
    }

    .wowgallery-item-justified {
        min-width: 120px;
    }
    .wowgallery-item-justified .wowgallery-thumb-wrapper {
        /* Mobile height is handled naturally by aspect-ratio, we just ensure it doesn't get ridiculously small */
        min-height: 120px;
    }

    :root {
        --wowgallery-slider-height: 300px;
        --wowgallery-gap: 4px;
    }

    .wowgallery-slider-nav {
        width: 36px;
        height: 36px;
    }

    .wowgallery-slider-nav svg {
        width: 24px;
        height: 24px;
    }
}

/* Mobile portrait */
@media (max-width: 480px) {
    .wowgallery-grid .wowgallery-grid-items {
        grid-template-columns: repeat(var(--wowgallery-cols-mobile, 1), 1fr);
    }

    .wowgallery-masonry .wowgallery-masonry-items {
        column-count: var(--wowgallery-cols-mobile, 1);
    }

    .wowgallery-item-justified {
        min-width: 100%;
    }
    .wowgallery-item-justified .wowgallery-thumb-wrapper {
        /* Full width on small screens, height based on aspect ratio */
        min-height: auto;
    }

    :root {
        --wowgallery-slider-height: 240px;
        --wowgallery-gap: 3px;
    }

    .wowgallery-caption-title {
        font-size: 0.8rem;
    }

    .wowgallery-caption-desc {
        font-size: 0.7rem;
    }

    .wowgallery-loadmore-btn {
        width: 100%;
        justify-content: center;
    }
}

/* ==========================================================================
   11. Dark Mode Support
   ========================================================================== */

@media (prefers-color-scheme: dark) {
    :root {
        --wowgallery-skeleton-base: #2a2a2a;
        --wowgallery-skeleton-shine: #3a3a3a;
        --wowgallery-caption-bg: rgba(0, 0, 0, 0.8);
        --wowgallery-btn-bg: #555;
        --wowgallery-btn-hover-bg: #777;
        --wowgallery-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        --wowgallery-shadow-hover: 0 8px 24px rgba(0, 0, 0, 0.5);
        --wowgallery-dot-color: rgba(255, 255, 255, 0.3);
        --wowgallery-caption-below-color: #ddd;
    }

    .wowgallery-empty {
        color: #999;
    }

    .wowgallery-error {
        background: #2a0a0a;
        border-color: #660000;
        color: #ff6666;
    }
}

/* ==========================================================================
   12. Print Styles
   ========================================================================== */

@media print {
    .wowgallery-slider-nav,
    .wowgallery-slider-dots,
    .wowgallery-loadmore {
        display: none !important;
    }

    .wowgallery-item {
        break-inside: avoid;
        page-break-inside: avoid;
        box-shadow: none !important;
    }

    .wowgallery-caption-overlay {
        position: static;
        transform: none;
        background: transparent;
        color: #000;
    }
}

/* ==========================================================================
   13. Accessibility & Motion
   ========================================================================== */

@media (prefers-reduced-motion: reduce) {
    :root {
        --wowgallery-transition: 0s !important;
    }
    
    .wowgallery *,
    .wowgallery *::before,
    .wowgallery *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
    
    .wowgallery-skeleton::after {
        animation: none !important;
    }
    
    .wowgallery-item.wowgallery-hover-tilt-item {
        transition: none !important;
    }
    
    .wowgallery-item.wowgallery-hover-tilt-item:hover,
    .wowgallery-item.wowgallery-hover-tilt-item:focus-within {
        transform: none !important;
        box-shadow: none !important;
    }
}

/* ==========================================================================
   PhotoSwipe Lightbox Customizations
   ========================================================================== */

/* ==========================================================================
   PhotoSwipe Customizations (Custom Buttons UI)
   ========================================================================== */

.pswp {
    --pswp-scale: 1;
}

/* Slide Effect Custom Animation */
.wowgallery-pswp-effect-slide .pswp__scroll-wrap,
.wowgallery-pswp-effect-slide .pswp__top-bar {
    transform: translateY(100vh);
    transition: transform var(--pswp-transition-duration, 333ms) cubic-bezier(0.4, 0, 0.22, 1);
}
.wowgallery-pswp-effect-slide.pswp--ui-visible .pswp__scroll-wrap,
.wowgallery-pswp-effect-slide.pswp--ui-visible .pswp__top-bar {
    transform: translateY(0);
}

/* Blossom Effect Custom Animation */
.wowgallery-pswp-effect-blossom .pswp__bg {
    transform: scale(0);
    border-radius: 50%;
    transition: transform var(--pswp-transition-duration, 333ms) cubic-bezier(0.4, 0, 0.22, 1), border-radius var(--pswp-transition-duration, 333ms) cubic-bezier(0.4, 0, 0.22, 1), opacity var(--pswp-transition-duration, 333ms) ease;
}
.wowgallery-pswp-effect-blossom.pswp--ui-visible .pswp__bg {
    transform: scale(1);
    border-radius: 0;
}
.wowgallery-pswp-effect-blossom .pswp__scroll-wrap,
.wowgallery-pswp-effect-blossom .pswp__top-bar {
    transform: scale(0);
    opacity: 0;
    transition: transform var(--pswp-transition-duration, 333ms) cubic-bezier(0.4, 0, 0.22, 1), opacity var(--pswp-transition-duration, 333ms) ease;
}
.wowgallery-pswp-effect-blossom.pswp--ui-visible .pswp__scroll-wrap,
.wowgallery-pswp-effect-blossom.pswp--ui-visible .pswp__top-bar {
    transform: scale(1);
    opacity: 1;
}

.pswp__img {
    border-radius: calc(var(--wowgallery-radius, 4px) / var(--pswp-scale)) !important;
    box-shadow: calc(0px / var(--pswp-scale)) calc(8px / var(--pswp-scale)) calc(20px / var(--pswp-scale)) rgba(0,0,0,0.15) !important;
}

.pswp__button--download-button,
.pswp__button--share-whatsapp,
.pswp__button--share-facebook,
.pswp__button--share-twitter {
    background: transparent !important;
    color: #fff !important;
    width: 60px !important;
    height: 60px !important;
    margin: 0 !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
    opacity: 0.85 !important;
    border: none !important;
}

.pswp__button--download-button:hover,
.pswp__button--share-whatsapp:hover,
.pswp__button--share-facebook:hover,
.pswp__button--share-twitter:hover {
    opacity: 1 !important;
    background: transparent !important;
}

/* ==========================================================================
   14. Video Play Overlay
   ========================================================================== */

.wowgallery-play-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 64px;
    height: 64px;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    z-index: 5;
    transition: background 0.3s ease, transform 0.3s ease;
}

.wowgallery-item:hover .wowgallery-play-overlay {
    background: rgba(0, 0, 0, 0.8);
    transform: translate(-50%, -50%) scale(1.1);
}

.wowgallery-play-overlay::after {
    content: '';
    display: block;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 12px 0 12px 20px;
    border-color: transparent transparent transparent #ffffff;
    margin-left: 6px;
}


=== END OF FILE ===



--- FILE: media/js/photoswipe/photoswipe-lightbox.esm.min.js ---

/*!
  * PhotoSwipe Lightbox 5.4.3 - https://photoswipe.com
  * (c) 2023 Dmytro Semenov
  */
function t(t,i,s){const h=document.createElement(i);return t&&(h.className=t),s&&s.appendChild(h),h}function i(t,i,s){t.style.width="number"==typeof i?`${i}px`:i,t.style.height="number"==typeof s?`${s}px`:s}const s="idle",h="loading",e="loaded",n="error";function o(t,i,s=document){let h=[];if(t instanceof Element)h=[t];else if(t instanceof NodeList||Array.isArray(t))h=Array.from(t);else{const e="string"==typeof t?t:i;e&&(h=Array.from(s.querySelectorAll(e)))}return h}function r(){return!(!navigator.vendor||!navigator.vendor.match(/apple/i))}class l{constructor(t,i){this.type=t,this.defaultPrevented=!1,i&&Object.assign(this,i)}preventDefault(){this.defaultPrevented=!0}}class a{constructor(i,s){if(this.element=t("pswp__img pswp__img--placeholder",i?"img":"div",s),i){const t=this.element;t.decoding="async",t.alt="",t.src=i,t.setAttribute("role","presentation")}this.element.setAttribute("aria-hidden","true")}setDisplayedSize(t,s){this.element&&("IMG"===this.element.tagName?(i(this.element,250,"auto"),this.element.style.transformOrigin="0 0",this.element.style.transform=function(t,i,s){let h=`translate3d(${t}px,${i||0}px,0)`;return void 0!==s&&(h+=` scale3d(${s},${s},1)`),h}(0,0,t/250)):i(this.element,t,s))}destroy(){var t;null!==(t=this.element)&&void 0!==t&&t.parentNode&&this.element.remove(),this.element=null}}class d{constructor(t,i,h){this.instance=i,this.data=t,this.index=h,this.element=void 0,this.placeholder=void 0,this.slide=void 0,this.displayedImageWidth=0,this.displayedImageHeight=0,this.width=Number(this.data.w)||Number(this.data.width)||0,this.height=Number(this.data.h)||Number(this.data.height)||0,this.isAttached=!1,this.hasSlide=!1,this.isDecoding=!1,this.state=s,this.data.type?this.type=this.data.type:this.data.src?this.type="image":this.type="html",this.instance.dispatch("contentInit",{content:this})}removePlaceholder(){this.placeholder&&!this.keepPlaceholder()&&setTimeout((()=>{this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0)}),1e3)}load(i,s){if(this.slide&&this.usePlaceholder())if(this.placeholder){const t=this.placeholder.element;t&&!t.parentElement&&this.slide.container.prepend(t)}else{const t=this.instance.applyFilters("placeholderSrc",!(!this.data.msrc||!this.slide.isFirstSlide)&&this.data.msrc,this);this.placeholder=new a(t,this.slide.container)}this.element&&!s||this.instance.dispatch("contentLoad",{content:this,isLazy:i}).defaultPrevented||(this.isImageContent()?(this.element=t("pswp__img","img"),this.displayedImageWidth&&this.loadImage(i)):(this.element=t("pswp__content","div"),this.element.innerHTML=this.data.html||""),s&&this.slide&&this.slide.updateContentSize(!0))}loadImage(t){var i,s;if(!this.isImageContent()||!this.element||this.instance.dispatch("contentLoadImage",{content:this,isLazy:t}).defaultPrevented)return;const e=this.element;this.updateSrcsetSizes(),this.data.srcset&&(e.srcset=this.data.srcset),e.src=null!==(i=this.data.src)&&void 0!==i?i:"",e.alt=null!==(s=this.data.alt)&&void 0!==s?s:"",this.state=h,e.complete?this.onLoaded():(e.onload=()=>{this.onLoaded()},e.onerror=()=>{this.onError()})}setSlide(t){this.slide=t,this.hasSlide=!0,this.instance=t.pswp}onLoaded(){this.state=e,this.slide&&this.element&&(this.instance.dispatch("loadComplete",{slide:this.slide,content:this}),this.slide.isActive&&this.slide.heavyAppended&&!this.element.parentNode&&(this.append(),this.slide.updateContentSize(!0)),this.state!==e&&this.state!==n||this.removePlaceholder())}onError(){this.state=n,this.slide&&(this.displayError(),this.instance.dispatch("loadComplete",{slide:this.slide,isError:!0,content:this}),this.instance.dispatch("loadError",{slide:this.slide,content:this}))}isLoading(){return this.instance.applyFilters("isContentLoading",this.state===h,this)}isError(){return this.state===n}isImageContent(){return"image"===this.type}setDisplayedSize(t,s){if(this.element&&(this.placeholder&&this.placeholder.setDisplayedSize(t,s),!this.instance.dispatch("contentResize",{content:this,width:t,height:s}).defaultPrevented&&(i(this.element,t,s),this.isImageContent()&&!this.isError()))){const i=!this.displayedImageWidth&&t;this.displayedImageWidth=t,this.displayedImageHeight=s,i?this.loadImage(!1):this.updateSrcsetSizes(),this.slide&&this.instance.dispatch("imageSizeChange",{slide:this.slide,width:t,height:s,content:this})}}isZoomable(){return this.instance.applyFilters("isContentZoomable",this.isImageContent()&&this.state!==n,this)}updateSrcsetSizes(){if(!this.isImageContent()||!this.element||!this.data.srcset)return;const t=this.element,i=this.instance.applyFilters("srcsetSizesWidth",this.displayedImageWidth,this);(!t.dataset.largestUsedSize||i>parseInt(t.dataset.largestUsedSize,10))&&(t.sizes=i+"px",t.dataset.largestUsedSize=String(i))}usePlaceholder(){return this.instance.applyFilters("useContentPlaceholder",this.isImageContent(),this)}lazyLoad(){this.instance.dispatch("contentLazyLoad",{content:this}).defaultPrevented||this.load(!0)}keepPlaceholder(){return this.instance.applyFilters("isKeepingPlaceholder",this.isLoading(),this)}destroy(){this.hasSlide=!1,this.slide=void 0,this.instance.dispatch("contentDestroy",{content:this}).defaultPrevented||(this.remove(),this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0),this.isImageContent()&&this.element&&(this.element.onload=null,this.element.onerror=null,this.element=void 0))}displayError(){if(this.slide){var i,s;let h=t("pswp__error-msg","div");h.innerText=null!==(i=null===(s=this.instance.options)||void 0===s?void 0:s.errorMsg)&&void 0!==i?i:"",h=this.instance.applyFilters("contentErrorElement",h,this),this.element=t("pswp__content pswp__error-msg-container","div"),this.element.appendChild(h),this.slide.container.innerText="",this.slide.container.appendChild(this.element),this.slide.updateContentSize(!0),this.removePlaceholder()}}append(){if(this.isAttached||!this.element)return;if(this.isAttached=!0,this.state===n)return void this.displayError();if(this.instance.dispatch("contentAppend",{content:this}).defaultPrevented)return;const t="decode"in this.element;this.isImageContent()?t&&this.slide&&(!this.slide.isActive||r())?(this.isDecoding=!0,this.element.decode().catch((()=>{})).finally((()=>{this.isDecoding=!1,this.appendImage()}))):this.appendImage():this.slide&&!this.element.parentNode&&this.slide.container.appendChild(this.element)}activate(){!this.instance.dispatch("contentActivate",{content:this}).defaultPrevented&&this.slide&&(this.isImageContent()&&this.isDecoding&&!r()?this.appendImage():this.isError()&&this.load(!1,!0),this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","false"))}deactivate(){this.instance.dispatch("contentDeactivate",{content:this}),this.slide&&this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","true")}remove(){this.isAttached=!1,this.instance.dispatch("contentRemove",{content:this}).defaultPrevented||(this.element&&this.element.parentNode&&this.element.remove(),this.placeholder&&this.placeholder.element&&this.placeholder.element.remove())}appendImage(){this.isAttached&&(this.instance.dispatch("contentAppendImage",{content:this}).defaultPrevented||(this.slide&&this.element&&!this.element.parentNode&&this.slide.container.appendChild(this.element),this.state!==e&&this.state!==n||this.removePlaceholder()))}}function c(t,i,s,h,e){let n=0;if(i.paddingFn)n=i.paddingFn(s,h,e)[t];else if(i.padding)n=i.padding[t];else{const s="padding"+t[0].toUpperCase()+t.slice(1);i[s]&&(n=i[s])}return Number(n)||0}class u{constructor(t,i,s,h){this.pswp=h,this.options=t,this.itemData=i,this.index=s,this.panAreaSize=null,this.elementSize=null,this.fit=1,this.fill=1,this.vFill=1,this.initial=1,this.secondary=1,this.max=1,this.min=1}update(t,i,s){const h={x:t,y:i};this.elementSize=h,this.panAreaSize=s;const e=s.x/h.x,n=s.y/h.y;this.fit=Math.min(1,e<n?e:n),this.fill=Math.min(1,e>n?e:n),this.vFill=Math.min(1,n),this.initial=this.t(),this.secondary=this.i(),this.max=Math.max(this.initial,this.secondary,this.o()),this.min=Math.min(this.fit,this.initial,this.secondary),this.pswp&&this.pswp.dispatch("zoomLevelsUpdate",{zoomLevels:this,slideData:this.itemData})}l(t){const i=t+"ZoomLevel",s=this.options[i];if(s)return"function"==typeof s?s(this):"fill"===s?this.fill:"fit"===s?this.fit:Number(s)}i(){let t=this.l("secondary");return t||(t=Math.min(1,3*this.fit),this.elementSize&&t*this.elementSize.x>4e3&&(t=4e3/this.elementSize.x),t)}t(){return this.l("initial")||this.fit}o(){return this.l("max")||Math.max(1,4*this.fit)}}function p(t,i,s){const h=i.createContentFromData(t,s);let e;const{options:n}=i;if(n){let o;e=new u(n,t,-1),o=i.pswp?i.pswp.viewportSize:function(t,i){if(t.getViewportSizeFn){const s=t.getViewportSizeFn(t,i);if(s)return s}return{x:document.documentElement.clientWidth,y:window.innerHeight}}(n,i);const r=function(t,i,s,h){return{x:i.x-c("left",t,i,s,h)-c("right",t,i,s,h),y:i.y-c("top",t,i,s,h)-c("bottom",t,i,s,h)}}(n,o,t,s);e.update(h.width,h.height,r)}return h.lazyLoad(),e&&h.setDisplayedSize(Math.ceil(h.width*e.initial),Math.ceil(h.height*e.initial)),h}class v extends class extends class{constructor(){this.u={},this.p={},this.pswp=void 0,this.options=void 0}addFilter(t,i,s=100){var h,e,n;this.p[t]||(this.p[t]=[]),null===(h=this.p[t])||void 0===h||h.push({fn:i,priority:s}),null===(e=this.p[t])||void 0===e||e.sort(((t,i)=>t.priority-i.priority)),null===(n=this.pswp)||void 0===n||n.addFilter(t,i,s)}removeFilter(t,i){this.p[t]&&(this.p[t]=this.p[t].filter((t=>t.fn!==i))),this.pswp&&this.pswp.removeFilter(t,i)}applyFilters(t,...i){var s;return null===(s=this.p[t])||void 0===s||s.forEach((t=>{i[0]=t.fn.apply(this,i)})),i[0]}on(t,i){var s,h;this.u[t]||(this.u[t]=[]),null===(s=this.u[t])||void 0===s||s.push(i),null===(h=this.pswp)||void 0===h||h.on(t,i)}off(t,i){var s;this.u[t]&&(this.u[t]=this.u[t].filter((t=>i!==t))),null===(s=this.pswp)||void 0===s||s.off(t,i)}dispatch(t,i){var s;if(this.pswp)return this.pswp.dispatch(t,i);const h=new l(t,i);return null===(s=this.u[t])||void 0===s||s.forEach((t=>{t.call(this,h)})),h}}{getNumItems(){var t;let i=0;const s=null===(t=this.options)||void 0===t?void 0:t.dataSource;s&&"length"in s?i=s.length:s&&"gallery"in s&&(s.items||(s.items=this.v(s.gallery)),s.items&&(i=s.items.length));const h=this.dispatch("numItems",{dataSource:s,numItems:i});return this.applyFilters("numItems",h.numItems,s)}createContentFromData(t,i){return new d(t,this,i)}getItemData(t){var i;const s=null===(i=this.options)||void 0===i?void 0:i.dataSource;let h={};Array.isArray(s)?h=s[t]:s&&"gallery"in s&&(s.items||(s.items=this.v(s.gallery)),h=s.items[t]);let e=h;e instanceof Element&&(e=this.m(e));const n=this.dispatch("itemData",{itemData:e||{},index:t});return this.applyFilters("itemData",n.itemData,t)}v(t){var i,s;return null!==(i=this.options)&&void 0!==i&&i.children||null!==(s=this.options)&&void 0!==s&&s.childSelector?o(this.options.children,this.options.childSelector,t)||[]:[t]}m(t){const i={element:t},s="A"===t.tagName?t:t.querySelector("a");if(s){i.src=s.dataset.pswpSrc||s.href,s.dataset.pswpSrcset&&(i.srcset=s.dataset.pswpSrcset),i.width=s.dataset.pswpWidth?parseInt(s.dataset.pswpWidth,10):0,i.height=s.dataset.pswpHeight?parseInt(s.dataset.pswpHeight,10):0,i.w=i.width,i.h=i.height,s.dataset.pswpType&&(i.type=s.dataset.pswpType);const e=t.querySelector("img");var h;if(e)i.msrc=e.currentSrc||e.src,i.alt=null!==(h=e.getAttribute("alt"))&&void 0!==h?h:"";(s.dataset.pswpCropped||s.dataset.cropped)&&(i.thumbCropped=!0)}return this.applyFilters("domItemData",i,t,s)}lazyLoadData(t,i){return p(t,this,i)}}{constructor(t){super(),this.options=t||{},this.g=0,this.shouldOpen=!1,this._=void 0,this.onThumbnailsClick=this.onThumbnailsClick.bind(this)}init(){o(this.options.gallery,this.options.gallerySelector).forEach((t=>{t.addEventListener("click",this.onThumbnailsClick,!1)}))}onThumbnailsClick(t){if(function(t){return"button"in t&&1===t.button||t.ctrlKey||t.metaKey||t.altKey||t.shiftKey}(t)||window.pswp)return;let i={x:t.clientX,y:t.clientY};i.x||i.y||(i=null);let s=this.getClickedIndex(t);s=this.applyFilters("clickedIndex",s,t,this);const h={gallery:t.currentTarget};s>=0&&(t.preventDefault(),this.loadAndOpen(s,h,i))}getClickedIndex(t){if(this.options.getClickedIndexFn)return this.options.getClickedIndexFn.call(this,t);const i=t.target,s=o(this.options.children,this.options.childSelector,t.currentTarget).findIndex((t=>t===i||t.contains(i)));return-1!==s?s:this.options.children||this.options.childSelector?-1:0}loadAndOpen(t,i,s){if(window.pswp||!this.options)return!1;if(!i&&this.options.gallery&&this.options.children){const t=o(this.options.gallery);t[0]&&(i={gallery:t[0]})}return this.options.index=t,this.options.initialPointerPos=s,this.shouldOpen=!0,this.preload(t,i),!0}preload(t,i){const{options:s}=this;i&&(s.dataSource=i);const h=[],e=typeof s.pswpModule;if("function"==typeof(n=s.pswpModule)&&n.prototype&&n.prototype.goTo)h.push(Promise.resolve(s.pswpModule));else{if("string"===e)throw new Error("pswpModule as string is no longer supported");if("function"!==e)throw new Error("pswpModule is not valid");h.push(s.pswpModule())}var n;"function"==typeof s.openPromise&&h.push(s.openPromise()),!1!==s.preloadFirstSlide&&t>=0&&(this._=function(t,i){const s=i.getItemData(t);if(!i.dispatch("lazyLoadSlide",{index:t,itemData:s}).defaultPrevented)return p(s,i,t)}(t,this));const o=++this.g;Promise.all(h).then((t=>{if(this.shouldOpen){const i=t[0];this.I(i,o)}}))}I(t,i){if(i!==this.g&&this.shouldOpen)return;if(this.shouldOpen=!1,window.pswp)return;const s="object"==typeof t?new t.default(this.options):new t(this.options);this.pswp=s,window.pswp=s,Object.keys(this.u).forEach((t=>{var i;null===(i=this.u[t])||void 0===i||i.forEach((i=>{s.on(t,i)}))})),Object.keys(this.p).forEach((t=>{var i;null===(i=this.p[t])||void 0===i||i.forEach((i=>{s.addFilter(t,i.fn,i.priority)}))})),this._&&(s.contentLoader.addToCache(this._),this._=void 0),s.on("destroy",(()=>{this.pswp=void 0,delete window.pswp})),s.init()}destroy(){var t;null===(t=this.pswp)||void 0===t||t.destroy(),this.shouldOpen=!1,this.u={},o(this.options.gallery,this.options.gallerySelector).forEach((t=>{t.removeEventListener("click",this.onThumbnailsClick,!1)}))}}export{v as default};


=== END OF FILE ===



--- FILE: media/js/photoswipe/photoswipe.esm.min.js ---

/*!
  * PhotoSwipe 5.4.3 - https://photoswipe.com
  * (c) 2023 Dmytro Semenov
  */
function t(t,i,s){const h=document.createElement(i);return t&&(h.className=t),s&&s.appendChild(h),h}function i(t,i){return t.x=i.x,t.y=i.y,void 0!==i.id&&(t.id=i.id),t}function s(t){t.x=Math.round(t.x),t.y=Math.round(t.y)}function h(t,i){const s=Math.abs(t.x-i.x),h=Math.abs(t.y-i.y);return Math.sqrt(s*s+h*h)}function e(t,i){return t.x===i.x&&t.y===i.y}function n(t,i,s){return Math.min(Math.max(t,i),s)}function o(t,i,s){let h=`translate3d(${t}px,${i||0}px,0)`;return void 0!==s&&(h+=` scale3d(${s},${s},1)`),h}function r(t,i,s,h){t.style.transform=o(i,s,h)}function a(t,i,s,h){t.style.transition=i?`${i} ${s}ms ${h||"cubic-bezier(.4,0,.22,1)"}`:"none"}function l(t,i,s){t.style.width="number"==typeof i?`${i}px`:i,t.style.height="number"==typeof s?`${s}px`:s}const c="idle",d="loading",u="loaded",p="error";function m(){return!(!navigator.vendor||!navigator.vendor.match(/apple/i))}let v=!1;try{window.addEventListener("test",null,Object.defineProperty({},"passive",{get:()=>{v=!0}}))}catch(t){}class f{constructor(){this.t=[]}add(t,i,s,h){this.i(t,i,s,h)}remove(t,i,s,h){this.i(t,i,s,h,!0)}removeAll(){this.t.forEach((t=>{this.i(t.target,t.type,t.listener,t.passive,!0,!0)})),this.t=[]}i(t,i,s,h,e,n){if(!t)return;const o=e?"removeEventListener":"addEventListener";i.split(" ").forEach((i=>{if(i){n||(e?this.t=this.t.filter((h=>h.type!==i||h.listener!==s||h.target!==t)):this.t.push({target:t,type:i,listener:s,passive:h}));const r=!!v&&{passive:h||!1};t[o](i,s,r)}}))}}function w(t,i){if(t.getViewportSizeFn){const s=t.getViewportSizeFn(t,i);if(s)return s}return{x:document.documentElement.clientWidth,y:window.innerHeight}}function g(t,i,s,h,e){let n=0;if(i.paddingFn)n=i.paddingFn(s,h,e)[t];else if(i.padding)n=i.padding[t];else{const s="padding"+t[0].toUpperCase()+t.slice(1);i[s]&&(n=i[s])}return Number(n)||0}function y(t,i,s,h){return{x:i.x-g("left",t,i,s,h)-g("right",t,i,s,h),y:i.y-g("top",t,i,s,h)-g("bottom",t,i,s,h)}}class _{constructor(t){this.slide=t,this.currZoomLevel=1,this.center={x:0,y:0},this.max={x:0,y:0},this.min={x:0,y:0}}update(t){this.currZoomLevel=t,this.slide.width?(this.o("x"),this.o("y"),this.slide.pswp.dispatch("calcBounds",{slide:this.slide})):this.reset()}o(t){const{pswp:i}=this.slide,s=this.slide["x"===t?"width":"height"]*this.currZoomLevel,h=g("x"===t?"left":"top",i.options,i.viewportSize,this.slide.data,this.slide.index),e=this.slide.panAreaSize[t];this.center[t]=Math.round((e-s)/2)+h,this.max[t]=s>e?Math.round(e-s)+h:this.center[t],this.min[t]=s>e?h:this.center[t]}reset(){this.center.x=0,this.center.y=0,this.max.x=0,this.max.y=0,this.min.x=0,this.min.y=0}correctPan(t,i){return n(i,this.max[t],this.min[t])}}class x{constructor(t,i,s,h){this.pswp=h,this.options=t,this.itemData=i,this.index=s,this.panAreaSize=null,this.elementSize=null,this.fit=1,this.fill=1,this.vFill=1,this.initial=1,this.secondary=1,this.max=1,this.min=1}update(t,i,s){const h={x:t,y:i};this.elementSize=h,this.panAreaSize=s;const e=s.x/h.x,n=s.y/h.y;this.fit=Math.min(1,e<n?e:n),this.fill=Math.min(1,e>n?e:n),this.vFill=Math.min(1,n),this.initial=this.l(),this.secondary=this.u(),this.max=Math.max(this.initial,this.secondary,this.p()),this.min=Math.min(this.fit,this.initial,this.secondary),this.pswp&&this.pswp.dispatch("zoomLevelsUpdate",{zoomLevels:this,slideData:this.itemData})}m(t){const i=t+"ZoomLevel",s=this.options[i];if(s)return"function"==typeof s?s(this):"fill"===s?this.fill:"fit"===s?this.fit:Number(s)}u(){let t=this.m("secondary");return t||(t=Math.min(1,3*this.fit),this.elementSize&&t*this.elementSize.x>4e3&&(t=4e3/this.elementSize.x),t)}l(){return this.m("initial")||this.fit}p(){return this.m("max")||Math.max(1,4*this.fit)}}class b{constructor(i,s,h){this.data=i,this.index=s,this.pswp=h,this.isActive=s===h.currIndex,this.currentResolution=0,this.panAreaSize={x:0,y:0},this.pan={x:0,y:0},this.isFirstSlide=this.isActive&&!h.opener.isOpen,this.zoomLevels=new x(h.options,i,s,h),this.pswp.dispatch("gettingData",{slide:this,data:this.data,index:s}),this.content=this.pswp.contentLoader.getContentBySlide(this),this.container=t("pswp__zoom-wrap","div"),this.holderElement=null,this.currZoomLevel=1,this.width=this.content.width,this.height=this.content.height,this.heavyAppended=!1,this.bounds=new _(this),this.prevDisplayedWidth=-1,this.prevDisplayedHeight=-1,this.pswp.dispatch("slideInit",{slide:this})}setIsActive(t){t&&!this.isActive?this.activate():!t&&this.isActive&&this.deactivate()}append(t){this.holderElement=t,this.container.style.transformOrigin="0 0",this.data&&(this.calculateSize(),this.load(),this.updateContentSize(),this.appendHeavy(),this.holderElement.appendChild(this.container),this.zoomAndPanToInitial(),this.pswp.dispatch("firstZoomPan",{slide:this}),this.applyCurrentZoomPan(),this.pswp.dispatch("afterSetContent",{slide:this}),this.isActive&&this.activate())}load(){this.content.load(!1),this.pswp.dispatch("slideLoad",{slide:this})}appendHeavy(){const{pswp:t}=this;!this.heavyAppended&&t.opener.isOpen&&!t.mainScroll.isShifted()&&(this.isActive,1)&&(this.pswp.dispatch("appendHeavy",{slide:this}).defaultPrevented||(this.heavyAppended=!0,this.content.append(),this.pswp.dispatch("appendHeavyContent",{slide:this})))}activate(){this.isActive=!0,this.appendHeavy(),this.content.activate(),this.pswp.dispatch("slideActivate",{slide:this})}deactivate(){this.isActive=!1,this.content.deactivate(),this.currZoomLevel!==this.zoomLevels.initial&&this.calculateSize(),this.currentResolution=0,this.zoomAndPanToInitial(),this.applyCurrentZoomPan(),this.updateContentSize(),this.pswp.dispatch("slideDeactivate",{slide:this})}destroy(){this.content.hasSlide=!1,this.content.remove(),this.container.remove(),this.pswp.dispatch("slideDestroy",{slide:this})}resize(){this.currZoomLevel!==this.zoomLevels.initial&&this.isActive?(this.calculateSize(),this.bounds.update(this.currZoomLevel),this.panTo(this.pan.x,this.pan.y)):(this.calculateSize(),this.currentResolution=0,this.zoomAndPanToInitial(),this.applyCurrentZoomPan(),this.updateContentSize())}updateContentSize(t){const i=this.currentResolution||this.zoomLevels.initial;if(!i)return;const s=Math.round(this.width*i)||this.pswp.viewportSize.x,h=Math.round(this.height*i)||this.pswp.viewportSize.y;(this.sizeChanged(s,h)||t)&&this.content.setDisplayedSize(s,h)}sizeChanged(t,i){return(t!==this.prevDisplayedWidth||i!==this.prevDisplayedHeight)&&(this.prevDisplayedWidth=t,this.prevDisplayedHeight=i,!0)}getPlaceholderElement(){var t;return null===(t=this.content.placeholder)||void 0===t?void 0:t.element}zoomTo(t,i,h,e){const{pswp:o}=this;if(!this.isZoomable()||o.mainScroll.isShifted())return;o.dispatch("beforeZoomTo",{destZoomLevel:t,centerPoint:i,transitionDuration:h}),o.animations.stopAllPan();const r=this.currZoomLevel;e||(t=n(t,this.zoomLevels.min,this.zoomLevels.max)),this.setZoomLevel(t),this.pan.x=this.calculateZoomToPanOffset("x",i,r),this.pan.y=this.calculateZoomToPanOffset("y",i,r),s(this.pan);const a=()=>{this.v(t),this.applyCurrentZoomPan()};h?o.animations.startTransition({isPan:!0,name:"zoomTo",target:this.container,transform:this.getCurrentTransform(),onComplete:a,duration:h,easing:o.options.easing}):a()}toggleZoom(t){this.zoomTo(this.currZoomLevel===this.zoomLevels.initial?this.zoomLevels.secondary:this.zoomLevels.initial,t,this.pswp.options.zoomAnimationDuration)}setZoomLevel(t){this.currZoomLevel=t,this.bounds.update(this.currZoomLevel)}calculateZoomToPanOffset(t,i,s){if(0===this.bounds.max[t]-this.bounds.min[t])return this.bounds.center[t];i||(i=this.pswp.getViewportCenterPoint()),s||(s=this.zoomLevels.initial);const h=this.currZoomLevel/s;return this.bounds.correctPan(t,(this.pan[t]-i[t])*h+i[t])}panTo(t,i){this.pan.x=this.bounds.correctPan("x",t),this.pan.y=this.bounds.correctPan("y",i),this.applyCurrentZoomPan()}isPannable(){return Boolean(this.width)&&this.currZoomLevel>this.zoomLevels.fit}isZoomable(){return Boolean(this.width)&&this.content.isZoomable()}applyCurrentZoomPan(){this.g(this.pan.x,this.pan.y,this.currZoomLevel),this===this.pswp.currSlide&&this.pswp.dispatch("zoomPanUpdate",{slide:this})}zoomAndPanToInitial(){this.currZoomLevel=this.zoomLevels.initial,this.bounds.update(this.currZoomLevel),i(this.pan,this.bounds.center),this.pswp.dispatch("initialZoomPan",{slide:this})}g(t,i,s){s/=this.currentResolution||this.zoomLevels.initial,r(this.container,t,i,s)}calculateSize(){const{pswp:t}=this;i(this.panAreaSize,y(t.options,t.viewportSize,this.data,this.index)),this.zoomLevels.update(this.width,this.height,this.panAreaSize),t.dispatch("calcSlideSize",{slide:this})}getCurrentTransform(){const t=this.currZoomLevel/(this.currentResolution||this.zoomLevels.initial);return o(this.pan.x,this.pan.y,t)}v(t){t!==this.currentResolution&&(this.currentResolution=t,this.updateContentSize(),this.pswp.dispatch("resolutionChanged"))}}class S{constructor(t){this.gestures=t,this.pswp=t.pswp,this.startPan={x:0,y:0}}start(){this.pswp.currSlide&&i(this.startPan,this.pswp.currSlide.pan),this.pswp.animations.stopAll()}change(){const{p1:t,prevP1:i,dragAxis:h}=this.gestures,{currSlide:e}=this.pswp;if("y"===h&&this.pswp.options.closeOnVerticalDrag&&e&&e.currZoomLevel<=e.zoomLevels.fit&&!this.gestures.isMultitouch){const s=e.pan.y+(t.y-i.y);if(!this.pswp.dispatch("verticalDrag",{panY:s}).defaultPrevented){this._("y",s,.6);const t=1-Math.abs(this.S(e.pan.y));this.pswp.applyBgOpacity(t),e.applyCurrentZoomPan()}}else{this.M("x")||(this.M("y"),e&&(s(e.pan),e.applyCurrentZoomPan()))}}end(){const{velocity:t}=this.gestures,{mainScroll:i,currSlide:s}=this.pswp;let h=0;if(this.pswp.animations.stopAll(),i.isShifted()){const s=(i.x-i.getCurrSlideX())/this.pswp.viewportSize.x;t.x<-.5&&s<0||t.x<.1&&s<-.5?(h=1,t.x=Math.min(t.x,0)):(t.x>.5&&s>0||t.x>-.1&&s>.5)&&(h=-1,t.x=Math.max(t.x,0)),i.moveIndexBy(h,!0,t.x)}s&&s.currZoomLevel>s.zoomLevels.max||this.gestures.isMultitouch?this.gestures.zoomLevels.correctZoomPan(!0):(this.P("x"),this.P("y"))}P(t){const{velocity:i}=this.gestures,{currSlide:s}=this.pswp;if(!s)return;const{pan:h,bounds:e}=s,o=h[t],r=this.pswp.bgOpacity<1&&"y"===t,a=o+function(t,i){return t*i/(1-i)}(i[t],.995);if(r){const t=this.S(o),i=this.S(a);if(t<0&&i<-.4||t>0&&i>.4)return void this.pswp.close()}const l=e.correctPan(t,a);if(o===l)return;const c=l===a?1:.82,d=this.pswp.bgOpacity,u=l-o;this.pswp.animations.startSpring({name:"panGesture"+t,isPan:!0,start:o,end:l,velocity:i[t],dampingRatio:c,onUpdate:i=>{if(r&&this.pswp.bgOpacity<1){const t=1-(l-i)/u;this.pswp.applyBgOpacity(n(d+(1-d)*t,0,1))}h[t]=Math.floor(i),s.applyCurrentZoomPan()}})}M(t){const{p1:i,dragAxis:s,prevP1:h,isMultitouch:e}=this.gestures,{currSlide:n,mainScroll:o}=this.pswp,r=i[t]-h[t],a=o.x+r;if(!r||!n)return!1;if("x"===t&&!n.isPannable()&&!e)return o.moveTo(a,!0),!0;const{bounds:l}=n,c=n.pan[t]+r;if(this.pswp.options.allowPanToNext&&"x"===s&&"x"===t&&!e){const i=o.getCurrSlideX(),s=o.x-i,h=r>0,e=!h;if(c>l.min[t]&&h){if(l.min[t]<=this.startPan[t])return o.moveTo(a,!0),!0;this._(t,c)}else if(c<l.max[t]&&e){if(this.startPan[t]<=l.max[t])return o.moveTo(a,!0),!0;this._(t,c)}else if(0!==s){if(s>0)return o.moveTo(Math.max(a,i),!0),!0;if(s<0)return o.moveTo(Math.min(a,i),!0),!0}else this._(t,c)}else"y"===t&&(o.isShifted()||l.min.y===l.max.y)||this._(t,c);return!1}S(t){var i,s;return(t-(null!==(i=null===(s=this.pswp.currSlide)||void 0===s?void 0:s.bounds.center.y)&&void 0!==i?i:0))/(this.pswp.viewportSize.y/3)}_(t,i,s){const{currSlide:h}=this.pswp;if(!h)return;const{pan:e,bounds:n}=h;if(n.correctPan(t,i)!==i||s){const h=Math.round(i-e[t]);e[t]+=h*(s||.35)}else e[t]=i}}function z(t,i,s){return t.x=(i.x+s.x)/2,t.y=(i.y+s.y)/2,t}class M{constructor(t){this.gestures=t,this.C={x:0,y:0},this.T={x:0,y:0},this.A={x:0,y:0},this.D=!1,this.I=1}start(){const{currSlide:t}=this.gestures.pswp;t&&(this.I=t.currZoomLevel,i(this.C,t.pan)),this.gestures.pswp.animations.stopAllPan(),this.D=!1}change(){const{p1:t,startP1:i,p2:s,startP2:e,pswp:n}=this.gestures,{currSlide:o}=n;if(!o)return;const r=o.zoomLevels.min,a=o.zoomLevels.max;if(!o.isZoomable()||n.mainScroll.isShifted())return;z(this.T,i,e),z(this.A,t,s);let l=1/h(i,e)*h(t,s)*this.I;if(l>o.zoomLevels.initial+o.zoomLevels.initial/15&&(this.D=!0),l<r)if(n.options.pinchToClose&&!this.D&&this.I<=o.zoomLevels.initial){const t=1-(r-l)/(r/1.2);n.dispatch("pinchClose",{bgOpacity:t}).defaultPrevented||n.applyBgOpacity(t)}else l=r-.15*(r-l);else l>a&&(l=a+.05*(l-a));o.pan.x=this.L("x",l),o.pan.y=this.L("y",l),o.setZoomLevel(l),o.applyCurrentZoomPan()}end(){const{pswp:t}=this.gestures,{currSlide:i}=t;(!i||i.currZoomLevel<i.zoomLevels.initial)&&!this.D&&t.options.pinchToClose?t.close():this.correctZoomPan()}L(t,i){const s=i/this.I;return this.A[t]-(this.T[t]-this.C[t])*s}correctZoomPan(t){const{pswp:s}=this.gestures,{currSlide:h}=s;if(null==h||!h.isZoomable())return;0===this.A.x&&(t=!0);const o=h.currZoomLevel;let r,a=!0;o<h.zoomLevels.initial?r=h.zoomLevels.initial:o>h.zoomLevels.max?r=h.zoomLevels.max:(a=!1,r=o);const l=s.bgOpacity,c=s.bgOpacity<1,d=i({x:0,y:0},h.pan);let u=i({x:0,y:0},d);t&&(this.A.x=0,this.A.y=0,this.T.x=0,this.T.y=0,this.I=o,i(this.C,d)),a&&(u={x:this.L("x",r),y:this.L("y",r)}),h.setZoomLevel(r),u={x:h.bounds.correctPan("x",u.x),y:h.bounds.correctPan("y",u.y)},h.setZoomLevel(o);const p=!e(u,d);if(!p&&!a&&!c)return h.v(r),void h.applyCurrentZoomPan();s.animations.stopAllPan(),s.animations.startSpring({isPan:!0,start:0,end:1e3,velocity:0,dampingRatio:1,naturalFrequency:40,onUpdate:t=>{if(t/=1e3,p||a){if(p&&(h.pan.x=d.x+(u.x-d.x)*t,h.pan.y=d.y+(u.y-d.y)*t),a){const i=o+(r-o)*t;h.setZoomLevel(i)}h.applyCurrentZoomPan()}c&&s.bgOpacity<1&&s.applyBgOpacity(n(l+(1-l)*t,0,1))},onComplete:()=>{h.v(r),h.applyCurrentZoomPan()}})}}function P(t){return!!t.target.closest(".pswp__container")}class C{constructor(t){this.gestures=t}click(t,i){const s=i.target.classList,h=s.contains("pswp__img"),e=s.contains("pswp__item")||s.contains("pswp__zoom-wrap");h?this.k("imageClick",t,i):e&&this.k("bgClick",t,i)}tap(t,i){P(i)&&this.k("tap",t,i)}doubleTap(t,i){P(i)&&this.k("doubleTap",t,i)}k(t,i,s){var h;const{pswp:e}=this.gestures,{currSlide:n}=e,o=t+"Action",r=e.options[o];if(!e.dispatch(o,{point:i,originalEvent:s}).defaultPrevented)if("function"!=typeof r)switch(r){case"close":case"next":e[r]();break;case"zoom":null==n||n.toggleZoom(i);break;case"zoom-or-close":null!=n&&n.isZoomable()&&n.zoomLevels.secondary!==n.zoomLevels.initial?n.toggleZoom(i):e.options.clickToCloseNonZoomable&&e.close();break;case"toggle-controls":null===(h=this.gestures.pswp.element)||void 0===h||h.classList.toggle("pswp--ui-visible")}else r.call(e,i,s)}}class T{constructor(t){this.pswp=t,this.dragAxis=null,this.p1={x:0,y:0},this.p2={x:0,y:0},this.prevP1={x:0,y:0},this.prevP2={x:0,y:0},this.startP1={x:0,y:0},this.startP2={x:0,y:0},this.velocity={x:0,y:0},this.Z={x:0,y:0},this.B={x:0,y:0},this.F=0,this.O=[],this.R="ontouchstart"in window,this.N=!!window.PointerEvent,this.supportsTouch=this.R||this.N&&navigator.maxTouchPoints>1,this.F=0,this.U=0,this.V=!1,this.isMultitouch=!1,this.isDragging=!1,this.isZooming=!1,this.raf=null,this.G=null,this.supportsTouch||(t.options.allowPanToNext=!1),this.drag=new S(this),this.zoomLevels=new M(this),this.tapHandler=new C(this),t.on("bindEvents",(()=>{t.events.add(t.scrollWrap,"click",this.$.bind(this)),this.N?this.q("pointer","down","up","cancel"):this.R?(this.q("touch","start","end","cancel"),t.scrollWrap&&(t.scrollWrap.ontouchmove=()=>{},t.scrollWrap.ontouchend=()=>{})):this.q("mouse","down","up")}))}q(t,i,s,h){const{pswp:e}=this,{events:n}=e,o=h?t+h:"";n.add(e.scrollWrap,t+i,this.onPointerDown.bind(this)),n.add(window,t+"move",this.onPointerMove.bind(this)),n.add(window,t+s,this.onPointerUp.bind(this)),o&&n.add(e.scrollWrap,o,this.onPointerUp.bind(this))}onPointerDown(t){const s="mousedown"===t.type||"mouse"===t.pointerType;if(s&&t.button>0)return;const{pswp:h}=this;h.opener.isOpen?h.dispatch("pointerDown",{originalEvent:t}).defaultPrevented||(s&&(h.mouseDetected(),this.H(t,"down")),h.animations.stopAll(),this.K(t,"down"),1===this.F&&(this.dragAxis=null,i(this.startP1,this.p1)),this.F>1?(this.W(),this.isMultitouch=!0):this.isMultitouch=!1):t.preventDefault()}onPointerMove(t){this.H(t,"move"),this.F&&(this.K(t,"move"),this.pswp.dispatch("pointerMove",{originalEvent:t}).defaultPrevented||(1!==this.F||this.isDragging?this.F>1&&!this.isZooming&&(this.j(),this.isZooming=!0,this.X(),this.zoomLevels.start(),this.Y(),this.J()):(this.dragAxis||this.tt(),this.dragAxis&&!this.isDragging&&(this.isZooming&&(this.isZooming=!1,this.zoomLevels.end()),this.isDragging=!0,this.W(),this.X(),this.U=Date.now(),this.V=!1,i(this.B,this.p1),this.velocity.x=0,this.velocity.y=0,this.drag.start(),this.Y(),this.J()))))}j(){this.isDragging&&(this.isDragging=!1,this.V||this.it(!0),this.drag.end(),this.dragAxis=null)}onPointerUp(t){this.F&&(this.K(t,"up"),this.pswp.dispatch("pointerUp",{originalEvent:t}).defaultPrevented||(0===this.F&&(this.Y(),this.isDragging?this.j():this.isZooming||this.isMultitouch||this.st(t)),this.F<2&&this.isZooming&&(this.isZooming=!1,this.zoomLevels.end(),1===this.F&&(this.dragAxis=null,this.X()))))}J(){(this.isDragging||this.isZooming)&&(this.it(),this.isDragging?e(this.p1,this.prevP1)||this.drag.change():e(this.p1,this.prevP1)&&e(this.p2,this.prevP2)||this.zoomLevels.change(),this.ht(),this.raf=requestAnimationFrame(this.J.bind(this)))}it(t){const s=Date.now(),h=s-this.U;h<50&&!t||(this.velocity.x=this.et("x",h),this.velocity.y=this.et("y",h),this.U=s,i(this.B,this.p1),this.V=!0)}st(t){const{mainScroll:s}=this.pswp;if(s.isShifted())return void s.moveIndexBy(0,!0);if(t.type.indexOf("cancel")>0)return;if("mouseup"===t.type||"mouse"===t.pointerType)return void this.tapHandler.click(this.startP1,t);const e=this.pswp.options.doubleTapAction?300:0;this.G?(this.W(),h(this.Z,this.startP1)<25&&this.tapHandler.doubleTap(this.startP1,t)):(i(this.Z,this.startP1),this.G=setTimeout((()=>{this.tapHandler.tap(this.startP1,t),this.W()}),e))}W(){this.G&&(clearTimeout(this.G),this.G=null)}et(t,i){const s=this.p1[t]-this.B[t];return Math.abs(s)>1&&i>5?s/i:0}Y(){this.raf&&(cancelAnimationFrame(this.raf),this.raf=null)}H(t,i){this.pswp.applyFilters("preventPointerEvent",!0,t,i)&&t.preventDefault()}K(t,s){if(this.N){const h=t,e=this.O.findIndex((t=>t.id===h.pointerId));"up"===s&&e>-1?this.O.splice(e,1):"down"===s&&-1===e?this.O.push(this.nt(h,{x:0,y:0})):e>-1&&this.nt(h,this.O[e]),this.F=this.O.length,this.F>0&&i(this.p1,this.O[0]),this.F>1&&i(this.p2,this.O[1])}else{const i=t;this.F=0,i.type.indexOf("touch")>-1?i.touches&&i.touches.length>0&&(this.nt(i.touches[0],this.p1),this.F++,i.touches.length>1&&(this.nt(i.touches[1],this.p2),this.F++)):(this.nt(t,this.p1),"up"===s?this.F=0:this.F++)}}ht(){i(this.prevP1,this.p1),i(this.prevP2,this.p2)}X(){i(this.startP1,this.p1),i(this.startP2,this.p2),this.ht()}tt(){if(this.pswp.mainScroll.isShifted())this.dragAxis="x";else{const t=Math.abs(this.p1.x-this.startP1.x)-Math.abs(this.p1.y-this.startP1.y);if(0!==t){const i=t>0?"x":"y";Math.abs(this.p1[i]-this.startP1[i])>=10&&(this.dragAxis=i)}}}nt(t,i){return i.x=t.pageX-this.pswp.offset.x,i.y=t.pageY-this.pswp.offset.y,"pointerId"in t?i.id=t.pointerId:void 0!==t.identifier&&(i.id=t.identifier),i}$(t){this.pswp.mainScroll.isShifted()&&(t.preventDefault(),t.stopPropagation())}}class A{constructor(t){this.pswp=t,this.x=0,this.slideWidth=0,this.ot=0,this.rt=0,this.lt=-1,this.itemHolders=[]}resize(t){const{pswp:i}=this,s=Math.round(i.viewportSize.x+i.viewportSize.x*i.options.spacing),h=s!==this.slideWidth;h&&(this.slideWidth=s,this.moveTo(this.getCurrSlideX())),this.itemHolders.forEach(((i,s)=>{h&&r(i.el,(s+this.lt)*this.slideWidth),t&&i.slide&&i.slide.resize()}))}resetPosition(){this.ot=0,this.rt=0,this.slideWidth=0,this.lt=-1}appendHolders(){this.itemHolders=[];for(let i=0;i<3;i++){const s=t("pswp__item","div",this.pswp.container);s.setAttribute("role","group"),s.setAttribute("aria-roledescription","slide"),s.setAttribute("aria-hidden","true"),s.style.display=1===i?"block":"none",this.itemHolders.push({el:s})}}canBeSwiped(){return this.pswp.getNumItems()>1}moveIndexBy(t,i,s){const{pswp:h}=this;let e=h.potentialIndex+t;const n=h.getNumItems();if(h.canLoop()){e=h.getLoopedIndex(e);const i=(t+n)%n;t=i<=n/2?i:i-n}else e<0?e=0:e>=n&&(e=n-1),t=e-h.potentialIndex;h.potentialIndex=e,this.ot-=t,h.animations.stopMainScroll();const o=this.getCurrSlideX();if(i){h.animations.startSpring({isMainScroll:!0,start:this.x,end:o,velocity:s||0,naturalFrequency:30,dampingRatio:1,onUpdate:t=>{this.moveTo(t)},onComplete:()=>{this.updateCurrItem(),h.appendHeavy()}});let t=h.potentialIndex-h.currIndex;if(h.canLoop()){const i=(t+n)%n;t=i<=n/2?i:i-n}Math.abs(t)>1&&this.updateCurrItem()}else this.moveTo(o),this.updateCurrItem();return Boolean(t)}getCurrSlideX(){return this.slideWidth*this.ot}isShifted(){return this.x!==this.getCurrSlideX()}updateCurrItem(){var t;const{pswp:i}=this,s=this.rt-this.ot;if(!s)return;this.rt=this.ot,i.currIndex=i.potentialIndex;let h,e=Math.abs(s);e>=3&&(this.lt+=s+(s>0?-3:3),e=3);for(let t=0;t<e;t++)s>0?(h=this.itemHolders.shift(),h&&(this.itemHolders[2]=h,this.lt++,r(h.el,(this.lt+2)*this.slideWidth),i.setContent(h,i.currIndex-e+t+2))):(h=this.itemHolders.pop(),h&&(this.itemHolders.unshift(h),this.lt--,r(h.el,this.lt*this.slideWidth),i.setContent(h,i.currIndex+e-t-2)));Math.abs(this.lt)>50&&!this.isShifted()&&(this.resetPosition(),this.resize()),i.animations.stopAllPan(),this.itemHolders.forEach(((t,i)=>{t.slide&&t.slide.setIsActive(1===i)})),i.currSlide=null===(t=this.itemHolders[1])||void 0===t?void 0:t.slide,i.contentLoader.updateLazy(s),i.currSlide&&i.currSlide.applyCurrentZoomPan(),i.dispatch("change")}moveTo(t,i){if(!this.pswp.canLoop()&&i){let i=(this.slideWidth*this.ot-t)/this.slideWidth;i+=this.pswp.currIndex;const s=Math.round(t-this.x);(i<0&&s>0||i>=this.pswp.getNumItems()-1&&s<0)&&(t=this.x+.35*s)}this.x=t,this.pswp.container&&r(this.pswp.container,t),this.pswp.dispatch("moveMainScroll",{x:t,dragging:null!=i&&i})}}const D={Escape:27,z:90,ArrowLeft:37,ArrowUp:38,ArrowRight:39,ArrowDown:40,Tab:9},I=(t,i)=>i?t:D[t];class E{constructor(t){this.pswp=t,this.ct=!1,t.on("bindEvents",(()=>{t.options.trapFocus&&(t.options.initialPointerPos||this.dt(),t.events.add(document,"focusin",this.ut.bind(this))),t.events.add(document,"keydown",this.vt.bind(this))}));const i=document.activeElement;t.on("destroy",(()=>{t.options.returnFocus&&i&&this.ct&&i.focus()}))}dt(){!this.ct&&this.pswp.element&&(this.pswp.element.focus(),this.ct=!0)}vt(t){const{pswp:i}=this;if(i.dispatch("keydown",{originalEvent:t}).defaultPrevented)return;if(function(t){return"button"in t&&1===t.button||t.ctrlKey||t.metaKey||t.altKey||t.shiftKey}(t))return;let s,h,e=!1;const n="key"in t;switch(n?t.key:t.keyCode){case I("Escape",n):i.options.escKey&&(s="close");break;case I("z",n):s="toggleZoom";break;case I("ArrowLeft",n):h="x";break;case I("ArrowUp",n):h="y";break;case I("ArrowRight",n):h="x",e=!0;break;case I("ArrowDown",n):e=!0,h="y";break;case I("Tab",n):this.dt()}if(h){t.preventDefault();const{currSlide:n}=i;i.options.arrowKeys&&"x"===h&&i.getNumItems()>1?s=e?"next":"prev":n&&n.currZoomLevel>n.zoomLevels.fit&&(n.pan[h]+=e?-80:80,n.panTo(n.pan.x,n.pan.y))}s&&(t.preventDefault(),i[s]())}ut(t){const{template:i}=this.pswp;i&&document!==t.target&&i!==t.target&&!i.contains(t.target)&&i.focus()}}const L="cubic-bezier(.4,0,.22,1)";class k{constructor(t){var i;this.props=t;const{target:s,onComplete:h,transform:e,onFinish:n=(()=>{}),duration:o=333,easing:r=L}=t;this.onFinish=n;const l=e?"transform":"opacity",c=null!==(i=t[l])&&void 0!==i?i:"";this.ft=s,this.wt=h,this.gt=!1,this.yt=this.yt.bind(this),this._t=setTimeout((()=>{a(s,l,o,r),this._t=setTimeout((()=>{s.addEventListener("transitionend",this.yt,!1),s.addEventListener("transitioncancel",this.yt,!1),this._t=setTimeout((()=>{this.xt()}),o+500),s.style[l]=c}),30)}),0)}yt(t){t.target===this.ft&&this.xt()}xt(){this.gt||(this.gt=!0,this.onFinish(),this.wt&&this.wt())}destroy(){this._t&&clearTimeout(this._t),a(this.ft),this.ft.removeEventListener("transitionend",this.yt,!1),this.ft.removeEventListener("transitioncancel",this.yt,!1),this.gt||this.xt()}}class Z{constructor(t,i,s){this.velocity=1e3*t,this.bt=i||.75,this.St=s||12,this.zt=this.St,this.bt<1&&(this.zt*=Math.sqrt(1-this.bt*this.bt))}easeFrame(t,i){let s,h=0;i/=1e3;const e=Math.E**(-this.bt*this.St*i);if(1===this.bt)s=this.velocity+this.St*t,h=(t+s*i)*e,this.velocity=h*-this.St+s*e;else if(this.bt<1){s=1/this.zt*(this.bt*this.St*t+this.velocity);const n=Math.cos(this.zt*i),o=Math.sin(this.zt*i);h=e*(t*n+s*o),this.velocity=h*-this.St*this.bt+e*(-this.zt*t*o+this.zt*s*n)}return h}}class B{constructor(t){this.props=t,this.Mt=0;const{start:i,end:s,velocity:h,onUpdate:e,onComplete:n,onFinish:o=(()=>{}),dampingRatio:r,naturalFrequency:a}=t;this.onFinish=o;const l=new Z(h,r,a);let c=Date.now(),d=i-s;const u=()=>{this.Mt&&(d=l.easeFrame(d,Date.now()-c),Math.abs(d)<1&&Math.abs(l.velocity)<50?(e(s),n&&n(),this.onFinish()):(c=Date.now(),e(d+s),this.Mt=requestAnimationFrame(u)))};this.Mt=requestAnimationFrame(u)}destroy(){this.Mt>=0&&cancelAnimationFrame(this.Mt),this.Mt=0}}class F{constructor(){this.activeAnimations=[]}startSpring(t){this.Pt(t,!0)}startTransition(t){this.Pt(t)}Pt(t,i){const s=i?new B(t):new k(t);return this.activeAnimations.push(s),s.onFinish=()=>this.stop(s),s}stop(t){t.destroy();const i=this.activeAnimations.indexOf(t);i>-1&&this.activeAnimations.splice(i,1)}stopAll(){this.activeAnimations.forEach((t=>{t.destroy()})),this.activeAnimations=[]}stopAllPan(){this.activeAnimations=this.activeAnimations.filter((t=>!t.props.isPan||(t.destroy(),!1)))}stopMainScroll(){this.activeAnimations=this.activeAnimations.filter((t=>!t.props.isMainScroll||(t.destroy(),!1)))}isPanRunning(){return this.activeAnimations.some((t=>t.props.isPan))}}class O{constructor(t){this.pswp=t,t.events.add(t.element,"wheel",this.Ct.bind(this))}Ct(t){t.preventDefault();const{currSlide:i}=this.pswp;let{deltaX:s,deltaY:h}=t;if(i&&!this.pswp.dispatch("wheel",{originalEvent:t}).defaultPrevented)if(t.ctrlKey||this.pswp.options.wheelToZoom){if(i.isZoomable()){let s=-h;1===t.deltaMode?s*=.05:s*=t.deltaMode?1:.002,s=2**s;const e=i.currZoomLevel*s;i.zoomTo(e,{x:t.clientX,y:t.clientY})}}else i.isPannable()&&(1===t.deltaMode&&(s*=18,h*=18),i.panTo(i.pan.x-s,i.pan.y-h))}}class R{constructor(i,s){var h;const e=s.name||s.className;let n=s.html;if(!1===i.options[e])return;"string"==typeof i.options[e+"SVG"]&&(n=i.options[e+"SVG"]),i.dispatch("uiElementCreate",{data:s});let o="";s.isButton?(o+="pswp__button ",o+=s.className||`pswp__button--${s.name}`):o+=s.className||`pswp__${s.name}`;let r=s.isButton?s.tagName||"button":s.tagName||"div";r=r.toLowerCase();const a=t(o,r);if(s.isButton){"button"===r&&(a.type="button");let{title:t}=s;const{ariaLabel:h}=s;"string"==typeof i.options[e+"Title"]&&(t=i.options[e+"Title"]),t&&(a.title=t);const n=h||t;n&&a.setAttribute("aria-label",n)}a.innerHTML=function(t){if("string"==typeof t)return t;if(!t||!t.isCustomSVG)return"";const i=t;let s='<svg aria-hidden="true" class="pswp__icn" viewBox="0 0 %d %d" width="%d" height="%d">';return s=s.split("%d").join(i.size||32),i.outlineID&&(s+='<use class="pswp__icn-shadow" xlink:href="#'+i.outlineID+'"/>'),s+=i.inner,s+="</svg>",s}(n),s.onInit&&s.onInit(a,i),s.onClick&&(a.onclick=t=>{"string"==typeof s.onClick?i[s.onClick]():"function"==typeof s.onClick&&s.onClick(t,a,i)});const l=s.appendTo||"bar";let c=i.element;"bar"===l?(i.topBar||(i.topBar=t("pswp__top-bar pswp__hide-on-close","div",i.scrollWrap)),c=i.topBar):(a.classList.add("pswp__hide-on-close"),"wrapper"===l&&(c=i.scrollWrap)),null===(h=c)||void 0===h||h.appendChild(i.applyFilters("uiElement",a,s))}}function N(t,i,s){t.classList.add("pswp__button--arrow"),t.setAttribute("aria-controls","pswp__items"),i.on("change",(()=>{i.options.loop||(t.disabled=s?!(i.currIndex<i.getNumItems()-1):!(i.currIndex>0))}))}const U={name:"arrowPrev",className:"pswp__button--arrow--prev",title:"Previous",order:10,isButton:!0,appendTo:"wrapper",html:{isCustomSVG:!0,size:60,inner:'<path d="M29 43l-3 3-16-16 16-16 3 3-13 13 13 13z" id="pswp__icn-arrow"/>',outlineID:"pswp__icn-arrow"},onClick:"prev",onInit:N},V={name:"arrowNext",className:"pswp__button--arrow--next",title:"Next",order:11,isButton:!0,appendTo:"wrapper",html:{isCustomSVG:!0,size:60,inner:'<use xlink:href="#pswp__icn-arrow"/>',outlineID:"pswp__icn-arrow"},onClick:"next",onInit:(t,i)=>{N(t,i,!0)}},G={name:"close",title:"Close",order:20,isButton:!0,html:{isCustomSVG:!0,inner:'<path d="M24 10l-2-2-6 6-6-6-2 2 6 6-6 6 2 2 6-6 6 6 2-2-6-6z" id="pswp__icn-close"/>',outlineID:"pswp__icn-close"},onClick:"close"},$={name:"zoom",title:"Zoom",order:10,isButton:!0,html:{isCustomSVG:!0,inner:'<path d="M17.426 19.926a6 6 0 1 1 1.5-1.5L23 22.5 21.5 24l-4.074-4.074z" id="pswp__icn-zoom"/><path fill="currentColor" class="pswp__zoom-icn-bar-h" d="M11 16v-2h6v2z"/><path fill="currentColor" class="pswp__zoom-icn-bar-v" d="M13 12h2v6h-2z"/>',outlineID:"pswp__icn-zoom"},onClick:"toggleZoom"},q={name:"preloader",appendTo:"bar",order:7,html:{isCustomSVG:!0,inner:'<path fill-rule="evenodd" clip-rule="evenodd" d="M21.2 16a5.2 5.2 0 1 1-5.2-5.2V8a8 8 0 1 0 8 8h-2.8Z" id="pswp__icn-loading"/>',outlineID:"pswp__icn-loading"},onInit:(t,i)=>{let s,h=null;const e=i=>{var h,e;s!==i&&(s=i,h="active",e=i,t.classList.toggle("pswp__preloader--"+h,e))},n=()=>{var t;if(null===(t=i.currSlide)||void 0===t||!t.content.isLoading())return e(!1),void(h&&(clearTimeout(h),h=null));h||(h=setTimeout((()=>{var t;e(Boolean(null===(t=i.currSlide)||void 0===t?void 0:t.content.isLoading())),h=null}),i.options.preloaderDelay))};i.on("change",n),i.on("loadComplete",(t=>{i.currSlide===t.slide&&n()})),i.ui&&(i.ui.updatePreloaderVisibility=n)}},H={name:"counter",order:5,onInit:(t,i)=>{i.on("change",(()=>{t.innerText=i.currIndex+1+i.options.indexIndicatorSep+i.getNumItems()}))}};function K(t,i){t.classList.toggle("pswp--zoomed-in",i)}class W{constructor(t){this.pswp=t,this.isRegistered=!1,this.uiElementsData=[],this.items=[],this.updatePreloaderVisibility=()=>{},this.Tt=void 0}init(){const{pswp:t}=this;this.isRegistered=!1,this.uiElementsData=[G,U,V,$,q,H],t.dispatch("uiRegister"),this.uiElementsData.sort(((t,i)=>(t.order||0)-(i.order||0))),this.items=[],this.isRegistered=!0,this.uiElementsData.forEach((t=>{this.registerElement(t)})),t.on("change",(()=>{var i;null===(i=t.element)||void 0===i||i.classList.toggle("pswp--one-slide",1===t.getNumItems())})),t.on("zoomPanUpdate",(()=>this.At()))}registerElement(t){this.isRegistered?this.items.push(new R(this.pswp,t)):this.uiElementsData.push(t)}At(){const{template:t,currSlide:i,options:s}=this.pswp;if(this.pswp.opener.isClosing||!t||!i)return;let{currZoomLevel:h}=i;if(this.pswp.opener.isOpen||(h=i.zoomLevels.initial),h===this.Tt)return;this.Tt=h;const e=i.zoomLevels.initial-i.zoomLevels.secondary;if(Math.abs(e)<.01||!i.isZoomable())return K(t,!1),void t.classList.remove("pswp--zoom-allowed");t.classList.add("pswp--zoom-allowed");K(t,(h===i.zoomLevels.initial?i.zoomLevels.secondary:i.zoomLevels.initial)<=h),"zoom"!==s.imageClickAction&&"zoom-or-close"!==s.imageClickAction||t.classList.add("pswp--click-to-zoom")}}class j{constructor(t,i){this.type=t,this.defaultPrevented=!1,i&&Object.assign(this,i)}preventDefault(){this.defaultPrevented=!0}}class X{constructor(i,s){if(this.element=t("pswp__img pswp__img--placeholder",i?"img":"div",s),i){const t=this.element;t.decoding="async",t.alt="",t.src=i,t.setAttribute("role","presentation")}this.element.setAttribute("aria-hidden","true")}setDisplayedSize(t,i){this.element&&("IMG"===this.element.tagName?(l(this.element,250,"auto"),this.element.style.transformOrigin="0 0",this.element.style.transform=o(0,0,t/250)):l(this.element,t,i))}destroy(){var t;null!==(t=this.element)&&void 0!==t&&t.parentNode&&this.element.remove(),this.element=null}}class Y{constructor(t,i,s){this.instance=i,this.data=t,this.index=s,this.element=void 0,this.placeholder=void 0,this.slide=void 0,this.displayedImageWidth=0,this.displayedImageHeight=0,this.width=Number(this.data.w)||Number(this.data.width)||0,this.height=Number(this.data.h)||Number(this.data.height)||0,this.isAttached=!1,this.hasSlide=!1,this.isDecoding=!1,this.state=c,this.data.type?this.type=this.data.type:this.data.src?this.type="image":this.type="html",this.instance.dispatch("contentInit",{content:this})}removePlaceholder(){this.placeholder&&!this.keepPlaceholder()&&setTimeout((()=>{this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0)}),1e3)}load(i,s){if(this.slide&&this.usePlaceholder())if(this.placeholder){const t=this.placeholder.element;t&&!t.parentElement&&this.slide.container.prepend(t)}else{const t=this.instance.applyFilters("placeholderSrc",!(!this.data.msrc||!this.slide.isFirstSlide)&&this.data.msrc,this);this.placeholder=new X(t,this.slide.container)}this.element&&!s||this.instance.dispatch("contentLoad",{content:this,isLazy:i}).defaultPrevented||(this.isImageContent()?(this.element=t("pswp__img","img"),this.displayedImageWidth&&this.loadImage(i)):(this.element=t("pswp__content","div"),this.element.innerHTML=this.data.html||""),s&&this.slide&&this.slide.updateContentSize(!0))}loadImage(t){var i,s;if(!this.isImageContent()||!this.element||this.instance.dispatch("contentLoadImage",{content:this,isLazy:t}).defaultPrevented)return;const h=this.element;this.updateSrcsetSizes(),this.data.srcset&&(h.srcset=this.data.srcset),h.src=null!==(i=this.data.src)&&void 0!==i?i:"",h.alt=null!==(s=this.data.alt)&&void 0!==s?s:"",this.state=d,h.complete?this.onLoaded():(h.onload=()=>{this.onLoaded()},h.onerror=()=>{this.onError()})}setSlide(t){this.slide=t,this.hasSlide=!0,this.instance=t.pswp}onLoaded(){this.state=u,this.slide&&this.element&&(this.instance.dispatch("loadComplete",{slide:this.slide,content:this}),this.slide.isActive&&this.slide.heavyAppended&&!this.element.parentNode&&(this.append(),this.slide.updateContentSize(!0)),this.state!==u&&this.state!==p||this.removePlaceholder())}onError(){this.state=p,this.slide&&(this.displayError(),this.instance.dispatch("loadComplete",{slide:this.slide,isError:!0,content:this}),this.instance.dispatch("loadError",{slide:this.slide,content:this}))}isLoading(){return this.instance.applyFilters("isContentLoading",this.state===d,this)}isError(){return this.state===p}isImageContent(){return"image"===this.type}setDisplayedSize(t,i){if(this.element&&(this.placeholder&&this.placeholder.setDisplayedSize(t,i),!this.instance.dispatch("contentResize",{content:this,width:t,height:i}).defaultPrevented&&(l(this.element,t,i),this.isImageContent()&&!this.isError()))){const s=!this.displayedImageWidth&&t;this.displayedImageWidth=t,this.displayedImageHeight=i,s?this.loadImage(!1):this.updateSrcsetSizes(),this.slide&&this.instance.dispatch("imageSizeChange",{slide:this.slide,width:t,height:i,content:this})}}isZoomable(){return this.instance.applyFilters("isContentZoomable",this.isImageContent()&&this.state!==p,this)}updateSrcsetSizes(){if(!this.isImageContent()||!this.element||!this.data.srcset)return;const t=this.element,i=this.instance.applyFilters("srcsetSizesWidth",this.displayedImageWidth,this);(!t.dataset.largestUsedSize||i>parseInt(t.dataset.largestUsedSize,10))&&(t.sizes=i+"px",t.dataset.largestUsedSize=String(i))}usePlaceholder(){return this.instance.applyFilters("useContentPlaceholder",this.isImageContent(),this)}lazyLoad(){this.instance.dispatch("contentLazyLoad",{content:this}).defaultPrevented||this.load(!0)}keepPlaceholder(){return this.instance.applyFilters("isKeepingPlaceholder",this.isLoading(),this)}destroy(){this.hasSlide=!1,this.slide=void 0,this.instance.dispatch("contentDestroy",{content:this}).defaultPrevented||(this.remove(),this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0),this.isImageContent()&&this.element&&(this.element.onload=null,this.element.onerror=null,this.element=void 0))}displayError(){if(this.slide){var i,s;let h=t("pswp__error-msg","div");h.innerText=null!==(i=null===(s=this.instance.options)||void 0===s?void 0:s.errorMsg)&&void 0!==i?i:"",h=this.instance.applyFilters("contentErrorElement",h,this),this.element=t("pswp__content pswp__error-msg-container","div"),this.element.appendChild(h),this.slide.container.innerText="",this.slide.container.appendChild(this.element),this.slide.updateContentSize(!0),this.removePlaceholder()}}append(){if(this.isAttached||!this.element)return;if(this.isAttached=!0,this.state===p)return void this.displayError();if(this.instance.dispatch("contentAppend",{content:this}).defaultPrevented)return;const t="decode"in this.element;this.isImageContent()?t&&this.slide&&(!this.slide.isActive||m())?(this.isDecoding=!0,this.element.decode().catch((()=>{})).finally((()=>{this.isDecoding=!1,this.appendImage()}))):this.appendImage():this.slide&&!this.element.parentNode&&this.slide.container.appendChild(this.element)}activate(){!this.instance.dispatch("contentActivate",{content:this}).defaultPrevented&&this.slide&&(this.isImageContent()&&this.isDecoding&&!m()?this.appendImage():this.isError()&&this.load(!1,!0),this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","false"))}deactivate(){this.instance.dispatch("contentDeactivate",{content:this}),this.slide&&this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","true")}remove(){this.isAttached=!1,this.instance.dispatch("contentRemove",{content:this}).defaultPrevented||(this.element&&this.element.parentNode&&this.element.remove(),this.placeholder&&this.placeholder.element&&this.placeholder.element.remove())}appendImage(){this.isAttached&&(this.instance.dispatch("contentAppendImage",{content:this}).defaultPrevented||(this.slide&&this.element&&!this.element.parentNode&&this.slide.container.appendChild(this.element),this.state!==u&&this.state!==p||this.removePlaceholder()))}}function J(t,i,s){const h=i.createContentFromData(t,s);let e;const{options:n}=i;if(n){let o;e=new x(n,t,-1),o=i.pswp?i.pswp.viewportSize:w(n,i);const r=y(n,o,t,s);e.update(h.width,h.height,r)}return h.lazyLoad(),e&&h.setDisplayedSize(Math.ceil(h.width*e.initial),Math.ceil(h.height*e.initial)),h}class Q{constructor(t){this.pswp=t,this.limit=Math.max(t.options.preload[0]+t.options.preload[1]+1,5),this.Dt=[]}updateLazy(t){const{pswp:i}=this;if(i.dispatch("lazyLoad").defaultPrevented)return;const{preload:s}=i.options,h=void 0===t||t>=0;let e;for(e=0;e<=s[1];e++)this.loadSlideByIndex(i.currIndex+(h?e:-e));for(e=1;e<=s[0];e++)this.loadSlideByIndex(i.currIndex+(h?-e:e))}loadSlideByIndex(t){const i=this.pswp.getLoopedIndex(t);let s=this.getContentByIndex(i);s||(s=function(t,i){const s=i.getItemData(t);if(!i.dispatch("lazyLoadSlide",{index:t,itemData:s}).defaultPrevented)return J(s,i,t)}(i,this.pswp),s&&this.addToCache(s))}getContentBySlide(t){let i=this.getContentByIndex(t.index);return i||(i=this.pswp.createContentFromData(t.data,t.index),this.addToCache(i)),i.setSlide(t),i}addToCache(t){if(this.removeByIndex(t.index),this.Dt.push(t),this.Dt.length>this.limit){const t=this.Dt.findIndex((t=>!t.isAttached&&!t.hasSlide));if(-1!==t){this.Dt.splice(t,1)[0].destroy()}}}removeByIndex(t){const i=this.Dt.findIndex((i=>i.index===t));-1!==i&&this.Dt.splice(i,1)}getContentByIndex(t){return this.Dt.find((i=>i.index===t))}destroy(){this.Dt.forEach((t=>t.destroy())),this.Dt=[]}}class tt{constructor(t){this.pswp=t,this.isClosed=!0,this.isOpen=!1,this.isClosing=!1,this.isOpening=!1,this.It=void 0,this.Et=!1,this.Lt=!1,this.kt=!1,this.Zt=!1,this.Bt=void 0,this.Ft=void 0,this.Ot=void 0,this.Rt=void 0,this.Nt=void 0,this.Ut=this.Ut.bind(this),t.on("firstZoomPan",this.Ut)}open(){this.Ut(),this.Pt()}close(){if(this.isClosed||this.isClosing||this.isOpening)return;const t=this.pswp.currSlide;this.isOpen=!1,this.isOpening=!1,this.isClosing=!0,this.It=this.pswp.options.hideAnimationDuration,t&&t.currZoomLevel*t.width>=this.pswp.options.maxWidthToAnimate&&(this.It=0),this.Vt(),setTimeout((()=>{this.Pt()}),this.Lt?30:0)}Ut(){if(this.pswp.off("firstZoomPan",this.Ut),!this.isOpening){const t=this.pswp.currSlide;this.isOpening=!0,this.isClosing=!1,this.It=this.pswp.options.showAnimationDuration,t&&t.zoomLevels.initial*t.width>=this.pswp.options.maxWidthToAnimate&&(this.It=0),this.Vt()}}Vt(){const{pswp:t}=this,i=this.pswp.currSlide,{options:s}=t;var h,e;("fade"===s.showHideAnimationType?(s.showHideOpacity=!0,this.Nt=void 0):"none"===s.showHideAnimationType?(s.showHideOpacity=!1,this.It=0,this.Nt=void 0):this.isOpening&&t.Gt?this.Nt=t.Gt:this.Nt=this.pswp.getThumbBounds(),this.Bt=null==i?void 0:i.getPlaceholderElement(),t.animations.stopAll(),this.Et=Boolean(this.It&&this.It>50),this.$t=Boolean(this.Nt)&&(null==i?void 0:i.content.usePlaceholder())&&(!this.isClosing||!t.mainScroll.isShifted()),this.$t)?this.kt=null!==(h=s.showHideOpacity)&&void 0!==h&&h:(this.kt=!0,this.isOpening&&i&&(i.zoomAndPanToInitial(),i.applyCurrentZoomPan()));if(this.Zt=!this.kt&&this.pswp.options.bgOpacity>.003,this.Ft=this.kt?t.element:t.bg,!this.Et)return this.It=0,this.$t=!1,this.Zt=!1,this.kt=!0,void(this.isOpening&&(t.element&&(t.element.style.opacity=String(.003)),t.applyBgOpacity(1)));this.$t&&this.Nt&&this.Nt.innerRect?(this.Lt=!0,this.Ot=this.pswp.container,this.Rt=null===(e=this.pswp.currSlide)||void 0===e?void 0:e.holderElement,t.container&&(t.container.style.overflow="hidden",t.container.style.width=t.viewportSize.x+"px")):this.Lt=!1;this.isOpening?(this.kt?(t.element&&(t.element.style.opacity=String(.003)),t.applyBgOpacity(1)):(this.Zt&&t.bg&&(t.bg.style.opacity=String(.003)),t.element&&(t.element.style.opacity="1")),this.$t&&(this.qt(),this.Bt&&(this.Bt.style.willChange="transform",this.Bt.style.opacity=String(.003)))):this.isClosing&&(t.mainScroll.itemHolders[0]&&(t.mainScroll.itemHolders[0].el.style.display="none"),t.mainScroll.itemHolders[2]&&(t.mainScroll.itemHolders[2].el.style.display="none"),this.Lt&&0!==t.mainScroll.x&&(t.mainScroll.resetPosition(),t.mainScroll.resize()))}Pt(){this.isOpening&&this.Et&&this.Bt&&"IMG"===this.Bt.tagName?new Promise((t=>{let i=!1,s=!0;var h;(h=this.Bt,"decode"in h?h.decode().catch((()=>{})):h.complete?Promise.resolve(h):new Promise(((t,i)=>{h.onload=()=>t(h),h.onerror=i}))).finally((()=>{i=!0,s||t(!0)})),setTimeout((()=>{s=!1,i&&t(!0)}),50),setTimeout(t,250)})).finally((()=>this.Ht())):this.Ht()}Ht(){var t,i;null===(t=this.pswp.element)||void 0===t||t.style.setProperty("--pswp-transition-duration",this.It+"ms"),this.pswp.dispatch(this.isOpening?"openingAnimationStart":"closingAnimationStart"),this.pswp.dispatch("initialZoom"+(this.isOpening?"In":"Out")),null===(i=this.pswp.element)||void 0===i||i.classList.toggle("pswp--ui-visible",this.isOpening),this.isOpening?(this.Bt&&(this.Bt.style.opacity="1"),this.Kt()):this.isClosing&&this.Wt(),this.Et||this.jt()}jt(){const{pswp:t}=this;if(this.isOpen=this.isOpening,this.isClosed=this.isClosing,this.isOpening=!1,this.isClosing=!1,t.dispatch(this.isOpen?"openingAnimationEnd":"closingAnimationEnd"),t.dispatch("initialZoom"+(this.isOpen?"InEnd":"OutEnd")),this.isClosed)t.destroy();else if(this.isOpen){var i;this.$t&&t.container&&(t.container.style.overflow="visible",t.container.style.width="100%"),null===(i=t.currSlide)||void 0===i||i.applyCurrentZoomPan()}}Kt(){const{pswp:t}=this;this.$t&&(this.Lt&&this.Ot&&this.Rt&&(this.Xt(this.Ot,"transform","translate3d(0,0,0)"),this.Xt(this.Rt,"transform","none")),t.currSlide&&(t.currSlide.zoomAndPanToInitial(),this.Xt(t.currSlide.container,"transform",t.currSlide.getCurrentTransform()))),this.Zt&&t.bg&&this.Xt(t.bg,"opacity",String(t.options.bgOpacity)),this.kt&&t.element&&this.Xt(t.element,"opacity","1")}Wt(){const{pswp:t}=this;this.$t&&this.qt(!0),this.Zt&&t.bgOpacity>.01&&t.bg&&this.Xt(t.bg,"opacity","0"),this.kt&&t.element&&this.Xt(t.element,"opacity","0")}qt(t){if(!this.Nt)return;const{pswp:s}=this,{innerRect:h}=this.Nt,{currSlide:e,viewportSize:n}=s;if(this.Lt&&h&&this.Ot&&this.Rt){const i=-n.x+(this.Nt.x-h.x)+h.w,s=-n.y+(this.Nt.y-h.y)+h.h,e=n.x-h.w,a=n.y-h.h;t?(this.Xt(this.Ot,"transform",o(i,s)),this.Xt(this.Rt,"transform",o(e,a))):(r(this.Ot,i,s),r(this.Rt,e,a))}e&&(i(e.pan,h||this.Nt),e.currZoomLevel=this.Nt.w/e.width,t?this.Xt(e.container,"transform",e.getCurrentTransform()):e.applyCurrentZoomPan())}Xt(t,i,s){if(!this.It)return void(t.style[i]=s);const{animations:h}=this.pswp,e={duration:this.It,easing:this.pswp.options.easing,onComplete:()=>{h.activeAnimations.length||this.jt()},target:t};e[i]=s,h.startTransition(e)}}const it={allowPanToNext:!0,spacing:.1,loop:!0,pinchToClose:!0,closeOnVerticalDrag:!0,hideAnimationDuration:333,showAnimationDuration:333,zoomAnimationDuration:333,escKey:!0,arrowKeys:!0,trapFocus:!0,returnFocus:!0,maxWidthToAnimate:4e3,clickToCloseNonZoomable:!0,imageClickAction:"zoom-or-close",bgClickAction:"close",tapAction:"toggle-controls",doubleTapAction:"zoom",indexIndicatorSep:" / ",preloaderDelay:2e3,bgOpacity:.8,index:0,errorMsg:"The image cannot be loaded",preload:[1,2],easing:"cubic-bezier(.4,0,.22,1)"};class st extends class extends class{constructor(){this.Yt={},this.Jt={},this.pswp=void 0,this.options=void 0}addFilter(t,i,s=100){var h,e,n;this.Jt[t]||(this.Jt[t]=[]),null===(h=this.Jt[t])||void 0===h||h.push({fn:i,priority:s}),null===(e=this.Jt[t])||void 0===e||e.sort(((t,i)=>t.priority-i.priority)),null===(n=this.pswp)||void 0===n||n.addFilter(t,i,s)}removeFilter(t,i){this.Jt[t]&&(this.Jt[t]=this.Jt[t].filter((t=>t.fn!==i))),this.pswp&&this.pswp.removeFilter(t,i)}applyFilters(t,...i){var s;return null===(s=this.Jt[t])||void 0===s||s.forEach((t=>{i[0]=t.fn.apply(this,i)})),i[0]}on(t,i){var s,h;this.Yt[t]||(this.Yt[t]=[]),null===(s=this.Yt[t])||void 0===s||s.push(i),null===(h=this.pswp)||void 0===h||h.on(t,i)}off(t,i){var s;this.Yt[t]&&(this.Yt[t]=this.Yt[t].filter((t=>i!==t))),null===(s=this.pswp)||void 0===s||s.off(t,i)}dispatch(t,i){var s;if(this.pswp)return this.pswp.dispatch(t,i);const h=new j(t,i);return null===(s=this.Yt[t])||void 0===s||s.forEach((t=>{t.call(this,h)})),h}}{getNumItems(){var t;let i=0;const s=null===(t=this.options)||void 0===t?void 0:t.dataSource;s&&"length"in s?i=s.length:s&&"gallery"in s&&(s.items||(s.items=this.Qt(s.gallery)),s.items&&(i=s.items.length));const h=this.dispatch("numItems",{dataSource:s,numItems:i});return this.applyFilters("numItems",h.numItems,s)}createContentFromData(t,i){return new Y(t,this,i)}getItemData(t){var i;const s=null===(i=this.options)||void 0===i?void 0:i.dataSource;let h={};Array.isArray(s)?h=s[t]:s&&"gallery"in s&&(s.items||(s.items=this.Qt(s.gallery)),h=s.items[t]);let e=h;e instanceof Element&&(e=this.ti(e));const n=this.dispatch("itemData",{itemData:e||{},index:t});return this.applyFilters("itemData",n.itemData,t)}Qt(t){var i,s;return null!==(i=this.options)&&void 0!==i&&i.children||null!==(s=this.options)&&void 0!==s&&s.childSelector?function(t,i,s=document){let h=[];if(t instanceof Element)h=[t];else if(t instanceof NodeList||Array.isArray(t))h=Array.from(t);else{const e="string"==typeof t?t:i;e&&(h=Array.from(s.querySelectorAll(e)))}return h}(this.options.children,this.options.childSelector,t)||[]:[t]}ti(t){const i={element:t},s="A"===t.tagName?t:t.querySelector("a");if(s){i.src=s.dataset.pswpSrc||s.href,s.dataset.pswpSrcset&&(i.srcset=s.dataset.pswpSrcset),i.width=s.dataset.pswpWidth?parseInt(s.dataset.pswpWidth,10):0,i.height=s.dataset.pswpHeight?parseInt(s.dataset.pswpHeight,10):0,i.w=i.width,i.h=i.height,s.dataset.pswpType&&(i.type=s.dataset.pswpType);const e=t.querySelector("img");var h;if(e)i.msrc=e.currentSrc||e.src,i.alt=null!==(h=e.getAttribute("alt"))&&void 0!==h?h:"";(s.dataset.pswpCropped||s.dataset.cropped)&&(i.thumbCropped=!0)}return this.applyFilters("domItemData",i,t,s)}lazyLoadData(t,i){return J(t,this,i)}}{constructor(t){super(),this.options=this.ii(t||{}),this.offset={x:0,y:0},this.si={x:0,y:0},this.viewportSize={x:0,y:0},this.bgOpacity=1,this.currIndex=0,this.potentialIndex=0,this.isOpen=!1,this.isDestroying=!1,this.hasMouse=!1,this.hi={},this.Gt=void 0,this.topBar=void 0,this.element=void 0,this.template=void 0,this.container=void 0,this.scrollWrap=void 0,this.currSlide=void 0,this.events=new f,this.animations=new F,this.mainScroll=new A(this),this.gestures=new T(this),this.opener=new tt(this),this.keyboard=new E(this),this.contentLoader=new Q(this)}init(){if(this.isOpen||this.isDestroying)return!1;this.isOpen=!0,this.dispatch("init"),this.dispatch("beforeOpen"),this.ei();let t="pswp--open";return this.gestures.supportsTouch&&(t+=" pswp--touch"),this.options.mainClass&&(t+=" "+this.options.mainClass),this.element&&(this.element.className+=" "+t),this.currIndex=this.options.index||0,this.potentialIndex=this.currIndex,this.dispatch("firstUpdate"),this.scrollWheel=new O(this),(Number.isNaN(this.currIndex)||this.currIndex<0||this.currIndex>=this.getNumItems())&&(this.currIndex=0),this.gestures.supportsTouch||this.mouseDetected(),this.updateSize(),this.offset.y=window.pageYOffset,this.hi=this.getItemData(this.currIndex),this.dispatch("gettingData",{index:this.currIndex,data:this.hi,slide:void 0}),this.Gt=this.getThumbBounds(),this.dispatch("initialLayout"),this.on("openingAnimationEnd",(()=>{const{itemHolders:t}=this.mainScroll;t[0]&&(t[0].el.style.display="block",this.setContent(t[0],this.currIndex-1)),t[2]&&(t[2].el.style.display="block",this.setContent(t[2],this.currIndex+1)),this.appendHeavy(),this.contentLoader.updateLazy(),this.events.add(window,"resize",this.ni.bind(this)),this.events.add(window,"scroll",this.oi.bind(this)),this.dispatch("bindEvents")})),this.mainScroll.itemHolders[1]&&this.setContent(this.mainScroll.itemHolders[1],this.currIndex),this.dispatch("change"),this.opener.open(),this.dispatch("afterInit"),!0}getLoopedIndex(t){const i=this.getNumItems();return this.options.loop&&(t>i-1&&(t-=i),t<0&&(t+=i)),n(t,0,i-1)}appendHeavy(){this.mainScroll.itemHolders.forEach((t=>{var i;null===(i=t.slide)||void 0===i||i.appendHeavy()}))}goTo(t){this.mainScroll.moveIndexBy(this.getLoopedIndex(t)-this.potentialIndex)}next(){this.goTo(this.potentialIndex+1)}prev(){this.goTo(this.potentialIndex-1)}zoomTo(...t){var i;null===(i=this.currSlide)||void 0===i||i.zoomTo(...t)}toggleZoom(){var t;null===(t=this.currSlide)||void 0===t||t.toggleZoom()}close(){this.opener.isOpen&&!this.isDestroying&&(this.isDestroying=!0,this.dispatch("close"),this.events.removeAll(),this.opener.close())}destroy(){var t;if(!this.isDestroying)return this.options.showHideAnimationType="none",void this.close();this.dispatch("destroy"),this.Yt={},this.scrollWrap&&(this.scrollWrap.ontouchmove=null,this.scrollWrap.ontouchend=null),null===(t=this.element)||void 0===t||t.remove(),this.mainScroll.itemHolders.forEach((t=>{var i;null===(i=t.slide)||void 0===i||i.destroy()})),this.contentLoader.destroy(),this.events.removeAll()}refreshSlideContent(t){this.contentLoader.removeByIndex(t),this.mainScroll.itemHolders.forEach(((i,s)=>{var h,e;let n=(null!==(h=null===(e=this.currSlide)||void 0===e?void 0:e.index)&&void 0!==h?h:0)-1+s;var o;(this.canLoop()&&(n=this.getLoopedIndex(n)),n===t)&&(this.setContent(i,t,!0),1===s&&(this.currSlide=i.slide,null===(o=i.slide)||void 0===o||o.setIsActive(!0)))})),this.dispatch("change")}setContent(t,i,s){if(this.canLoop()&&(i=this.getLoopedIndex(i)),t.slide){if(t.slide.index===i&&!s)return;t.slide.destroy(),t.slide=void 0}if(!this.canLoop()&&(i<0||i>=this.getNumItems()))return;const h=this.getItemData(i);t.slide=new b(h,i,this),i===this.currIndex&&(this.currSlide=t.slide),t.slide.append(t.el)}getViewportCenterPoint(){return{x:this.viewportSize.x/2,y:this.viewportSize.y/2}}updateSize(t){if(this.isDestroying)return;const s=w(this.options,this);!t&&e(s,this.si)||(i(this.si,s),this.dispatch("beforeResize"),i(this.viewportSize,this.si),this.oi(),this.dispatch("viewportSize"),this.mainScroll.resize(this.opener.isOpen),!this.hasMouse&&window.matchMedia("(any-hover: hover)").matches&&this.mouseDetected(),this.dispatch("resize"))}applyBgOpacity(t){this.bgOpacity=Math.max(t,0),this.bg&&(this.bg.style.opacity=String(this.bgOpacity*this.options.bgOpacity))}mouseDetected(){var t;this.hasMouse||(this.hasMouse=!0,null===(t=this.element)||void 0===t||t.classList.add("pswp--has_mouse"))}ni(){this.updateSize(),/iPhone|iPad|iPod/i.test(window.navigator.userAgent)&&setTimeout((()=>{this.updateSize()}),500)}oi(){this.setScrollOffset(0,window.pageYOffset)}setScrollOffset(t,i){this.offset.x=t,this.offset.y=i,this.dispatch("updateScrollOffset")}ei(){this.element=t("pswp","div"),this.element.setAttribute("tabindex","-1"),this.element.setAttribute("role","dialog"),this.template=this.element,this.bg=t("pswp__bg","div",this.element),this.scrollWrap=t("pswp__scroll-wrap","section",this.element),this.container=t("pswp__container","div",this.scrollWrap),this.scrollWrap.setAttribute("aria-roledescription","carousel"),this.container.setAttribute("aria-live","off"),this.container.setAttribute("id","pswp__items"),this.mainScroll.appendHolders(),this.ui=new W(this),this.ui.init(),(this.options.appendToEl||document.body).appendChild(this.element)}getThumbBounds(){return function(t,i,s){const h=s.dispatch("thumbBounds",{index:t,itemData:i,instance:s});if(h.thumbBounds)return h.thumbBounds;const{element:e}=i;let n,o;if(e&&!1!==s.options.thumbSelector){const t=s.options.thumbSelector||"img";o=e.matches(t)?e:e.querySelector(t)}return o=s.applyFilters("thumbEl",o,i,t),o&&(n=i.thumbCropped?function(t,i,s){const h=t.getBoundingClientRect(),e=h.width/i,n=h.height/s,o=e>n?e:n,r=(h.width-i*o)/2,a=(h.height-s*o)/2,l={x:h.left+r,y:h.top+a,w:i*o};return l.innerRect={w:h.width,h:h.height,x:r,y:a},l}(o,i.width||i.w||0,i.height||i.h||0):function(t){const i=t.getBoundingClientRect();return{x:i.left,y:i.top,w:i.width}}(o)),s.applyFilters("thumbBounds",n,i,t)}(this.currIndex,this.currSlide?this.currSlide.data:this.hi,this)}canLoop(){return this.options.loop&&this.getNumItems()>2}ii(t){return window.matchMedia("(prefers-reduced-motion), (update: slow)").matches&&(t.showHideAnimationType="none",t.zoomAnimationDuration=0),{...it,...t}}}export{st as default};


=== END OF FILE ===



--- FILE: media/js/wowgallery-admin-sort.js ---

document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if we have a sortable list
    const tbody = document.querySelector('table#imageList tbody') || document.querySelector('table#albumList tbody');
    if (!tbody) return;

    // We rely on the sortable-handler class
    let draggedRow = null;

    // Add draggable attribute to all rows that have a handler
    const rows = tbody.querySelectorAll('tr');
    rows.forEach(row => {
        const handler = row.querySelector('.sortable-handler');
        if (handler && !handler.classList.contains('inactive')) {
            row.setAttribute('draggable', 'true');
            
            row.addEventListener('dragstart', function(e) {
                draggedRow = this;
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', this.innerHTML);
                this.classList.add('table-info'); // highlight during drag
            });

            row.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                
                // Optional: highlight the row we are hovering over
                if (draggedRow !== this && draggedRow.getAttribute('sortable-group-id') === this.getAttribute('sortable-group-id')) {
                    this.classList.add('table-active');
                }
                return false;
            });

            row.addEventListener('dragleave', function(e) {
                this.classList.remove('table-active');
            });

            row.addEventListener('drop', function(e) {
                e.stopPropagation();
                this.classList.remove('table-active');

                // Only allow dropping within the same group (e.g. same album_id for images, or same parent_id for albums)
                if (draggedRow !== this && draggedRow.getAttribute('sortable-group-id') === this.getAttribute('sortable-group-id')) {
                    // Determine insert position based on mouse position relative to target
                    const rect = this.getBoundingClientRect();
                    const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > .5;
                    this.parentNode.insertBefore(draggedRow, next ? this.nextSibling : this);
                    
                    // Trigger AJAX save
                    saveOrder();
                }
                return false;
            });

            row.addEventListener('dragend', function() {
                this.classList.remove('table-info');
                rows.forEach(r => r.classList.remove('table-active'));
                draggedRow = null;
            });
        }
    });

    function saveOrder() {
        const rows = tbody.querySelectorAll('tr');
        const cids = [];
        const orders = [];
        
        let currentOrder = 1;
        
        // We might have multiple groups mixed in the list if it's the album list without category filtering,
        // but typically Joomla lists are ordered by group first. For simplicity, we just submit the new visible order.
        rows.forEach(row => {
            const id = row.getAttribute('item-id');
            if (id) {
                cids.push(id);
                orders.push(currentOrder++);
                
                // Update the hidden input if it exists
                const input = row.querySelector('.text-area-order');
                if (input) {
                    input.value = currentOrder - 1;
                }
            }
        });

        if (cids.length === 0) return;

        // Determine view to know which controller to call
        const urlParams = new URLSearchParams(window.location.search);
        let view = urlParams.get('view') || 'albums';
        let task = view === 'images' ? 'images.saveOrderAjax' : 'albums.saveOrderAjax';

        // Prepare data
        const data = new URLSearchParams();
        data.append('task', task);
        cids.forEach(cid => data.append('cid[]', cid));
        orders.forEach(order => data.append('order[]', order));
        
        // Add CSRF token
        const tokenInput = document.querySelector('input[name="'+Joomla.getOptions('csrf.token')+'"]');
        if (tokenInput) {
            data.append(tokenInput.name, '1');
        } else {
            // fallback
            const token = Joomla.getOptions('csrf.token');
            if (token) data.append(token, '1');
        }

        // Send AJAX
        Joomla.request({
            url: 'index.php?option=com_wowgallery&tmpl=component',
            method: 'POST',
            data: data.toString(),
            onSuccess: function(response) {
                Joomla.renderMessages({'success': [Joomla.Text._('JLIB_APPLICATION_SUCCESS_ORDERING_SAVED')]});
            },
            onError: function(xhr) {
                Joomla.renderMessages({'error': [Joomla.Text._('JLIB_APPLICATION_ERROR_ORDERING_FAILED')]});
            }
        });
    }
});


=== END OF FILE ===



--- FILE: media/js/wowgallery-cover-picker.js ---

document.addEventListener('DOMContentLoaded', function() {
    const containers = document.querySelectorAll('.wowgallery-cover-picker');
    
    containers.forEach(container => {
        const input = container.querySelector('input[type="hidden"]');
        const items = container.querySelectorAll('.cover-item');
        const clearBtn = container.querySelector('.btn-clear-cover');
        
        items.forEach(item => {
            item.addEventListener('click', function() {
                // Remove selection from all
                items.forEach(i => i.style.border = '3px solid transparent');
                // Select this one
                this.style.border = '3px solid #0d6efd';
                // Update hidden input
                input.value = this.getAttribute('data-filename');
            });
        });
        
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                items.forEach(i => i.style.border = '3px solid transparent');
                input.value = '';
            });
        }
    });
});


=== END OF FILE ===



--- FILE: media/js/wowgallery-filter.js ---

document.addEventListener('DOMContentLoaded', () => {
    const galleries = document.querySelectorAll('.wowgallery');

    galleries.forEach(gallery => {
        // Find filter container
        const filterContainer = gallery.querySelector('.wg-filter-bar-container');
        if (!filterContainer) return;

        // Collect all tags from items
        const items = gallery.querySelectorAll('.wowgallery-item');
        const tagsMap = new Map(); // tag -> count

        items.forEach(item => {
            const tagsAttr = item.getAttribute('data-tags');
            if (tagsAttr) {
                const tags = tagsAttr.split(',').map(t => t.trim()).filter(t => t);
                tags.forEach(t => {
                    tagsMap.set(t, (tagsMap.get(t) || 0) + 1);
                });
            }
        });

        // If no tags, do nothing
        if (tagsMap.size === 0) return;

        // Build filter UI
        const filterBar = document.createElement('div');
        filterBar.className = 'wg-filter-bar';
        
        // "All" button
        const btnAll = document.createElement('button');
        btnAll.className = 'wg-filter-btn wg-filter-active';
        btnAll.setAttribute('data-filter', '*');
        btnAll.textContent = 'Alle';
        filterBar.appendChild(btnAll);

        // Tag buttons
        Array.from(tagsMap.keys()).sort().forEach(tag => {
            const btn = document.createElement('button');
            btn.className = 'wg-filter-btn';
            btn.setAttribute('data-filter', tag);
            btn.textContent = tag;
            filterBar.appendChild(btn);
        });

        filterContainer.appendChild(filterBar);

        // Add styles if not present
        if (!document.getElementById('wg-filter-styles')) {
            const style = document.createElement('style');
            style.id = 'wg-filter-styles';
            style.textContent = `
                .wg-filter-bar {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 10px;
                    justify-content: center;
                    margin-bottom: 20px;
                }
                .wg-filter-btn {
                    padding: 6px 16px;
                    border: 1px solid var(--wg-primary-color, #007bff);
                    background: transparent;
                    color: var(--wg-primary-color, #007bff);
                    border-radius: 20px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                }
                .wg-filter-btn:hover, .wg-filter-btn.wg-filter-active {
                    background: var(--wg-primary-color, #007bff);
                    color: #fff;
                }
                .wowgallery-item {
                    transition: opacity 0.3s ease, transform 0.3s ease;
                }
                .wg-hidden {
                    display: none !important;
                }
            `;
            document.head.appendChild(style);
        }

        // Filter logic
        const buttons = filterBar.querySelectorAll('.wg-filter-btn');
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active class
                buttons.forEach(b => b.classList.remove('wg-filter-active'));
                btn.classList.add('wg-filter-active');

                const filterValue = btn.getAttribute('data-filter');

                items.forEach(item => {
                    if (filterValue === '*') {
                        item.classList.remove('wg-hidden');
                        // Reset wowgallery-hidden if it was loaded
                        if (item.hasAttribute('data-wowgallery-hidden-original')) {
                            item.style.display = item.getAttribute('data-wowgallery-hidden-original');
                        } else if (!item.hasAttribute('data-wowgallery-hidden')) {
                            item.style.display = '';
                        }
                    } else {
                        const itemTags = (item.getAttribute('data-tags') || '').split(',').map(t => t.trim());
                        if (itemTags.includes(filterValue)) {
                            item.classList.remove('wg-hidden');
                            item.style.display = '';
                        } else {
                            item.classList.add('wg-hidden');
                        }
                    }
                });

                // If using justified/masonry layouts, we might need to trigger a layout refresh
                // But CSS Grid/Flex handles hidden items automatically.
                // Masonry usually uses wowgallery.js which listens to resize.
                window.dispatchEvent(new Event('resize'));
            });
        });
    });
});


=== END OF FILE ===



--- FILE: media/js/wowgallery.js ---

/**
 * WowGallery – Vanilla JavaScript for all layout modes.
 *
 * Handles:
 * - Justified layout row-height calculation
 * - PhotoSwipe v5 lightbox initialisation
 * - "Load more" / infinite scroll
 * - Lazy loading with IntersectionObserver
 * - Keyboard navigation
 * - Slider arrow / dot navigation
 *
 * @copyright
 * Patrick Manneck · IT-Service-Harpstedt
 * Celler Ring 5, 27243 Harpstedt, Deutschland
 */

(function () {
    'use strict';

    /* ======================================================================
       1. Constants & Helpers
       ====================================================================== */

    const SELECTORS = {
        gallery:      '.wowgallery',
        items:        '.wowgallery-items',
        item:         '.wowgallery-item',
        img:          '.wowgallery-img',
        link:         '.wowgallery-link',
        loadMoreBtn:  '.wowgallery-loadmore-btn',
        sliderTrack:  '.wowgallery-slider-track',
        sliderPrev:   '[data-wowgallery-slider-prev]',
        sliderNext:   '[data-wowgallery-slider-next]',
        sliderDot:    '.wowgallery-slider-dot',
    };

    /**
     * Parse a data attribute as integer, with fallback.
     */
    function dataInt(el, attr, fallback) {
        const val = el.dataset[attr];
        if (val === undefined || val === '') return fallback;
        const num = parseInt(val, 10);
        return isNaN(num) ? fallback : num;
    }

    /**
     * Debounce helper.
     */
    function debounce(fn, delay) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    /**
     * Get scroll behavior based on user preference.
     */
    function getScrollBehavior() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    }

    /* ======================================================================
       2. Justified Layout Engine (Handled purely by CSS flexbox)
       ====================================================================== */

    /* ======================================================================
       3. PhotoSwipe v5 Lightbox Initialisation
       ====================================================================== */

    function initLightbox(gallery) {
        if (dataInt(gallery, 'wowgalleryLightbox', 0) !== 1) return;

        const effect = gallery.getAttribute('data-wowgallery-effect') || 'zoom';

        // PhotoSwipe must be loaded separately; check availability
        function tryInit() {
            if (typeof window.PhotoSwipeLightbox === 'undefined') {
                // Try the ESM module import
                const moduleUrl = document.querySelector('script[src*="photoswipe-lightbox"]');
                if (!moduleUrl) return;

                import(moduleUrl.src).then((module) => {
                    const Lightbox = module.default || module.PhotoSwipeLightbox;
                    if (Lightbox) setupPhotoSwipe(gallery, Lightbox, effect);
                }).catch(() => {
                    // PhotoSwipe not available – links will work as normal hrefs
                });
                return;
            }

            setupPhotoSwipe(gallery, window.PhotoSwipeLightbox, effect);
        }

        tryInit();
    }

    function setupPhotoSwipe(gallery, Lightbox, effect) {
        const duration = dataInt(gallery, 'wowgalleryDuration', 333);

        let psEffect = 'zoom';
        let mainClass = 'wowgallery-pswp-' + effect;
        if (effect === 'fade') {
            psEffect = 'fade';
        } else if (effect === 'slide') {
            psEffect = 'fade'; // Slide uses fade internally for opacity
            mainClass = 'wowgallery-pswp-effect-slide';
        } else if (effect === 'blossom') {
            psEffect = 'fade';
            mainClass = 'wowgallery-pswp-effect-blossom';
        } else if (effect === 'none') {
            psEffect = 'none';
        }

        const options = {
            gallery: '#' + gallery.id,
            children: SELECTORS.link,
            pswpModule: () => {
                // Try to dynamically import PhotoSwipe core
                const base = document.querySelector('script[src*="photoswipe"]');
                if (base) {
                    const coreSrc = base.src.replace('photoswipe-lightbox.esm.min.js', 'photoswipe.esm.min.js');
                    return import(coreSrc);
                }
                return import('photoswipe');
            },
            padding: { top: 40, bottom: 40, left: 40, right: 40 },
            showHideAnimationType: psEffect,
            showAnimationDuration: duration,
            hideAnimationDuration: duration,
            zoomAnimationDuration: duration,
            mainClass: mainClass
        };

        // Download button
        if (dataInt(gallery, 'wowgalleryDownload', 0) === 1) {
            options.paddedBottom = true;
        }

        const lightbox = new Lightbox(options);

        // Add download button if enabled
        if (dataInt(gallery, 'wowgalleryDownload', 0) === 1) {
            lightbox.on('uiRegister', function () {
                lightbox.pswp.ui.registerElement({
                    name: 'download-button',
                    order: 15,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('download', '');
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Herunterladen');

                        pswp.on('change', function () {
                            const currItem = pswp.currSlide;
                            if (currItem && currItem.data && currItem.data.element) {
                                const downloadUrl = currItem.data.element.dataset.wowgalleryDownload;
                                el.href = downloadUrl || currItem.data.src || '';
                            }
                        });
                    },
                });
            });
        }

        // Add individual Social Share buttons if enabled
        if (dataInt(gallery, 'wowgalleryShare', 0) === 1) {
            lightbox.on('uiRegister', function () {
                
                // WhatsApp
                lightbox.pswp.ui.registerElement({
                    name: 'share-whatsapp',
                    order: 16,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf WhatsApp teilen');
                        pswp.on('change', function () {
                            el.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

                // Facebook
                lightbox.pswp.ui.registerElement({
                    name: 'share-facebook',
                    order: 17,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf Facebook teilen');
                        pswp.on('change', function () {
                            el.href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

                // Twitter / X
                lightbox.pswp.ui.registerElement({
                    name: 'share-twitter',
                    order: 18,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf X/Twitter teilen');
                        pswp.on('change', function () {
                            el.href = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

            });
        }

        lightbox.init();

        // Dynamically calculate scale to counter-scale border-radius visually
        lightbox.on('firstUpdate', () => {
            const pswp = lightbox.pswp;
            const updateScale = () => {
                if (!pswp || !pswp.isOpen) return;
                if (pswp.currSlide && pswp.currSlide.currZoomLevel) {
                    const scale = pswp.currSlide.currZoomLevel;
                    if (scale > 0 && scale !== pswp._lastScale) {
                        pswp.element.style.setProperty('--pswp-scale', scale);
                        pswp._lastScale = scale;
                    }
                }
                requestAnimationFrame(updateScale);
            };
            requestAnimationFrame(updateScale);
        });

        // Store reference for cleanup
        gallery._wowgalleryLightbox = lightbox;
    }

    /* ======================================================================
       4. Load More / Infinite Scroll
       ====================================================================== */

    function initLoadMore(gallery) {
        const btn = gallery.querySelector(SELECTORS.loadMoreBtn);
        if (!btn) return;

        const mode = gallery.dataset.wowgalleryPagination;
        const albumId = gallery.dataset.wowgalleryAlbumId;
        const layout = gallery.dataset.wowgalleryLayout;
        let isLoading = false;

        // Initialize cursor based on currently displayed items
        if (!gallery.dataset.wowgalleryCursor) {
            const items = gallery.querySelectorAll(SELECTORS.item);
            let maxId = 0;
            // The cursor is based on ordering/ID. If ordering is used, we need the last ID.
            // But wait, the JS doesn't know the ID unless we expose it.
            // The simplest way to track cursor is to let the initial load set it on the gallery,
            // or we just use an offset. Wait, we use ID. So we must put the max ID somewhere.
            // Since we didn't add data-wowgallery-id to items yet, we will just use 
            // the count of items as the cursor for offset if needed, OR we must update 
            // the PHP to output data-wowgallery-cursor on the gallery wrapper.
        }

        async function revealMore() {
            if (isLoading) return;

            // Handle legacy hidden items (from first page load if step is used without AJAX)
            const hiddenItems = gallery.querySelectorAll('[data-wowgallery-hidden="1"]');
            if (hiddenItems.length > 0) {
                const step = dataInt(btn, 'wowgalleryStep', 12);
                let shown = 0;
                hiddenItems.forEach(function (item) {
                    if (shown >= step) return;
                    item.style.display = '';
                    item.removeAttribute('data-wowgallery-hidden');
                    shown++;
                });

                const remaining = gallery.querySelectorAll('[data-wowgallery-hidden="1"]');
                if (remaining.length === 0) {
                    btn.disabled = true;
                    btn.textContent = 'Alle Bilder geladen';
                    if (mode === 'infinite') btn.style.display = 'none';
                }
                return;
            }

            // AJAX fetching
            const cursor = gallery.dataset.wowgalleryCursor;
            if (!albumId || !cursor || cursor === '0') {
                btn.disabled = true;
                btn.textContent = 'Alle Bilder geladen';
                if (mode === 'infinite') btn.style.display = 'none';
                return;
            }

            isLoading = true;
            const originalText = btn.textContent;
            btn.textContent = 'Lade...';
            btn.disabled = true;

            try {
                const url = new URL(window.location.href);
                url.searchParams.set('option', 'com_wowgallery');
                url.searchParams.set('view', 'album');
                url.searchParams.set('format', 'json');
                url.searchParams.set('id', albumId);
                url.searchParams.set('cursor', cursor);

                const response = await fetch(url);
                const data = await response.json();

                if (data.success && data.html) {
                    const itemsContainer = gallery.querySelector(SELECTORS.items);
                    if (itemsContainer) {
                        itemsContainer.insertAdjacentHTML('beforeend', data.html);

                        // Re-initialize lazy loading and lightbox for new items
                        const newImages = itemsContainer.querySelectorAll(SELECTORS.img + ':not(.wowgallery-loaded):not([data-wowgallery-loading])');
                        if (newImages.length > 0 && 'IntersectionObserver' in window) {
                            const observer = new IntersectionObserver(function (entries) {
                                entries.forEach(function (entry) {
                                    if (entry.isIntersecting) {
                                        const img = entry.target;
                                        if (img.dataset.src) {
                                            img.src = img.dataset.src;
                                            img.removeAttribute('data-src');
                                        }
                                        observer.unobserve(img);
                                    }
                                });
                            }, { rootMargin: '200px 0px', threshold: 0.01 });

                            newImages.forEach(img => {
                                img.dataset.wowgalleryLoading = 'true';
                                img.addEventListener('load', function () {
                                    img.classList.add('wowgallery-loaded');
                                    delete img.dataset.wowgalleryLoading;
                                }, { once: true });
                                observer.observe(img);
                            });
                        }

                        // Update lightbox with new items
                        if (gallery._wowgalleryLightbox) {
                            gallery._wowgalleryLightbox.init(); // Refresh or rely on DOM parsing
                        }
                    }

                    gallery.dataset.wowgalleryCursor = data.cursor || '0';

                    if (!data.hasMore) {
                        btn.disabled = true;
                        btn.textContent = 'Alle Bilder geladen';
                        if (mode === 'infinite') btn.style.display = 'none';
                    } else {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                } else {
                    btn.disabled = true;
                    btn.textContent = 'Keine weiteren Bilder';
                }
            } catch (e) {
                console.error('WowGallery Load Error:', e);
                btn.disabled = false;
                btn.textContent = 'Fehler aufgetreten. Erneut versuchen';
            } finally {
                isLoading = false;
            }
        }

        btn.addEventListener('click', revealMore);

        if (mode === 'infinite' && 'IntersectionObserver' in window) {
            btn.style.opacity = '0';
            btn.style.pointerEvents = 'none';
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && !btn.disabled && !isLoading) {
                        revealMore();
                    }
                });
            }, { rootMargin: '300px 0px' });
            observer.observe(btn);
        }
    }

    /* ======================================================================
       5. Lazy Loading via IntersectionObserver
       ====================================================================== */

    function initLazyLoading(gallery) {
        if (!('IntersectionObserver' in window)) return;

        const images = gallery.querySelectorAll(SELECTORS.img);

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;

                        // If data-src is used for deferred loading
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }

                        observer.unobserve(img);
                    }
                });
            },
            {
                rootMargin: '200px 0px',
                threshold: 0.01,
            }
        );

        images.forEach(function (img) {
            // If image is already loaded (e.g. from cache), apply loaded state immediately
            if (img.complete && img.naturalHeight > 0) {
                img.classList.add('wowgallery-loaded');
                delete img.dataset.wowgalleryLoading;
            } else {
                // Otherwise mark it as loading and wait for load event
                img.dataset.wowgalleryLoading = 'true';
                img.addEventListener('load', function () {
                    img.classList.add('wowgallery-loaded');
                    delete img.dataset.wowgalleryLoading;
                }, { once: true });
            }

            observer.observe(img);
        });
    }

    /* ======================================================================
       6. Keyboard Navigation
       ====================================================================== */

    function initKeyboard(gallery) {
        if (dataInt(gallery, 'wowgalleryKeyboard', 0) !== 1) return;

        const layout = gallery.dataset.wowgalleryLayout;

        gallery.addEventListener('keydown', function (e) {
            if (layout === 'slider') {
                handleSliderKeyboard(gallery, e);
            }
        });
    }

    function handleSliderKeyboard(gallery, e) {
        const track = gallery.querySelector(SELECTORS.sliderTrack);
        if (!track) return;

        switch (e.key) {
            case 'ArrowLeft':
                e.preventDefault();
                scrollSlider(gallery, track, -1);
                break;
            case 'ArrowRight':
                e.preventDefault();
                scrollSlider(gallery, track, 1);
                break;
            case 'Home':
                e.preventDefault();
                track.scrollTo({ left: 0, behavior: getScrollBehavior() });
                updateSliderDots(gallery, 0);
                break;
            case 'End':
                e.preventDefault();
                track.scrollTo({ left: track.scrollWidth, behavior: getScrollBehavior() });
                updateSliderDots(gallery, track.children.length - 1);
                break;
        }
    }

    /* ======================================================================
       7. Slider Navigation
       ====================================================================== */

    function initSlider(gallery) {
        if (gallery.dataset.wowgalleryLayout !== 'slider') return;

        const track = gallery.querySelector(SELECTORS.sliderTrack);
        if (!track) return;

        // Previous button
        const prevBtn = gallery.querySelector(SELECTORS.sliderPrev);
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                scrollSlider(gallery, track, -1);
            });
        }

        // Next button
        const nextBtn = gallery.querySelector(SELECTORS.sliderNext);
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                scrollSlider(gallery, track, 1);
            });
        }

        // Dot navigation
        const dots = gallery.querySelectorAll(SELECTORS.sliderDot);
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const index = parseInt(dot.dataset.wowgallerySliderDot, 10);
                scrollToSlide(gallery, track, index);
            });
        });

        // Update dots on scroll
        track.addEventListener('scroll', debounce(function () {
            const items = track.querySelectorAll(SELECTORS.item);
            if (items.length === 0) return;

            const trackRect = track.getBoundingClientRect();
            const trackCenter = trackRect.left + trackRect.width / 2;
            let closestIndex = 0;
            let closestDist = Infinity;

            items.forEach(function (item, i) {
                const rect = item.getBoundingClientRect();
                const itemCenter = rect.left + rect.width / 2;
                const dist = Math.abs(itemCenter - trackCenter);

                if (dist < closestDist) {
                    closestDist = dist;
                    closestIndex = i;
                }
            });

            updateSliderDots(gallery, closestIndex);
        }, 100), { passive: true });
    }

    function scrollSlider(gallery, track, direction) {
        const items = track.querySelectorAll(SELECTORS.item);
        if (items.length === 0) return;

        // Find the currently centred item
        const trackRect = track.getBoundingClientRect();
        const trackCenter = trackRect.left + trackRect.width / 2;
        let currentIndex = 0;
        let closestDist = Infinity;

        items.forEach(function (item, i) {
            const rect = item.getBoundingClientRect();
            const itemCenter = rect.left + rect.width / 2;
            const dist = Math.abs(itemCenter - trackCenter);

            if (dist < closestDist) {
                closestDist = dist;
                currentIndex = i;
            }
        });

        const nextIndex = Math.max(0, Math.min(items.length - 1, currentIndex + direction));
        scrollToSlide(gallery, track, nextIndex);
    }

    function scrollToSlide(gallery, track, index) {
        const items = track.querySelectorAll(SELECTORS.item);
        if (index < 0 || index >= items.length) return;

        const item = items[index];
        const trackRect = track.getBoundingClientRect();
        const itemRect = item.getBoundingClientRect();

        const scrollLeft = track.scrollLeft + (itemRect.left - trackRect.left) - (trackRect.width / 2) + (itemRect.width / 2);
        track.scrollTo({ left: scrollLeft, behavior: getScrollBehavior() });

        updateSliderDots(gallery, index);
    }

    function updateSliderDots(gallery, activeIndex) {
        const dots = gallery.querySelectorAll(SELECTORS.sliderDot);
        dots.forEach(function (dot, i) {
            const isActive = i === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
    }

    /* ======================================================================
       8. Initialisation
       ====================================================================== */

    function initGallery(gallery) {
        const layout = gallery.dataset.wowgalleryLayout;

        // Layout-specific init
        if (layout === 'slider') {
            initSlider(gallery);
        }

        // Common features
        initLazyLoading(gallery);
        initLoadMore(gallery);
        initLightbox(gallery);
        initKeyboard(gallery);

        // Mark as initialised
        gallery.dataset.wowgalleryInit = '1';
    }

    function initAll() {
        const galleries = document.querySelectorAll(SELECTORS.gallery + ':not([data-wowgallery-init="1"])');
        galleries.forEach(initGallery);
    }

    // DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Re-init for dynamically added galleries (e.g. AJAX content)
    if ('MutationObserver' in window) {
        const bodyObserver = new MutationObserver(debounce(function () {
            const uninitialised = document.querySelectorAll(SELECTORS.gallery + ':not([data-wowgallery-init="1"])');
            if (uninitialised.length > 0) {
                uninitialised.forEach(initGallery);
            }
        }, 300));

        if (document.body) {
            bodyObserver.observe(document.body, { childList: true, subtree: true });
        } else {
            document.addEventListener('DOMContentLoaded', function () {
                bodyObserver.observe(document.body, { childList: true, subtree: true });
            });
        }
    }

    // Expose public API
    window.WowGallery = {
        init: initAll,
        initGallery: initGallery,
    };

})();


=== END OF FILE ===



--- FILE: media/photoswipe/photoswipe-lightbox.esm.js ---

/*!
  * PhotoSwipe Lightbox 5.4.4 - https://photoswipe.com
  * (c) 2024 Dmytro Semenov
  */
/** @typedef {import('../photoswipe.js').Point} Point */

/**
 * @template {keyof HTMLElementTagNameMap} T
 * @param {string} className
 * @param {T} tagName
 * @param {Node} [appendToEl]
 * @returns {HTMLElementTagNameMap[T]}
 */
function createElement(className, tagName, appendToEl) {
  const el = document.createElement(tagName);

  if (className) {
    el.className = className;
  }

  if (appendToEl) {
    appendToEl.appendChild(el);
  }

  return el;
}
/**
 * Get transform string
 *
 * @param {number} x
 * @param {number} [y]
 * @param {number} [scale]
 * @returns {string}
 */

function toTransformString(x, y, scale) {
  let propValue = `translate3d(${x}px,${y || 0}px,0)`;

  if (scale !== undefined) {
    propValue += ` scale3d(${scale},${scale},1)`;
  }

  return propValue;
}
/**
 * Apply width and height CSS properties to element
 *
 * @param {HTMLElement} el
 * @param {string | number} w
 * @param {string | number} h
 */

function setWidthHeight(el, w, h) {
  el.style.width = typeof w === 'number' ? `${w}px` : w;
  el.style.height = typeof h === 'number' ? `${h}px` : h;
}
/** @typedef {LOAD_STATE[keyof LOAD_STATE]} LoadState */

/** @type {{ IDLE: 'idle'; LOADING: 'loading'; LOADED: 'loaded'; ERROR: 'error' }} */

const LOAD_STATE = {
  IDLE: 'idle',
  LOADING: 'loading',
  LOADED: 'loaded',
  ERROR: 'error'
};
/**
 * Check if click or keydown event was dispatched
 * with a special key or via mouse wheel.
 *
 * @param {MouseEvent | KeyboardEvent} e
 * @returns {boolean}
 */

function specialKeyUsed(e) {
  return 'button' in e && e.button === 1 || e.ctrlKey || e.metaKey || e.altKey || e.shiftKey;
}
/**
 * Parse `gallery` or `children` options.
 *
 * @param {import('../photoswipe.js').ElementProvider} [option]
 * @param {string} [legacySelector]
 * @param {HTMLElement | Document} [parent]
 * @returns HTMLElement[]
 */

function getElementsFromOption(option, legacySelector, parent = document) {
  /** @type {HTMLElement[]} */
  let elements = [];

  if (option instanceof Element) {
    elements = [option];
  } else if (option instanceof NodeList || Array.isArray(option)) {
    elements = Array.from(option);
  } else {
    const selector = typeof option === 'string' ? option : legacySelector;

    if (selector) {
      elements = Array.from(parent.querySelectorAll(selector));
    }
  }

  return elements;
}
/**
 * Check if variable is PhotoSwipe class
 *
 * @param {any} fn
 * @returns {boolean}
 */

function isPswpClass(fn) {
  return typeof fn === 'function' && fn.prototype && fn.prototype.goTo;
}
/**
 * Check if browser is Safari
 *
 * @returns {boolean}
 */

function isSafari() {
  return !!(navigator.vendor && navigator.vendor.match(/apple/i));
}

/** @typedef {import('../lightbox/lightbox.js').default} PhotoSwipeLightbox */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../photoswipe.js').DataSource} DataSource */

/** @typedef {import('../ui/ui-element.js').UIElementData} UIElementData */

/** @typedef {import('../slide/content.js').default} ContentDefault */

/** @typedef {import('../slide/slide.js').default} Slide */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/** @typedef {import('../slide/zoom-level.js').default} ZoomLevel */

/** @typedef {import('../slide/get-thumb-bounds.js').Bounds} Bounds */

/**
 * Allow adding an arbitrary props to the Content
 * https://photoswipe.com/custom-content/#using-webp-image-format
 * @typedef {ContentDefault & Record<string, any>} Content
 */

/** @typedef {{ x?: number; y?: number }} Point */

/**
 * @typedef {Object} PhotoSwipeEventsMap https://photoswipe.com/events/
 *
 *
 * https://photoswipe.com/adding-ui-elements/
 *
 * @prop {undefined} uiRegister
 * @prop {{ data: UIElementData }} uiElementCreate
 *
 *
 * https://photoswipe.com/events/#initialization-events
 *
 * @prop {undefined} beforeOpen
 * @prop {undefined} firstUpdate
 * @prop {undefined} initialLayout
 * @prop {undefined} change
 * @prop {undefined} afterInit
 * @prop {undefined} bindEvents
 *
 *
 * https://photoswipe.com/events/#opening-or-closing-transition-events
 *
 * @prop {undefined} openingAnimationStart
 * @prop {undefined} openingAnimationEnd
 * @prop {undefined} closingAnimationStart
 * @prop {undefined} closingAnimationEnd
 *
 *
 * https://photoswipe.com/events/#closing-events
 *
 * @prop {undefined} close
 * @prop {undefined} destroy
 *
 *
 * https://photoswipe.com/events/#pointer-and-gesture-events
 *
 * @prop {{ originalEvent: PointerEvent }} pointerDown
 * @prop {{ originalEvent: PointerEvent }} pointerMove
 * @prop {{ originalEvent: PointerEvent }} pointerUp
 * @prop {{ bgOpacity: number }} pinchClose can be default prevented
 * @prop {{ panY: number }} verticalDrag can be default prevented
 *
 *
 * https://photoswipe.com/events/#slide-content-events
 *
 * @prop {{ content: Content }} contentInit
 * @prop {{ content: Content; isLazy: boolean }} contentLoad can be default prevented
 * @prop {{ content: Content; isLazy: boolean }} contentLoadImage can be default prevented
 * @prop {{ content: Content; slide: Slide; isError?: boolean }} loadComplete
 * @prop {{ content: Content; slide: Slide }} loadError
 * @prop {{ content: Content; width: number; height: number }} contentResize can be default prevented
 * @prop {{ content: Content; width: number; height: number; slide: Slide }} imageSizeChange
 * @prop {{ content: Content }} contentLazyLoad can be default prevented
 * @prop {{ content: Content }} contentAppend can be default prevented
 * @prop {{ content: Content }} contentActivate can be default prevented
 * @prop {{ content: Content }} contentDeactivate can be default prevented
 * @prop {{ content: Content }} contentRemove can be default prevented
 * @prop {{ content: Content }} contentDestroy can be default prevented
 *
 *
 * undocumented
 *
 * @prop {{ point: Point; originalEvent: PointerEvent }} imageClickAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} bgClickAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} tapAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} doubleTapAction can be default prevented
 *
 * @prop {{ originalEvent: KeyboardEvent }} keydown can be default prevented
 * @prop {{ x: number; dragging: boolean }} moveMainScroll
 * @prop {{ slide: Slide }} firstZoomPan
 * @prop {{ slide: Slide | undefined, data: SlideData, index: number }} gettingData
 * @prop {undefined} beforeResize
 * @prop {undefined} resize
 * @prop {undefined} viewportSize
 * @prop {undefined} updateScrollOffset
 * @prop {{ slide: Slide }} slideInit
 * @prop {{ slide: Slide }} afterSetContent
 * @prop {{ slide: Slide }} slideLoad
 * @prop {{ slide: Slide }} appendHeavy can be default prevented
 * @prop {{ slide: Slide }} appendHeavyContent
 * @prop {{ slide: Slide }} slideActivate
 * @prop {{ slide: Slide }} slideDeactivate
 * @prop {{ slide: Slide }} slideDestroy
 * @prop {{ destZoomLevel: number, centerPoint: Point | undefined, transitionDuration: number | false | undefined }} beforeZoomTo
 * @prop {{ slide: Slide }} zoomPanUpdate
 * @prop {{ slide: Slide }} initialZoomPan
 * @prop {{ slide: Slide }} calcSlideSize
 * @prop {undefined} resolutionChanged
 * @prop {{ originalEvent: WheelEvent }} wheel can be default prevented
 * @prop {{ content: Content }} contentAppendImage can be default prevented
 * @prop {{ index: number; itemData: SlideData }} lazyLoadSlide can be default prevented
 * @prop {undefined} lazyLoad
 * @prop {{ slide: Slide }} calcBounds
 * @prop {{ zoomLevels: ZoomLevel, slideData: SlideData }} zoomLevelsUpdate
 *
 *
 * legacy
 *
 * @prop {undefined} init
 * @prop {undefined} initialZoomIn
 * @prop {undefined} initialZoomOut
 * @prop {undefined} initialZoomInEnd
 * @prop {undefined} initialZoomOutEnd
 * @prop {{ dataSource: DataSource | undefined, numItems: number }} numItems
 * @prop {{ itemData: SlideData; index: number }} itemData
 * @prop {{ index: number, itemData: SlideData, instance: PhotoSwipe }} thumbBounds
 */

/**
 * @typedef {Object} PhotoSwipeFiltersMap https://photoswipe.com/filters/
 *
 * @prop {(numItems: number, dataSource: DataSource | undefined) => number} numItems
 * Modify the total amount of slides. Example on Data sources page.
 * https://photoswipe.com/filters/#numitems
 *
 * @prop {(itemData: SlideData, index: number) => SlideData} itemData
 * Modify slide item data. Example on Data sources page.
 * https://photoswipe.com/filters/#itemdata
 *
 * @prop {(itemData: SlideData, element: HTMLElement, linkEl: HTMLAnchorElement) => SlideData} domItemData
 * Modify item data when it's parsed from DOM element. Example on Data sources page.
 * https://photoswipe.com/filters/#domitemdata
 *
 * @prop {(clickedIndex: number, e: MouseEvent, instance: PhotoSwipeLightbox) => number} clickedIndex
 * Modify clicked gallery item index.
 * https://photoswipe.com/filters/#clickedindex
 *
 * @prop {(placeholderSrc: string | false, content: Content) => string | false} placeholderSrc
 * Modify placeholder image source.
 * https://photoswipe.com/filters/#placeholdersrc
 *
 * @prop {(isContentLoading: boolean, content: Content) => boolean} isContentLoading
 * Modify if the content is currently loading.
 * https://photoswipe.com/filters/#iscontentloading
 *
 * @prop {(isContentZoomable: boolean, content: Content) => boolean} isContentZoomable
 * Modify if the content can be zoomed.
 * https://photoswipe.com/filters/#iscontentzoomable
 *
 * @prop {(useContentPlaceholder: boolean, content: Content) => boolean} useContentPlaceholder
 * Modify if the placeholder should be used for the content.
 * https://photoswipe.com/filters/#usecontentplaceholder
 *
 * @prop {(isKeepingPlaceholder: boolean, content: Content) => boolean} isKeepingPlaceholder
 * Modify if the placeholder should be kept after the content is loaded.
 * https://photoswipe.com/filters/#iskeepingplaceholder
 *
 *
 * @prop {(contentErrorElement: HTMLElement, content: Content) => HTMLElement} contentErrorElement
 * Modify an element when the content has error state (for example, if image cannot be loaded).
 * https://photoswipe.com/filters/#contenterrorelement
 *
 * @prop {(element: HTMLElement, data: UIElementData) => HTMLElement} uiElement
 * Modify a UI element that's being created.
 * https://photoswipe.com/filters/#uielement
 *
 * @prop {(thumbnail: HTMLElement | null | undefined, itemData: SlideData, index: number) => HTMLElement} thumbEl
 * Modify the thumbnail element from which opening zoom animation starts or ends.
 * https://photoswipe.com/filters/#thumbel
 *
 * @prop {(thumbBounds: Bounds | undefined, itemData: SlideData, index: number) => Bounds} thumbBounds
 * Modify the thumbnail bounds from which opening zoom animation starts or ends.
 * https://photoswipe.com/filters/#thumbbounds
 *
 * @prop {(srcsetSizesWidth: number, content: Content) => number} srcsetSizesWidth
 *
 * @prop {(preventPointerEvent: boolean, event: PointerEvent, pointerType: string) => boolean} preventPointerEvent
 *
 */

/**
 * @template {keyof PhotoSwipeFiltersMap} T
 * @typedef {{ fn: PhotoSwipeFiltersMap[T], priority: number }} Filter
 */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {PhotoSwipeEventsMap[T] extends undefined ? PhotoSwipeEvent<T> : PhotoSwipeEvent<T> & PhotoSwipeEventsMap[T]} AugmentedEvent
 */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {(event: AugmentedEvent<T>) => void} EventCallback
 */

/**
 * Base PhotoSwipe event object
 *
 * @template {keyof PhotoSwipeEventsMap} T
 */
class PhotoSwipeEvent {
  /**
   * @param {T} type
   * @param {PhotoSwipeEventsMap[T]} [details]
   */
  constructor(type, details) {
    this.type = type;
    this.defaultPrevented = false;

    if (details) {
      Object.assign(this, details);
    }
  }

  preventDefault() {
    this.defaultPrevented = true;
  }

}
/**
 * PhotoSwipe base class that can listen and dispatch for events.
 * Shared by PhotoSwipe Core and PhotoSwipe Lightbox, extended by base.js
 */


class Eventable {
  constructor() {
    /**
     * @type {{ [T in keyof PhotoSwipeEventsMap]?: ((event: AugmentedEvent<T>) => void)[] }}
     */
    this._listeners = {};
    /**
     * @type {{ [T in keyof PhotoSwipeFiltersMap]?: Filter<T>[] }}
     */

    this._filters = {};
    /** @type {PhotoSwipe | undefined} */

    this.pswp = undefined;
    /** @type {PhotoSwipeOptions | undefined} */

    this.options = undefined;
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {PhotoSwipeFiltersMap[T]} fn
   * @param {number} priority
   */


  addFilter(name, fn, priority = 100) {
    var _this$_filters$name, _this$_filters$name2, _this$pswp;

    if (!this._filters[name]) {
      this._filters[name] = [];
    }

    (_this$_filters$name = this._filters[name]) === null || _this$_filters$name === void 0 || _this$_filters$name.push({
      fn,
      priority
    });
    (_this$_filters$name2 = this._filters[name]) === null || _this$_filters$name2 === void 0 || _this$_filters$name2.sort((f1, f2) => f1.priority - f2.priority);
    (_this$pswp = this.pswp) === null || _this$pswp === void 0 || _this$pswp.addFilter(name, fn, priority);
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {PhotoSwipeFiltersMap[T]} fn
   */


  removeFilter(name, fn) {
    if (this._filters[name]) {
      // @ts-expect-error
      this._filters[name] = this._filters[name].filter(filter => filter.fn !== fn);
    }

    if (this.pswp) {
      this.pswp.removeFilter(name, fn);
    }
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {Parameters<PhotoSwipeFiltersMap[T]>} args
   * @returns {Parameters<PhotoSwipeFiltersMap[T]>[0]}
   */


  applyFilters(name, ...args) {
    var _this$_filters$name3;

    (_this$_filters$name3 = this._filters[name]) === null || _this$_filters$name3 === void 0 || _this$_filters$name3.forEach(filter => {
      // @ts-expect-error
      args[0] = filter.fn.apply(this, args);
    });
    return args[0];
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {EventCallback<T>} fn
   */


  on(name, fn) {
    var _this$_listeners$name, _this$pswp2;

    if (!this._listeners[name]) {
      this._listeners[name] = [];
    }

    (_this$_listeners$name = this._listeners[name]) === null || _this$_listeners$name === void 0 || _this$_listeners$name.push(fn); // When binding events to lightbox,
    // also bind events to PhotoSwipe Core,
    // if it's open.

    (_this$pswp2 = this.pswp) === null || _this$pswp2 === void 0 || _this$pswp2.on(name, fn);
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {EventCallback<T>} fn
   */


  off(name, fn) {
    var _this$pswp3;

    if (this._listeners[name]) {
      // @ts-expect-error
      this._listeners[name] = this._listeners[name].filter(listener => fn !== listener);
    }

    (_this$pswp3 = this.pswp) === null || _this$pswp3 === void 0 || _this$pswp3.off(name, fn);
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {PhotoSwipeEventsMap[T]} [details]
   * @returns {AugmentedEvent<T>}
   */


  dispatch(name, details) {
    var _this$_listeners$name2;

    if (this.pswp) {
      return this.pswp.dispatch(name, details);
    }

    const event =
    /** @type {AugmentedEvent<T>} */
    new PhotoSwipeEvent(name, details);
    (_this$_listeners$name2 = this._listeners[name]) === null || _this$_listeners$name2 === void 0 || _this$_listeners$name2.forEach(listener => {
      listener.call(this, event);
    });
    return event;
  }

}

class Placeholder {
  /**
   * @param {string | false} imageSrc
   * @param {HTMLElement} container
   */
  constructor(imageSrc, container) {
    // Create placeholder
    // (stretched thumbnail or simple div behind the main image)

    /** @type {HTMLImageElement | HTMLDivElement | null} */
    this.element = createElement('pswp__img pswp__img--placeholder', imageSrc ? 'img' : 'div', container);

    if (imageSrc) {
      const imgEl =
      /** @type {HTMLImageElement} */
      this.element;
      imgEl.decoding = 'async';
      imgEl.alt = '';
      imgEl.src = imageSrc;
      imgEl.setAttribute('role', 'presentation');
    }

    this.element.setAttribute('aria-hidden', 'true');
  }
  /**
   * @param {number} width
   * @param {number} height
   */


  setDisplayedSize(width, height) {
    if (!this.element) {
      return;
    }

    if (this.element.tagName === 'IMG') {
      // Use transform scale() to modify img placeholder size
      // (instead of changing width/height directly).
      // This helps with performance, specifically in iOS15 Safari.
      setWidthHeight(this.element, 250, 'auto');
      this.element.style.transformOrigin = '0 0';
      this.element.style.transform = toTransformString(0, 0, width / 250);
    } else {
      setWidthHeight(this.element, width, height);
    }
  }

  destroy() {
    var _this$element;

    if ((_this$element = this.element) !== null && _this$element !== void 0 && _this$element.parentNode) {
      this.element.remove();
    }

    this.element = null;
  }

}

/** @typedef {import('./slide.js').default} Slide */

/** @typedef {import('./slide.js').SlideData} SlideData */

/** @typedef {import('../core/base.js').default} PhotoSwipeBase */

/** @typedef {import('../util/util.js').LoadState} LoadState */

class Content {
  /**
   * @param {SlideData} itemData Slide data
   * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox instance
   * @param {number} index
   */
  constructor(itemData, instance, index) {
    this.instance = instance;
    this.data = itemData;
    this.index = index;
    /** @type {HTMLImageElement | HTMLDivElement | undefined} */

    this.element = undefined;
    /** @type {Placeholder | undefined} */

    this.placeholder = undefined;
    /** @type {Slide | undefined} */

    this.slide = undefined;
    this.displayedImageWidth = 0;
    this.displayedImageHeight = 0;
    this.width = Number(this.data.w) || Number(this.data.width) || 0;
    this.height = Number(this.data.h) || Number(this.data.height) || 0;
    this.isAttached = false;
    this.hasSlide = false;
    this.isDecoding = false;
    /** @type {LoadState} */

    this.state = LOAD_STATE.IDLE;

    if (this.data.type) {
      this.type = this.data.type;
    } else if (this.data.src) {
      this.type = 'image';
    } else {
      this.type = 'html';
    }

    this.instance.dispatch('contentInit', {
      content: this
    });
  }

  removePlaceholder() {
    if (this.placeholder && !this.keepPlaceholder()) {
      // With delay, as image might be loaded, but not rendered
      setTimeout(() => {
        if (this.placeholder) {
          this.placeholder.destroy();
          this.placeholder = undefined;
        }
      }, 1000);
    }
  }
  /**
   * Preload content
   *
   * @param {boolean} isLazy
   * @param {boolean} [reload]
   */


  load(isLazy, reload) {
    if (this.slide && this.usePlaceholder()) {
      if (!this.placeholder) {
        const placeholderSrc = this.instance.applyFilters('placeholderSrc', // use  image-based placeholder only for the first slide,
        // as rendering (even small stretched thumbnail) is an expensive operation
        this.data.msrc && this.slide.isFirstSlide ? this.data.msrc : false, this);
        this.placeholder = new Placeholder(placeholderSrc, this.slide.container);
      } else {
        const placeholderEl = this.placeholder.element; // Add placeholder to DOM if it was already created

        if (placeholderEl && !placeholderEl.parentElement) {
          this.slide.container.prepend(placeholderEl);
        }
      }
    }

    if (this.element && !reload) {
      return;
    }

    if (this.instance.dispatch('contentLoad', {
      content: this,
      isLazy
    }).defaultPrevented) {
      return;
    }

    if (this.isImageContent()) {
      this.element = createElement('pswp__img', 'img'); // Start loading only after width is defined, as sizes might depend on it.
      // Due to Safari feature, we must define sizes before srcset.

      if (this.displayedImageWidth) {
        this.loadImage(isLazy);
      }
    } else {
      this.element = createElement('pswp__content', 'div');
      this.element.innerHTML = this.data.html || '';
    }

    if (reload && this.slide) {
      this.slide.updateContentSize(true);
    }
  }
  /**
   * Preload image
   *
   * @param {boolean} isLazy
   */


  loadImage(isLazy) {
    var _this$data$src, _this$data$alt;

    if (!this.isImageContent() || !this.element || this.instance.dispatch('contentLoadImage', {
      content: this,
      isLazy
    }).defaultPrevented) {
      return;
    }

    const imageElement =
    /** @type HTMLImageElement */
    this.element;
    this.updateSrcsetSizes();

    if (this.data.srcset) {
      imageElement.srcset = this.data.srcset;
    }

    imageElement.src = (_this$data$src = this.data.src) !== null && _this$data$src !== void 0 ? _this$data$src : '';
    imageElement.alt = (_this$data$alt = this.data.alt) !== null && _this$data$alt !== void 0 ? _this$data$alt : '';
    this.state = LOAD_STATE.LOADING;

    if (imageElement.complete) {
      this.onLoaded();
    } else {
      imageElement.onload = () => {
        this.onLoaded();
      };

      imageElement.onerror = () => {
        this.onError();
      };
    }
  }
  /**
   * Assign slide to content
   *
   * @param {Slide} slide
   */


  setSlide(slide) {
    this.slide = slide;
    this.hasSlide = true;
    this.instance = slide.pswp; // todo: do we need to unset slide?
  }
  /**
   * Content load success handler
   */


  onLoaded() {
    this.state = LOAD_STATE.LOADED;

    if (this.slide && this.element) {
      this.instance.dispatch('loadComplete', {
        slide: this.slide,
        content: this
      }); // if content is reloaded

      if (this.slide.isActive && this.slide.heavyAppended && !this.element.parentNode) {
        this.append();
        this.slide.updateContentSize(true);
      }

      if (this.state === LOAD_STATE.LOADED || this.state === LOAD_STATE.ERROR) {
        this.removePlaceholder();
      }
    }
  }
  /**
   * Content load error handler
   */


  onError() {
    this.state = LOAD_STATE.ERROR;

    if (this.slide) {
      this.displayError();
      this.instance.dispatch('loadComplete', {
        slide: this.slide,
        isError: true,
        content: this
      });
      this.instance.dispatch('loadError', {
        slide: this.slide,
        content: this
      });
    }
  }
  /**
   * @returns {Boolean} If the content is currently loading
   */


  isLoading() {
    return this.instance.applyFilters('isContentLoading', this.state === LOAD_STATE.LOADING, this);
  }
  /**
   * @returns {Boolean} If the content is in error state
   */


  isError() {
    return this.state === LOAD_STATE.ERROR;
  }
  /**
   * @returns {boolean} If the content is image
   */


  isImageContent() {
    return this.type === 'image';
  }
  /**
   * Update content size
   *
   * @param {Number} width
   * @param {Number} height
   */


  setDisplayedSize(width, height) {
    if (!this.element) {
      return;
    }

    if (this.placeholder) {
      this.placeholder.setDisplayedSize(width, height);
    }

    if (this.instance.dispatch('contentResize', {
      content: this,
      width,
      height
    }).defaultPrevented) {
      return;
    }

    setWidthHeight(this.element, width, height);

    if (this.isImageContent() && !this.isError()) {
      const isInitialSizeUpdate = !this.displayedImageWidth && width;
      this.displayedImageWidth = width;
      this.displayedImageHeight = height;

      if (isInitialSizeUpdate) {
        this.loadImage(false);
      } else {
        this.updateSrcsetSizes();
      }

      if (this.slide) {
        this.instance.dispatch('imageSizeChange', {
          slide: this.slide,
          width,
          height,
          content: this
        });
      }
    }
  }
  /**
   * @returns {boolean} If the content can be zoomed
   */


  isZoomable() {
    return this.instance.applyFilters('isContentZoomable', this.isImageContent() && this.state !== LOAD_STATE.ERROR, this);
  }
  /**
   * Update image srcset sizes attribute based on width and height
   */


  updateSrcsetSizes() {
    // Handle srcset sizes attribute.
    //
    // Never lower quality, if it was increased previously.
    // Chrome does this automatically, Firefox and Safari do not,
    // so we store largest used size in dataset.
    if (!this.isImageContent() || !this.element || !this.data.srcset) {
      return;
    }

    const image =
    /** @type HTMLImageElement */
    this.element;
    const sizesWidth = this.instance.applyFilters('srcsetSizesWidth', this.displayedImageWidth, this);

    if (!image.dataset.largestUsedSize || sizesWidth > parseInt(image.dataset.largestUsedSize, 10)) {
      image.sizes = sizesWidth + 'px';
      image.dataset.largestUsedSize = String(sizesWidth);
    }
  }
  /**
   * @returns {boolean} If content should use a placeholder (from msrc by default)
   */


  usePlaceholder() {
    return this.instance.applyFilters('useContentPlaceholder', this.isImageContent(), this);
  }
  /**
   * Preload content with lazy-loading param
   */


  lazyLoad() {
    if (this.instance.dispatch('contentLazyLoad', {
      content: this
    }).defaultPrevented) {
      return;
    }

    this.load(true);
  }
  /**
   * @returns {boolean} If placeholder should be kept after content is loaded
   */


  keepPlaceholder() {
    return this.instance.applyFilters('isKeepingPlaceholder', this.isLoading(), this);
  }
  /**
   * Destroy the content
   */


  destroy() {
    this.hasSlide = false;
    this.slide = undefined;

    if (this.instance.dispatch('contentDestroy', {
      content: this
    }).defaultPrevented) {
      return;
    }

    this.remove();

    if (this.placeholder) {
      this.placeholder.destroy();
      this.placeholder = undefined;
    }

    if (this.isImageContent() && this.element) {
      this.element.onload = null;
      this.element.onerror = null;
      this.element = undefined;
    }
  }
  /**
   * Display error message
   */


  displayError() {
    if (this.slide) {
      var _this$instance$option, _this$instance$option2;

      let errorMsgEl = createElement('pswp__error-msg', 'div');
      errorMsgEl.innerText = (_this$instance$option = (_this$instance$option2 = this.instance.options) === null || _this$instance$option2 === void 0 ? void 0 : _this$instance$option2.errorMsg) !== null && _this$instance$option !== void 0 ? _this$instance$option : '';
      errorMsgEl =
      /** @type {HTMLDivElement} */
      this.instance.applyFilters('contentErrorElement', errorMsgEl, this);
      this.element = createElement('pswp__content pswp__error-msg-container', 'div');
      this.element.appendChild(errorMsgEl);
      this.slide.container.innerText = '';
      this.slide.container.appendChild(this.element);
      this.slide.updateContentSize(true);
      this.removePlaceholder();
    }
  }
  /**
   * Append the content
   */


  append() {
    if (this.isAttached || !this.element) {
      return;
    }

    this.isAttached = true;

    if (this.state === LOAD_STATE.ERROR) {
      this.displayError();
      return;
    }

    if (this.instance.dispatch('contentAppend', {
      content: this
    }).defaultPrevented) {
      return;
    }

    const supportsDecode = ('decode' in this.element);

    if (this.isImageContent()) {
      // Use decode() on nearby slides
      //
      // Nearby slide images are in DOM and not hidden via display:none.
      // However, they are placed offscreen (to the left and right side).
      //
      // Some browsers do not composite the image until it's actually visible,
      // using decode() helps.
      //
      // You might ask "why dont you just decode() and then append all images",
      // that's because I want to show image before it's fully loaded,
      // as browser can render parts of image while it is loading.
      // We do not do this in Safari due to partial loading bug.
      if (supportsDecode && this.slide && (!this.slide.isActive || isSafari())) {
        this.isDecoding = true; // purposefully using finally instead of then,
        // as if srcset sizes changes dynamically - it may cause decode error

        /** @type {HTMLImageElement} */

        this.element.decode().catch(() => {}).finally(() => {
          this.isDecoding = false;
          this.appendImage();
        });
      } else {
        this.appendImage();
      }
    } else if (this.slide && !this.element.parentNode) {
      this.slide.container.appendChild(this.element);
    }
  }
  /**
   * Activate the slide,
   * active slide is generally the current one,
   * meaning the user can see it.
   */


  activate() {
    if (this.instance.dispatch('contentActivate', {
      content: this
    }).defaultPrevented || !this.slide) {
      return;
    }

    if (this.isImageContent() && this.isDecoding && !isSafari()) {
      // add image to slide when it becomes active,
      // even if it's not finished decoding
      this.appendImage();
    } else if (this.isError()) {
      this.load(false, true); // try to reload
    }

    if (this.slide.holderElement) {
      this.slide.holderElement.setAttribute('aria-hidden', 'false');
    }
  }
  /**
   * Deactivate the content
   */


  deactivate() {
    this.instance.dispatch('contentDeactivate', {
      content: this
    });

    if (this.slide && this.slide.holderElement) {
      this.slide.holderElement.setAttribute('aria-hidden', 'true');
    }
  }
  /**
   * Remove the content from DOM
   */


  remove() {
    this.isAttached = false;

    if (this.instance.dispatch('contentRemove', {
      content: this
    }).defaultPrevented) {
      return;
    }

    if (this.element && this.element.parentNode) {
      this.element.remove();
    }

    if (this.placeholder && this.placeholder.element) {
      this.placeholder.element.remove();
    }
  }
  /**
   * Append the image content to slide container
   */


  appendImage() {
    if (!this.isAttached) {
      return;
    }

    if (this.instance.dispatch('contentAppendImage', {
      content: this
    }).defaultPrevented) {
      return;
    } // ensure that element exists and is not already appended


    if (this.slide && this.element && !this.element.parentNode) {
      this.slide.container.appendChild(this.element);
    }

    if (this.state === LOAD_STATE.LOADED || this.state === LOAD_STATE.ERROR) {
      this.removePlaceholder();
    }
  }

}

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../core/base.js').default} PhotoSwipeBase */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/**
 * @param {PhotoSwipeOptions} options
 * @param {PhotoSwipeBase} pswp
 * @returns {Point}
 */
function getViewportSize(options, pswp) {
  if (options.getViewportSizeFn) {
    const newViewportSize = options.getViewportSizeFn(options, pswp);

    if (newViewportSize) {
      return newViewportSize;
    }
  }

  return {
    x: document.documentElement.clientWidth,
    // TODO: height on mobile is very incosistent due to toolbar
    // find a way to improve this
    //
    // document.documentElement.clientHeight - doesn't seem to work well
    y: window.innerHeight
  };
}
/**
 * Parses padding option.
 * Supported formats:
 *
 * // Object
 * padding: {
 *  top: 0,
 *  bottom: 0,
 *  left: 0,
 *  right: 0
 * }
 *
 * // A function that returns the object
 * paddingFn: (viewportSize, itemData, index) => {
 *  return {
 *    top: 0,
 *    bottom: 0,
 *    left: 0,
 *    right: 0
 *  };
 * }
 *
 * // Legacy variant
 * paddingLeft: 0,
 * paddingRight: 0,
 * paddingTop: 0,
 * paddingBottom: 0,
 *
 * @param {'left' | 'top' | 'bottom' | 'right'} prop
 * @param {PhotoSwipeOptions} options PhotoSwipe options
 * @param {Point} viewportSize PhotoSwipe viewport size, for example: { x:800, y:600 }
 * @param {SlideData} itemData Data about the slide
 * @param {number} index Slide index
 * @returns {number}
 */

function parsePaddingOption(prop, options, viewportSize, itemData, index) {
  let paddingValue = 0;

  if (options.paddingFn) {
    paddingValue = options.paddingFn(viewportSize, itemData, index)[prop];
  } else if (options.padding) {
    paddingValue = options.padding[prop];
  } else {
    const legacyPropName = 'padding' + prop[0].toUpperCase() + prop.slice(1); // @ts-expect-error

    if (options[legacyPropName]) {
      // @ts-expect-error
      paddingValue = options[legacyPropName];
    }
  }

  return Number(paddingValue) || 0;
}
/**
 * @param {PhotoSwipeOptions} options
 * @param {Point} viewportSize
 * @param {SlideData} itemData
 * @param {number} index
 * @returns {Point}
 */

function getPanAreaSize(options, viewportSize, itemData, index) {
  return {
    x: viewportSize.x - parsePaddingOption('left', options, viewportSize, itemData, index) - parsePaddingOption('right', options, viewportSize, itemData, index),
    y: viewportSize.y - parsePaddingOption('top', options, viewportSize, itemData, index) - parsePaddingOption('bottom', options, viewportSize, itemData, index)
  };
}

const MAX_IMAGE_WIDTH = 4000;
/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/** @typedef {'fit' | 'fill' | number | ((zoomLevelObject: ZoomLevel) => number)} ZoomLevelOption */

/**
 * Calculates zoom levels for specific slide.
 * Depends on viewport size and image size.
 */

class ZoomLevel {
  /**
   * @param {PhotoSwipeOptions} options PhotoSwipe options
   * @param {SlideData} itemData Slide data
   * @param {number} index Slide index
   * @param {PhotoSwipe} [pswp] PhotoSwipe instance, can be undefined if not initialized yet
   */
  constructor(options, itemData, index, pswp) {
    this.pswp = pswp;
    this.options = options;
    this.itemData = itemData;
    this.index = index;
    /** @type { Point | null } */

    this.panAreaSize = null;
    /** @type { Point | null } */

    this.elementSize = null;
    this.fit = 1;
    this.fill = 1;
    this.vFill = 1;
    this.initial = 1;
    this.secondary = 1;
    this.max = 1;
    this.min = 1;
  }
  /**
   * Calculate initial, secondary and maximum zoom level for the specified slide.
   *
   * It should be called when either image or viewport size changes.
   *
   * @param {number} maxWidth
   * @param {number} maxHeight
   * @param {Point} panAreaSize
   */


  update(maxWidth, maxHeight, panAreaSize) {
    /** @type {Point} */
    const elementSize = {
      x: maxWidth,
      y: maxHeight
    };
    this.elementSize = elementSize;
    this.panAreaSize = panAreaSize;
    const hRatio = panAreaSize.x / elementSize.x;
    const vRatio = panAreaSize.y / elementSize.y;
    this.fit = Math.min(1, hRatio < vRatio ? hRatio : vRatio);
    this.fill = Math.min(1, hRatio > vRatio ? hRatio : vRatio); // zoom.vFill defines zoom level of the image
    // when it has 100% of viewport vertical space (height)

    this.vFill = Math.min(1, vRatio);
    this.initial = this._getInitial();
    this.secondary = this._getSecondary();
    this.max = Math.max(this.initial, this.secondary, this._getMax());
    this.min = Math.min(this.fit, this.initial, this.secondary);

    if (this.pswp) {
      this.pswp.dispatch('zoomLevelsUpdate', {
        zoomLevels: this,
        slideData: this.itemData
      });
    }
  }
  /**
   * Parses user-defined zoom option.
   *
   * @private
   * @param {'initial' | 'secondary' | 'max'} optionPrefix Zoom level option prefix (initial, secondary, max)
   * @returns { number | undefined }
   */


  _parseZoomLevelOption(optionPrefix) {
    const optionName =
    /** @type {'initialZoomLevel' | 'secondaryZoomLevel' | 'maxZoomLevel'} */
    optionPrefix + 'ZoomLevel';
    const optionValue = this.options[optionName];

    if (!optionValue) {
      return;
    }

    if (typeof optionValue === 'function') {
      return optionValue(this);
    }

    if (optionValue === 'fill') {
      return this.fill;
    }

    if (optionValue === 'fit') {
      return this.fit;
    }

    return Number(optionValue);
  }
  /**
   * Get zoom level to which image will be zoomed after double-tap gesture,
   * or when user clicks on zoom icon,
   * or mouse-click on image itself.
   * If you return 1 image will be zoomed to its original size.
   *
   * @private
   * @return {number}
   */


  _getSecondary() {
    let currZoomLevel = this._parseZoomLevelOption('secondary');

    if (currZoomLevel) {
      return currZoomLevel;
    } // 3x of "fit" state, but not larger than original


    currZoomLevel = Math.min(1, this.fit * 3);

    if (this.elementSize && currZoomLevel * this.elementSize.x > MAX_IMAGE_WIDTH) {
      currZoomLevel = MAX_IMAGE_WIDTH / this.elementSize.x;
    }

    return currZoomLevel;
  }
  /**
   * Get initial image zoom level.
   *
   * @private
   * @return {number}
   */


  _getInitial() {
    return this._parseZoomLevelOption('initial') || this.fit;
  }
  /**
   * Maximum zoom level when user zooms
   * via zoom/pinch gesture,
   * via cmd/ctrl-wheel or via trackpad.
   *
   * @private
   * @return {number}
   */


  _getMax() {
    // max zoom level is x4 from "fit state",
    // used for zoom gesture and ctrl/trackpad zoom
    return this._parseZoomLevelOption('max') || Math.max(1, this.fit * 4);
  }

}

/**
 * Lazy-load an image
 * This function is used both by Lightbox and PhotoSwipe core,
 * thus it can be called before dialog is opened.
 *
 * @param {SlideData} itemData Data about the slide
 * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox instance
 * @param {number} index
 * @returns {Content} Image that is being decoded or false.
 */

function lazyLoadData(itemData, instance, index) {
  const content = instance.createContentFromData(itemData, index);
  /** @type {ZoomLevel | undefined} */

  let zoomLevel;
  const {
    options
  } = instance; // We need to know dimensions of the image to preload it,
  // as it might use srcset, and we need to define sizes

  if (options) {
    zoomLevel = new ZoomLevel(options, itemData, -1);
    let viewportSize;

    if (instance.pswp) {
      viewportSize = instance.pswp.viewportSize;
    } else {
      viewportSize = getViewportSize(options, instance);
    }

    const panAreaSize = getPanAreaSize(options, viewportSize, itemData, index);
    zoomLevel.update(content.width, content.height, panAreaSize);
  }

  content.lazyLoad();

  if (zoomLevel) {
    content.setDisplayedSize(Math.ceil(content.width * zoomLevel.initial), Math.ceil(content.height * zoomLevel.initial));
  }

  return content;
}
/**
 * Lazy-loads specific slide.
 * This function is used both by Lightbox and PhotoSwipe core,
 * thus it can be called before dialog is opened.
 *
 * By default, it loads image based on viewport size and initial zoom level.
 *
 * @param {number} index Slide index
 * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox eventable instance
 * @returns {Content | undefined}
 */

function lazyLoadSlide(index, instance) {
  const itemData = instance.getItemData(index);

  if (instance.dispatch('lazyLoadSlide', {
    index,
    itemData
  }).defaultPrevented) {
    return;
  }

  return lazyLoadData(itemData, instance, index);
}

/** @typedef {import("../photoswipe.js").default} PhotoSwipe */

/** @typedef {import("../slide/slide.js").SlideData} SlideData */

/**
 * PhotoSwipe base class that can retrieve data about every slide.
 * Shared by PhotoSwipe Core and PhotoSwipe Lightbox
 */

class PhotoSwipeBase extends Eventable {
  /**
   * Get total number of slides
   *
   * @returns {number}
   */
  getNumItems() {
    var _this$options;

    let numItems = 0;
    const dataSource = (_this$options = this.options) === null || _this$options === void 0 ? void 0 : _this$options.dataSource;

    if (dataSource && 'length' in dataSource) {
      // may be an array or just object with length property
      numItems = dataSource.length;
    } else if (dataSource && 'gallery' in dataSource) {
      // query DOM elements
      if (!dataSource.items) {
        dataSource.items = this._getGalleryDOMElements(dataSource.gallery);
      }

      if (dataSource.items) {
        numItems = dataSource.items.length;
      }
    } // legacy event, before filters were introduced


    const event = this.dispatch('numItems', {
      dataSource,
      numItems
    });
    return this.applyFilters('numItems', event.numItems, dataSource);
  }
  /**
   * @param {SlideData} slideData
   * @param {number} index
   * @returns {Content}
   */


  createContentFromData(slideData, index) {
    return new Content(slideData, this, index);
  }
  /**
   * Get item data by index.
   *
   * "item data" should contain normalized information that PhotoSwipe needs to generate a slide.
   * For example, it may contain properties like
   * `src`, `srcset`, `w`, `h`, which will be used to generate a slide with image.
   *
   * @param {number} index
   * @returns {SlideData}
   */


  getItemData(index) {
    var _this$options2;

    const dataSource = (_this$options2 = this.options) === null || _this$options2 === void 0 ? void 0 : _this$options2.dataSource;
    /** @type {SlideData | HTMLElement} */

    let dataSourceItem = {};

    if (Array.isArray(dataSource)) {
      // Datasource is an array of elements
      dataSourceItem = dataSource[index];
    } else if (dataSource && 'gallery' in dataSource) {
      // dataSource has gallery property,
      // thus it was created by Lightbox, based on
      // gallery and children options
      // query DOM elements
      if (!dataSource.items) {
        dataSource.items = this._getGalleryDOMElements(dataSource.gallery);
      }

      dataSourceItem = dataSource.items[index];
    }

    let itemData = dataSourceItem;

    if (itemData instanceof Element) {
      itemData = this._domElementToItemData(itemData);
    } // Dispatching the itemData event,
    // it's a legacy verion before filters were introduced


    const event = this.dispatch('itemData', {
      itemData: itemData || {},
      index
    });
    return this.applyFilters('itemData', event.itemData, index);
  }
  /**
   * Get array of gallery DOM elements,
   * based on childSelector and gallery element.
   *
   * @param {HTMLElement} galleryElement
   * @returns {HTMLElement[]}
   */


  _getGalleryDOMElements(galleryElement) {
    var _this$options3, _this$options4;

    if ((_this$options3 = this.options) !== null && _this$options3 !== void 0 && _this$options3.children || (_this$options4 = this.options) !== null && _this$options4 !== void 0 && _this$options4.childSelector) {
      return getElementsFromOption(this.options.children, this.options.childSelector, galleryElement) || [];
    }

    return [galleryElement];
  }
  /**
   * Converts DOM element to item data object.
   *
   * @param {HTMLElement} element DOM element
   * @returns {SlideData}
   */


  _domElementToItemData(element) {
    /** @type {SlideData} */
    const itemData = {
      element
    };
    const linkEl =
    /** @type {HTMLAnchorElement} */
    element.tagName === 'A' ? element : element.querySelector('a');

    if (linkEl) {
      // src comes from data-pswp-src attribute,
      // if it's empty link href is used
      itemData.src = linkEl.dataset.pswpSrc || linkEl.href;

      if (linkEl.dataset.pswpSrcset) {
        itemData.srcset = linkEl.dataset.pswpSrcset;
      }

      itemData.width = linkEl.dataset.pswpWidth ? parseInt(linkEl.dataset.pswpWidth, 10) : 0;
      itemData.height = linkEl.dataset.pswpHeight ? parseInt(linkEl.dataset.pswpHeight, 10) : 0; // support legacy w & h properties

      itemData.w = itemData.width;
      itemData.h = itemData.height;

      if (linkEl.dataset.pswpType) {
        itemData.type = linkEl.dataset.pswpType;
      }

      const thumbnailEl = element.querySelector('img');

      if (thumbnailEl) {
        var _thumbnailEl$getAttri;

        // msrc is URL to placeholder image that's displayed before large image is loaded
        // by default it's displayed only for the first slide
        itemData.msrc = thumbnailEl.currentSrc || thumbnailEl.src;
        itemData.alt = (_thumbnailEl$getAttri = thumbnailEl.getAttribute('alt')) !== null && _thumbnailEl$getAttri !== void 0 ? _thumbnailEl$getAttri : '';
      }

      if (linkEl.dataset.pswpCropped || linkEl.dataset.cropped) {
        itemData.thumbCropped = true;
      }
    }

    return this.applyFilters('domItemData', itemData, element, linkEl);
  }
  /**
   * Lazy-load by slide data
   *
   * @param {SlideData} itemData Data about the slide
   * @param {number} index
   * @returns {Content} Image that is being decoded or false.
   */


  lazyLoadData(itemData, index) {
    return lazyLoadData(itemData, this, index);
  }

}

/**
 * @template T
 * @typedef {import('../types.js').Type<T>} Type<T>
 */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../photoswipe.js').DataSource} DataSource */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('../slide/content.js').default} Content */

/** @typedef {import('../core/eventable.js').PhotoSwipeEventsMap} PhotoSwipeEventsMap */

/** @typedef {import('../core/eventable.js').PhotoSwipeFiltersMap} PhotoSwipeFiltersMap */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {import('../core/eventable.js').EventCallback<T>} EventCallback<T>
 */

/**
 * PhotoSwipe Lightbox
 *
 * - If user has unsupported browser it falls back to default browser action (just opens URL)
 * - Binds click event to links that should open PhotoSwipe
 * - parses DOM strcture for PhotoSwipe (retrieves large image URLs and sizes)
 * - Initializes PhotoSwipe
 *
 *
 * Loader options use the same object as PhotoSwipe, and supports such options:
 *
 * gallery - Element | Element[] | NodeList | string selector for the gallery element
 * children - Element | Element[] | NodeList | string selector for the gallery children
 *
 */

class PhotoSwipeLightbox extends PhotoSwipeBase {
  /**
   * @param {PhotoSwipeOptions} [options]
   */
  constructor(options) {
    super();
    /** @type {PhotoSwipeOptions} */

    this.options = options || {};
    this._uid = 0;
    this.shouldOpen = false;
    /**
     * @private
     * @type {Content | undefined}
     */

    this._preloadedContent = undefined;
    this.onThumbnailsClick = this.onThumbnailsClick.bind(this);
  }
  /**
   * Initialize lightbox, should be called only once.
   * It's not included in the main constructor, so you may bind events before it.
   */


  init() {
    // Bind click events to each gallery
    getElementsFromOption(this.options.gallery, this.options.gallerySelector).forEach(galleryElement => {
      galleryElement.addEventListener('click', this.onThumbnailsClick, false);
    });
  }
  /**
   * @param {MouseEvent} e
   */


  onThumbnailsClick(e) {
    // Exit and allow default browser action if:
    if (specialKeyUsed(e) // ... if clicked with a special key (ctrl/cmd...)
    || window.pswp) {
      // ... if PhotoSwipe is already open
      return;
    } // If both clientX and clientY are 0 or not defined,
    // the event is likely triggered by keyboard,
    // so we do not pass the initialPoint
    //
    // Note that some screen readers emulate the mouse position,
    // so it's not the ideal way to detect them.
    //

    /** @type {Point | null} */


    let initialPoint = {
      x: e.clientX,
      y: e.clientY
    };

    if (!initialPoint.x && !initialPoint.y) {
      initialPoint = null;
    }

    let clickedIndex = this.getClickedIndex(e);
    clickedIndex = this.applyFilters('clickedIndex', clickedIndex, e, this);
    /** @type {DataSource} */

    const dataSource = {
      gallery:
      /** @type {HTMLElement} */
      e.currentTarget
    };

    if (clickedIndex >= 0) {
      e.preventDefault();
      this.loadAndOpen(clickedIndex, dataSource, initialPoint);
    }
  }
  /**
   * Get index of gallery item that was clicked.
   *
   * @param {MouseEvent} e click event
   * @returns {number}
   */


  getClickedIndex(e) {
    // legacy option
    if (this.options.getClickedIndexFn) {
      return this.options.getClickedIndexFn.call(this, e);
    }

    const clickedTarget =
    /** @type {HTMLElement} */
    e.target;
    const childElements = getElementsFromOption(this.options.children, this.options.childSelector,
    /** @type {HTMLElement} */
    e.currentTarget);
    const clickedChildIndex = childElements.findIndex(child => child === clickedTarget || child.contains(clickedTarget));

    if (clickedChildIndex !== -1) {
      return clickedChildIndex;
    } else if (this.options.children || this.options.childSelector) {
      // click wasn't on a child element
      return -1;
    } // There is only one item (which is the gallery)


    return 0;
  }
  /**
   * Load and open PhotoSwipe
   *
   * @param {number} index
   * @param {DataSource} [dataSource]
   * @param {Point | null} [initialPoint]
   * @returns {boolean}
   */


  loadAndOpen(index, dataSource, initialPoint) {
    // Check if the gallery is already open
    if (window.pswp || !this.options) {
      return false;
    } // Use the first gallery element if dataSource is not provided


    if (!dataSource && this.options.gallery && this.options.children) {
      const galleryElements = getElementsFromOption(this.options.gallery);

      if (galleryElements[0]) {
        dataSource = {
          gallery: galleryElements[0]
        };
      }
    } // set initial index


    this.options.index = index; // define options for PhotoSwipe constructor

    this.options.initialPointerPos = initialPoint;
    this.shouldOpen = true;
    this.preload(index, dataSource);
    return true;
  }
  /**
   * Load the main module and the slide content by index
   *
   * @param {number} index
   * @param {DataSource} [dataSource]
   */


  preload(index, dataSource) {
    const {
      options
    } = this;

    if (dataSource) {
      options.dataSource = dataSource;
    } // Add the main module

    /** @type {Promise<Type<PhotoSwipe>>[]} */


    const promiseArray = [];
    const pswpModuleType = typeof options.pswpModule;

    if (isPswpClass(options.pswpModule)) {
      promiseArray.push(Promise.resolve(
      /** @type {Type<PhotoSwipe>} */
      options.pswpModule));
    } else if (pswpModuleType === 'string') {
      throw new Error('pswpModule as string is no longer supported');
    } else if (pswpModuleType === 'function') {
      promiseArray.push(
      /** @type {() => Promise<Type<PhotoSwipe>>} */
      options.pswpModule());
    } else {
      throw new Error('pswpModule is not valid');
    } // Add custom-defined promise, if any


    if (typeof options.openPromise === 'function') {
      // allow developers to perform some task before opening
      promiseArray.push(options.openPromise());
    }

    if (options.preloadFirstSlide !== false && index >= 0) {
      this._preloadedContent = lazyLoadSlide(index, this);
    } // Wait till all promises resolve and open PhotoSwipe


    const uid = ++this._uid;
    Promise.all(promiseArray).then(iterableModules => {
      if (this.shouldOpen) {
        const mainModule = iterableModules[0];

        this._openPhotoswipe(mainModule, uid);
      }
    });
  }
  /**
   * @private
   * @param {Type<PhotoSwipe> | { default: Type<PhotoSwipe> }} module
   * @param {number} uid
   */


  _openPhotoswipe(module, uid) {
    // Cancel opening if UID doesn't match the current one
    // (if user clicked on another gallery item before current was loaded).
    //
    // Or if shouldOpen flag is set to false
    // (developer may modify it via public API)
    if (uid !== this._uid && this.shouldOpen) {
      return;
    }

    this.shouldOpen = false; // PhotoSwipe is already open

    if (window.pswp) {
      return;
    }
    /**
     * Pass data to PhotoSwipe and open init
     *
     * @type {PhotoSwipe}
     */


    const pswp = typeof module === 'object' ? new module.default(this.options) // eslint-disable-line
    : new module(this.options); // eslint-disable-line

    this.pswp = pswp;
    window.pswp = pswp; // map listeners from Lightbox to PhotoSwipe Core

    /** @type {(keyof PhotoSwipeEventsMap)[]} */

    Object.keys(this._listeners).forEach(name => {
      var _this$_listeners$name;

      (_this$_listeners$name = this._listeners[name]) === null || _this$_listeners$name === void 0 || _this$_listeners$name.forEach(fn => {
        pswp.on(name,
        /** @type {EventCallback<typeof name>} */
        fn);
      });
    }); // same with filters

    /** @type {(keyof PhotoSwipeFiltersMap)[]} */

    Object.keys(this._filters).forEach(name => {
      var _this$_filters$name;

      (_this$_filters$name = this._filters[name]) === null || _this$_filters$name === void 0 || _this$_filters$name.forEach(filter => {
        pswp.addFilter(name, filter.fn, filter.priority);
      });
    });

    if (this._preloadedContent) {
      pswp.contentLoader.addToCache(this._preloadedContent);
      this._preloadedContent = undefined;
    }

    pswp.on('destroy', () => {
      // clean up public variables
      this.pswp = undefined;
      delete window.pswp;
    });
    pswp.init();
  }
  /**
   * Unbinds all events, closes PhotoSwipe if it's open.
   */


  destroy() {
    var _this$pswp;

    (_this$pswp = this.pswp) === null || _this$pswp === void 0 || _this$pswp.destroy();
    this.shouldOpen = false;
    this._listeners = {};
    getElementsFromOption(this.options.gallery, this.options.gallerySelector).forEach(galleryElement => {
      galleryElement.removeEventListener('click', this.onThumbnailsClick, false);
    });
  }

}

export { PhotoSwipeLightbox as default };
//# sourceMappingURL=photoswipe-lightbox.esm.js.map


=== END OF FILE ===



--- FILE: media/photoswipe/photoswipe-lightbox.esm.min.js ---

/*!
  * PhotoSwipe Lightbox 5.4.4 - https://photoswipe.com
  * (c) 2024 Dmytro Semenov
  */
function t(t,i,s){const h=document.createElement(i);return t&&(h.className=t),s&&s.appendChild(h),h}function i(t,i,s){t.style.width="number"==typeof i?`${i}px`:i,t.style.height="number"==typeof s?`${s}px`:s}const s="idle",h="loading",e="loaded",n="error";function o(t,i,s=document){let h=[];if(t instanceof Element)h=[t];else if(t instanceof NodeList||Array.isArray(t))h=Array.from(t);else{const e="string"==typeof t?t:i;e&&(h=Array.from(s.querySelectorAll(e)))}return h}function r(){return!(!navigator.vendor||!navigator.vendor.match(/apple/i))}class l{constructor(t,i){this.type=t,this.defaultPrevented=!1,i&&Object.assign(this,i)}preventDefault(){this.defaultPrevented=!0}}class a{constructor(i,s){if(this.element=t("pswp__img pswp__img--placeholder",i?"img":"div",s),i){const t=this.element;t.decoding="async",t.alt="",t.src=i,t.setAttribute("role","presentation")}this.element.setAttribute("aria-hidden","true")}setDisplayedSize(t,s){this.element&&("IMG"===this.element.tagName?(i(this.element,250,"auto"),this.element.style.transformOrigin="0 0",this.element.style.transform=function(t,i,s){let h=`translate3d(${t}px,${i||0}px,0)`;return void 0!==s&&(h+=` scale3d(${s},${s},1)`),h}(0,0,t/250)):i(this.element,t,s))}destroy(){var t;null!==(t=this.element)&&void 0!==t&&t.parentNode&&this.element.remove(),this.element=null}}class d{constructor(t,i,h){this.instance=i,this.data=t,this.index=h,this.element=void 0,this.placeholder=void 0,this.slide=void 0,this.displayedImageWidth=0,this.displayedImageHeight=0,this.width=Number(this.data.w)||Number(this.data.width)||0,this.height=Number(this.data.h)||Number(this.data.height)||0,this.isAttached=!1,this.hasSlide=!1,this.isDecoding=!1,this.state=s,this.data.type?this.type=this.data.type:this.data.src?this.type="image":this.type="html",this.instance.dispatch("contentInit",{content:this})}removePlaceholder(){this.placeholder&&!this.keepPlaceholder()&&setTimeout((()=>{this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0)}),1e3)}load(i,s){if(this.slide&&this.usePlaceholder())if(this.placeholder){const t=this.placeholder.element;t&&!t.parentElement&&this.slide.container.prepend(t)}else{const t=this.instance.applyFilters("placeholderSrc",!(!this.data.msrc||!this.slide.isFirstSlide)&&this.data.msrc,this);this.placeholder=new a(t,this.slide.container)}this.element&&!s||this.instance.dispatch("contentLoad",{content:this,isLazy:i}).defaultPrevented||(this.isImageContent()?(this.element=t("pswp__img","img"),this.displayedImageWidth&&this.loadImage(i)):(this.element=t("pswp__content","div"),this.element.innerHTML=this.data.html||""),s&&this.slide&&this.slide.updateContentSize(!0))}loadImage(t){var i,s;if(!this.isImageContent()||!this.element||this.instance.dispatch("contentLoadImage",{content:this,isLazy:t}).defaultPrevented)return;const e=this.element;this.updateSrcsetSizes(),this.data.srcset&&(e.srcset=this.data.srcset),e.src=null!==(i=this.data.src)&&void 0!==i?i:"",e.alt=null!==(s=this.data.alt)&&void 0!==s?s:"",this.state=h,e.complete?this.onLoaded():(e.onload=()=>{this.onLoaded()},e.onerror=()=>{this.onError()})}setSlide(t){this.slide=t,this.hasSlide=!0,this.instance=t.pswp}onLoaded(){this.state=e,this.slide&&this.element&&(this.instance.dispatch("loadComplete",{slide:this.slide,content:this}),this.slide.isActive&&this.slide.heavyAppended&&!this.element.parentNode&&(this.append(),this.slide.updateContentSize(!0)),this.state!==e&&this.state!==n||this.removePlaceholder())}onError(){this.state=n,this.slide&&(this.displayError(),this.instance.dispatch("loadComplete",{slide:this.slide,isError:!0,content:this}),this.instance.dispatch("loadError",{slide:this.slide,content:this}))}isLoading(){return this.instance.applyFilters("isContentLoading",this.state===h,this)}isError(){return this.state===n}isImageContent(){return"image"===this.type}setDisplayedSize(t,s){if(this.element&&(this.placeholder&&this.placeholder.setDisplayedSize(t,s),!this.instance.dispatch("contentResize",{content:this,width:t,height:s}).defaultPrevented&&(i(this.element,t,s),this.isImageContent()&&!this.isError()))){const i=!this.displayedImageWidth&&t;this.displayedImageWidth=t,this.displayedImageHeight=s,i?this.loadImage(!1):this.updateSrcsetSizes(),this.slide&&this.instance.dispatch("imageSizeChange",{slide:this.slide,width:t,height:s,content:this})}}isZoomable(){return this.instance.applyFilters("isContentZoomable",this.isImageContent()&&this.state!==n,this)}updateSrcsetSizes(){if(!this.isImageContent()||!this.element||!this.data.srcset)return;const t=this.element,i=this.instance.applyFilters("srcsetSizesWidth",this.displayedImageWidth,this);(!t.dataset.largestUsedSize||i>parseInt(t.dataset.largestUsedSize,10))&&(t.sizes=i+"px",t.dataset.largestUsedSize=String(i))}usePlaceholder(){return this.instance.applyFilters("useContentPlaceholder",this.isImageContent(),this)}lazyLoad(){this.instance.dispatch("contentLazyLoad",{content:this}).defaultPrevented||this.load(!0)}keepPlaceholder(){return this.instance.applyFilters("isKeepingPlaceholder",this.isLoading(),this)}destroy(){this.hasSlide=!1,this.slide=void 0,this.instance.dispatch("contentDestroy",{content:this}).defaultPrevented||(this.remove(),this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0),this.isImageContent()&&this.element&&(this.element.onload=null,this.element.onerror=null,this.element=void 0))}displayError(){if(this.slide){var i,s;let h=t("pswp__error-msg","div");h.innerText=null!==(i=null===(s=this.instance.options)||void 0===s?void 0:s.errorMsg)&&void 0!==i?i:"",h=this.instance.applyFilters("contentErrorElement",h,this),this.element=t("pswp__content pswp__error-msg-container","div"),this.element.appendChild(h),this.slide.container.innerText="",this.slide.container.appendChild(this.element),this.slide.updateContentSize(!0),this.removePlaceholder()}}append(){if(this.isAttached||!this.element)return;if(this.isAttached=!0,this.state===n)return void this.displayError();if(this.instance.dispatch("contentAppend",{content:this}).defaultPrevented)return;const t="decode"in this.element;this.isImageContent()?t&&this.slide&&(!this.slide.isActive||r())?(this.isDecoding=!0,this.element.decode().catch((()=>{})).finally((()=>{this.isDecoding=!1,this.appendImage()}))):this.appendImage():this.slide&&!this.element.parentNode&&this.slide.container.appendChild(this.element)}activate(){!this.instance.dispatch("contentActivate",{content:this}).defaultPrevented&&this.slide&&(this.isImageContent()&&this.isDecoding&&!r()?this.appendImage():this.isError()&&this.load(!1,!0),this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","false"))}deactivate(){this.instance.dispatch("contentDeactivate",{content:this}),this.slide&&this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","true")}remove(){this.isAttached=!1,this.instance.dispatch("contentRemove",{content:this}).defaultPrevented||(this.element&&this.element.parentNode&&this.element.remove(),this.placeholder&&this.placeholder.element&&this.placeholder.element.remove())}appendImage(){this.isAttached&&(this.instance.dispatch("contentAppendImage",{content:this}).defaultPrevented||(this.slide&&this.element&&!this.element.parentNode&&this.slide.container.appendChild(this.element),this.state!==e&&this.state!==n||this.removePlaceholder()))}}function c(t,i,s,h,e){let n=0;if(i.paddingFn)n=i.paddingFn(s,h,e)[t];else if(i.padding)n=i.padding[t];else{const s="padding"+t[0].toUpperCase()+t.slice(1);i[s]&&(n=i[s])}return Number(n)||0}class u{constructor(t,i,s,h){this.pswp=h,this.options=t,this.itemData=i,this.index=s,this.panAreaSize=null,this.elementSize=null,this.fit=1,this.fill=1,this.vFill=1,this.initial=1,this.secondary=1,this.max=1,this.min=1}update(t,i,s){const h={x:t,y:i};this.elementSize=h,this.panAreaSize=s;const e=s.x/h.x,n=s.y/h.y;this.fit=Math.min(1,e<n?e:n),this.fill=Math.min(1,e>n?e:n),this.vFill=Math.min(1,n),this.initial=this.t(),this.secondary=this.i(),this.max=Math.max(this.initial,this.secondary,this.o()),this.min=Math.min(this.fit,this.initial,this.secondary),this.pswp&&this.pswp.dispatch("zoomLevelsUpdate",{zoomLevels:this,slideData:this.itemData})}l(t){const i=t+"ZoomLevel",s=this.options[i];if(s)return"function"==typeof s?s(this):"fill"===s?this.fill:"fit"===s?this.fit:Number(s)}i(){let t=this.l("secondary");return t||(t=Math.min(1,3*this.fit),this.elementSize&&t*this.elementSize.x>4e3&&(t=4e3/this.elementSize.x),t)}t(){return this.l("initial")||this.fit}o(){return this.l("max")||Math.max(1,4*this.fit)}}function p(t,i,s){const h=i.createContentFromData(t,s);let e;const{options:n}=i;if(n){let o;e=new u(n,t,-1),o=i.pswp?i.pswp.viewportSize:function(t,i){if(t.getViewportSizeFn){const s=t.getViewportSizeFn(t,i);if(s)return s}return{x:document.documentElement.clientWidth,y:window.innerHeight}}(n,i);const r=function(t,i,s,h){return{x:i.x-c("left",t,i,s,h)-c("right",t,i,s,h),y:i.y-c("top",t,i,s,h)-c("bottom",t,i,s,h)}}(n,o,t,s);e.update(h.width,h.height,r)}return h.lazyLoad(),e&&h.setDisplayedSize(Math.ceil(h.width*e.initial),Math.ceil(h.height*e.initial)),h}class v extends class extends class{constructor(){this.u={},this.p={},this.pswp=void 0,this.options=void 0}addFilter(t,i,s=100){var h,e,n;this.p[t]||(this.p[t]=[]),null===(h=this.p[t])||void 0===h||h.push({fn:i,priority:s}),null===(e=this.p[t])||void 0===e||e.sort(((t,i)=>t.priority-i.priority)),null===(n=this.pswp)||void 0===n||n.addFilter(t,i,s)}removeFilter(t,i){this.p[t]&&(this.p[t]=this.p[t].filter((t=>t.fn!==i))),this.pswp&&this.pswp.removeFilter(t,i)}applyFilters(t,...i){var s;return null===(s=this.p[t])||void 0===s||s.forEach((t=>{i[0]=t.fn.apply(this,i)})),i[0]}on(t,i){var s,h;this.u[t]||(this.u[t]=[]),null===(s=this.u[t])||void 0===s||s.push(i),null===(h=this.pswp)||void 0===h||h.on(t,i)}off(t,i){var s;this.u[t]&&(this.u[t]=this.u[t].filter((t=>i!==t))),null===(s=this.pswp)||void 0===s||s.off(t,i)}dispatch(t,i){var s;if(this.pswp)return this.pswp.dispatch(t,i);const h=new l(t,i);return null===(s=this.u[t])||void 0===s||s.forEach((t=>{t.call(this,h)})),h}}{getNumItems(){var t;let i=0;const s=null===(t=this.options)||void 0===t?void 0:t.dataSource;s&&"length"in s?i=s.length:s&&"gallery"in s&&(s.items||(s.items=this.v(s.gallery)),s.items&&(i=s.items.length));const h=this.dispatch("numItems",{dataSource:s,numItems:i});return this.applyFilters("numItems",h.numItems,s)}createContentFromData(t,i){return new d(t,this,i)}getItemData(t){var i;const s=null===(i=this.options)||void 0===i?void 0:i.dataSource;let h={};Array.isArray(s)?h=s[t]:s&&"gallery"in s&&(s.items||(s.items=this.v(s.gallery)),h=s.items[t]);let e=h;e instanceof Element&&(e=this.m(e));const n=this.dispatch("itemData",{itemData:e||{},index:t});return this.applyFilters("itemData",n.itemData,t)}v(t){var i,s;return null!==(i=this.options)&&void 0!==i&&i.children||null!==(s=this.options)&&void 0!==s&&s.childSelector?o(this.options.children,this.options.childSelector,t)||[]:[t]}m(t){const i={element:t},s="A"===t.tagName?t:t.querySelector("a");if(s){i.src=s.dataset.pswpSrc||s.href,s.dataset.pswpSrcset&&(i.srcset=s.dataset.pswpSrcset),i.width=s.dataset.pswpWidth?parseInt(s.dataset.pswpWidth,10):0,i.height=s.dataset.pswpHeight?parseInt(s.dataset.pswpHeight,10):0,i.w=i.width,i.h=i.height,s.dataset.pswpType&&(i.type=s.dataset.pswpType);const e=t.querySelector("img");var h;if(e)i.msrc=e.currentSrc||e.src,i.alt=null!==(h=e.getAttribute("alt"))&&void 0!==h?h:"";(s.dataset.pswpCropped||s.dataset.cropped)&&(i.thumbCropped=!0)}return this.applyFilters("domItemData",i,t,s)}lazyLoadData(t,i){return p(t,this,i)}}{constructor(t){super(),this.options=t||{},this.g=0,this.shouldOpen=!1,this._=void 0,this.onThumbnailsClick=this.onThumbnailsClick.bind(this)}init(){o(this.options.gallery,this.options.gallerySelector).forEach((t=>{t.addEventListener("click",this.onThumbnailsClick,!1)}))}onThumbnailsClick(t){if(function(t){return"button"in t&&1===t.button||t.ctrlKey||t.metaKey||t.altKey||t.shiftKey}(t)||window.pswp)return;let i={x:t.clientX,y:t.clientY};i.x||i.y||(i=null);let s=this.getClickedIndex(t);s=this.applyFilters("clickedIndex",s,t,this);const h={gallery:t.currentTarget};s>=0&&(t.preventDefault(),this.loadAndOpen(s,h,i))}getClickedIndex(t){if(this.options.getClickedIndexFn)return this.options.getClickedIndexFn.call(this,t);const i=t.target,s=o(this.options.children,this.options.childSelector,t.currentTarget).findIndex((t=>t===i||t.contains(i)));return-1!==s?s:this.options.children||this.options.childSelector?-1:0}loadAndOpen(t,i,s){if(window.pswp||!this.options)return!1;if(!i&&this.options.gallery&&this.options.children){const t=o(this.options.gallery);t[0]&&(i={gallery:t[0]})}return this.options.index=t,this.options.initialPointerPos=s,this.shouldOpen=!0,this.preload(t,i),!0}preload(t,i){const{options:s}=this;i&&(s.dataSource=i);const h=[],e=typeof s.pswpModule;if("function"==typeof(n=s.pswpModule)&&n.prototype&&n.prototype.goTo)h.push(Promise.resolve(s.pswpModule));else{if("string"===e)throw new Error("pswpModule as string is no longer supported");if("function"!==e)throw new Error("pswpModule is not valid");h.push(s.pswpModule())}var n;"function"==typeof s.openPromise&&h.push(s.openPromise()),!1!==s.preloadFirstSlide&&t>=0&&(this._=function(t,i){const s=i.getItemData(t);if(!i.dispatch("lazyLoadSlide",{index:t,itemData:s}).defaultPrevented)return p(s,i,t)}(t,this));const o=++this.g;Promise.all(h).then((t=>{if(this.shouldOpen){const i=t[0];this.I(i,o)}}))}I(t,i){if(i!==this.g&&this.shouldOpen)return;if(this.shouldOpen=!1,window.pswp)return;const s="object"==typeof t?new t.default(this.options):new t(this.options);this.pswp=s,window.pswp=s,Object.keys(this.u).forEach((t=>{var i;null===(i=this.u[t])||void 0===i||i.forEach((i=>{s.on(t,i)}))})),Object.keys(this.p).forEach((t=>{var i;null===(i=this.p[t])||void 0===i||i.forEach((i=>{s.addFilter(t,i.fn,i.priority)}))})),this._&&(s.contentLoader.addToCache(this._),this._=void 0),s.on("destroy",(()=>{this.pswp=void 0,delete window.pswp})),s.init()}destroy(){var t;null===(t=this.pswp)||void 0===t||t.destroy(),this.shouldOpen=!1,this.u={},o(this.options.gallery,this.options.gallerySelector).forEach((t=>{t.removeEventListener("click",this.onThumbnailsClick,!1)}))}}export{v as default};


=== END OF FILE ===



--- FILE: media/photoswipe/photoswipe.css ---

/*! PhotoSwipe main CSS by Dmytro Semenov | photoswipe.com */

.pswp {
  --pswp-bg: #000;
  --pswp-placeholder-bg: #222;
  

  --pswp-root-z-index: 100000;
  
  --pswp-preloader-color: rgba(79, 79, 79, 0.4);
  --pswp-preloader-color-secondary: rgba(255, 255, 255, 0.9);
  
  /* defined via js:
  --pswp-transition-duration: 333ms; */
  
  --pswp-icon-color: #fff;
  --pswp-icon-color-secondary: #4f4f4f;
  --pswp-icon-stroke-color: #4f4f4f;
  --pswp-icon-stroke-width: 2px;

  --pswp-error-text-color: var(--pswp-icon-color);
}


/*
	Styles for basic PhotoSwipe (pswp) functionality (sliding area, open/close transitions)
*/

.pswp {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: var(--pswp-root-z-index);
	display: none;
	touch-action: none;
	outline: 0;
	opacity: 0.003;
	contain: layout style size;
	-webkit-tap-highlight-color: rgba(0, 0, 0, 0);
}

/* Prevents focus outline on the root element,
  (it may be focused initially) */
.pswp:focus {
  outline: 0;
}

.pswp * {
  box-sizing: border-box;
}

.pswp img {
  max-width: none;
}

.pswp--open {
	display: block;
}

.pswp,
.pswp__bg {
	transform: translateZ(0);
	will-change: opacity;
}

.pswp__bg {
  opacity: 0.005;
	background: var(--pswp-bg);
}

.pswp,
.pswp__scroll-wrap {
	overflow: hidden;
}

.pswp__scroll-wrap,
.pswp__bg,
.pswp__container,
.pswp__item,
.pswp__content,
.pswp__img,
.pswp__zoom-wrap {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
}

.pswp__img,
.pswp__zoom-wrap {
	width: auto;
	height: auto;
}

.pswp--click-to-zoom.pswp--zoom-allowed .pswp__img {
	cursor: -webkit-zoom-in;
	cursor: -moz-zoom-in;
	cursor: zoom-in;
}

.pswp--click-to-zoom.pswp--zoomed-in .pswp__img {
	cursor: move;
	cursor: -webkit-grab;
	cursor: -moz-grab;
	cursor: grab;
}

.pswp--click-to-zoom.pswp--zoomed-in .pswp__img:active {
  cursor: -webkit-grabbing;
  cursor: -moz-grabbing;
  cursor: grabbing;
}

/* :active to override grabbing cursor */
.pswp--no-mouse-drag.pswp--zoomed-in .pswp__img,
.pswp--no-mouse-drag.pswp--zoomed-in .pswp__img:active,
.pswp__img {
	cursor: -webkit-zoom-out;
	cursor: -moz-zoom-out;
	cursor: zoom-out;
}


/* Prevent selection and tap highlights */
.pswp__container,
.pswp__img,
.pswp__button,
.pswp__counter {
	-webkit-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
	user-select: none;
}

.pswp__item {
	/* z-index for fade transition */
	z-index: 1;
	overflow: hidden;
}

.pswp__hidden {
	display: none !important;
}

/* Allow to click through pswp__content element, but not its children */
.pswp__content {
  pointer-events: none;
}
.pswp__content > * {
  pointer-events: auto;
}


/*

  PhotoSwipe UI

*/

/*
	Error message appears when image is not loaded
	(JS option errorMsg controls markup)
*/
.pswp__error-msg-container {
  display: grid;
}
.pswp__error-msg {
	margin: auto;
	font-size: 1em;
	line-height: 1;
	color: var(--pswp-error-text-color);
}

/*
class pswp__hide-on-close is applied to elements that
should hide (for example fade out) when PhotoSwipe is closed
and show (for example fade in) when PhotoSwipe is opened
 */
.pswp .pswp__hide-on-close {
	opacity: 0.005;
	will-change: opacity;
	transition: opacity var(--pswp-transition-duration) cubic-bezier(0.4, 0, 0.22, 1);
	z-index: 10; /* always overlap slide content */
	pointer-events: none; /* hidden elements should not be clickable */
}

/* class pswp--ui-visible is added when opening or closing transition starts */
.pswp--ui-visible .pswp__hide-on-close {
	opacity: 1;
	pointer-events: auto;
}

/* <button> styles, including css reset */
.pswp__button {
	position: relative;
	display: block;
	width: 50px;
	height: 60px;
	padding: 0;
	margin: 0;
	overflow: hidden;
	cursor: pointer;
	background: none;
	border: 0;
	box-shadow: none;
	opacity: 0.85;
	-webkit-appearance: none;
	-webkit-touch-callout: none;
}

.pswp__button:hover,
.pswp__button:active,
.pswp__button:focus {
  transition: none;
  padding: 0;
  background: none;
  border: 0;
  box-shadow: none;
  opacity: 1;
}

.pswp__button:disabled {
  opacity: 0.3;
  cursor: auto;
}

.pswp__icn {
  fill: var(--pswp-icon-color);
  color: var(--pswp-icon-color-secondary);
}

.pswp__icn {
  position: absolute;
  top: 14px;
  left: 9px;
  width: 32px;
  height: 32px;
  overflow: hidden;
  pointer-events: none;
}

.pswp__icn-shadow {
  stroke: var(--pswp-icon-stroke-color);
  stroke-width: var(--pswp-icon-stroke-width);
  fill: none;
}

.pswp__icn:focus {
	outline: 0;
}

/*
	div element that matches size of large image,
	large image loads on top of it,
	used when msrc is not provided
*/
div.pswp__img--placeholder,
.pswp__img--with-bg {
	background: var(--pswp-placeholder-bg);
}

.pswp__top-bar {
	position: absolute;
	left: 0;
	top: 0;
	width: 100%;
	height: 60px;
	display: flex;
  flex-direction: row;
  justify-content: flex-end;
	z-index: 10;

	/* allow events to pass through top bar itself */
	pointer-events: none !important;
}
.pswp__top-bar > * {
  pointer-events: auto;
  /* this makes transition significantly more smooth,
     even though inner elements are not animated */
  will-change: opacity;
}


/*

  Close button

*/
.pswp__button--close {
  margin-right: 6px;
}


/*

  Arrow buttons

*/
.pswp__button--arrow {
  position: absolute;
  top: 0;
  width: 75px;
  height: 100px;
  top: 50%;
  margin-top: -50px;
}

.pswp__button--arrow:disabled {
  display: none;
  cursor: default;
}

.pswp__button--arrow .pswp__icn {
  top: 50%;
  margin-top: -30px;
  width: 60px;
  height: 60px;
  background: none;
  border-radius: 0;
}

.pswp--one-slide .pswp__button--arrow {
  display: none;
}

/* hide arrows on touch screens */
.pswp--touch .pswp__button--arrow {
  visibility: hidden;
}

/* show arrows only after mouse was used */
.pswp--has_mouse .pswp__button--arrow {
  visibility: visible;
}

.pswp__button--arrow--prev {
  right: auto;
  left: 0px;
}

.pswp__button--arrow--next {
  right: 0px;
}
.pswp__button--arrow--next .pswp__icn {
  left: auto;
  right: 14px;
  /* flip horizontally */
  transform: scale(-1, 1);
}

/*

  Zoom button

*/
.pswp__button--zoom {
  display: none;
}

.pswp--zoom-allowed .pswp__button--zoom {
  display: block;
}

/* "+" => "-" */
.pswp--zoomed-in .pswp__zoom-icn-bar-v {
  display: none;
}


/*

  Loading indicator

*/
.pswp__preloader {
  position: relative;
  overflow: hidden;
  width: 50px;
  height: 60px;
  margin-right: auto;
}

.pswp__preloader .pswp__icn {
  opacity: 0;
  transition: opacity 0.2s linear;
  animation: pswp-clockwise 600ms linear infinite;
}

.pswp__preloader--active .pswp__icn {
  opacity: 0.85;
}

@keyframes pswp-clockwise {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}


/*

  "1 of 10" counter

*/
.pswp__counter {
  height: 30px;
  margin-top: 15px;
  margin-inline-start: 20px;
  font-size: 14px;
  line-height: 30px;
  color: var(--pswp-icon-color);
  text-shadow: 1px 1px 3px var(--pswp-icon-color-secondary);
  opacity: 0.85;
}

.pswp--one-slide .pswp__counter {
  display: none;
}


=== END OF FILE ===



--- FILE: media/photoswipe/photoswipe.esm.js ---

/*!
  * PhotoSwipe 5.4.4 - https://photoswipe.com
  * (c) 2024 Dmytro Semenov
  */
/** @typedef {import('../photoswipe.js').Point} Point */

/**
 * @template {keyof HTMLElementTagNameMap} T
 * @param {string} className
 * @param {T} tagName
 * @param {Node} [appendToEl]
 * @returns {HTMLElementTagNameMap[T]}
 */
function createElement(className, tagName, appendToEl) {
  const el = document.createElement(tagName);

  if (className) {
    el.className = className;
  }

  if (appendToEl) {
    appendToEl.appendChild(el);
  }

  return el;
}
/**
 * @param {Point} p1
 * @param {Point} p2
 * @returns {Point}
 */

function equalizePoints(p1, p2) {
  p1.x = p2.x;
  p1.y = p2.y;

  if (p2.id !== undefined) {
    p1.id = p2.id;
  }

  return p1;
}
/**
 * @param {Point} p
 */

function roundPoint(p) {
  p.x = Math.round(p.x);
  p.y = Math.round(p.y);
}
/**
 * Returns distance between two points.
 *
 * @param {Point} p1
 * @param {Point} p2
 * @returns {number}
 */

function getDistanceBetween(p1, p2) {
  const x = Math.abs(p1.x - p2.x);
  const y = Math.abs(p1.y - p2.y);
  return Math.sqrt(x * x + y * y);
}
/**
 * Whether X and Y positions of points are equal
 *
 * @param {Point} p1
 * @param {Point} p2
 * @returns {boolean}
 */

function pointsEqual(p1, p2) {
  return p1.x === p2.x && p1.y === p2.y;
}
/**
 * The float result between the min and max values.
 *
 * @param {number} val
 * @param {number} min
 * @param {number} max
 * @returns {number}
 */

function clamp(val, min, max) {
  return Math.min(Math.max(val, min), max);
}
/**
 * Get transform string
 *
 * @param {number} x
 * @param {number} [y]
 * @param {number} [scale]
 * @returns {string}
 */

function toTransformString(x, y, scale) {
  let propValue = `translate3d(${x}px,${y || 0}px,0)`;

  if (scale !== undefined) {
    propValue += ` scale3d(${scale},${scale},1)`;
  }

  return propValue;
}
/**
 * Apply transform:translate(x, y) scale(scale) to element
 *
 * @param {HTMLElement} el
 * @param {number} x
 * @param {number} [y]
 * @param {number} [scale]
 */

function setTransform(el, x, y, scale) {
  el.style.transform = toTransformString(x, y, scale);
}
const defaultCSSEasing = 'cubic-bezier(.4,0,.22,1)';
/**
 * Apply CSS transition to element
 *
 * @param {HTMLElement} el
 * @param {string} [prop] CSS property to animate
 * @param {number} [duration] in ms
 * @param {string} [ease] CSS easing function
 */

function setTransitionStyle(el, prop, duration, ease) {
  // inOut: 'cubic-bezier(.4, 0, .22, 1)', // for "toggle state" transitions
  // out: 'cubic-bezier(0, 0, .22, 1)', // for "show" transitions
  // in: 'cubic-bezier(.4, 0, 1, 1)'// for "hide" transitions
  el.style.transition = prop ? `${prop} ${duration}ms ${ease || defaultCSSEasing}` : 'none';
}
/**
 * Apply width and height CSS properties to element
 *
 * @param {HTMLElement} el
 * @param {string | number} w
 * @param {string | number} h
 */

function setWidthHeight(el, w, h) {
  el.style.width = typeof w === 'number' ? `${w}px` : w;
  el.style.height = typeof h === 'number' ? `${h}px` : h;
}
/**
 * @param {HTMLElement} el
 */

function removeTransitionStyle(el) {
  setTransitionStyle(el);
}
/**
 * @param {HTMLImageElement} img
 * @returns {Promise<HTMLImageElement | void>}
 */

function decodeImage(img) {
  if ('decode' in img) {
    return img.decode().catch(() => {});
  }

  if (img.complete) {
    return Promise.resolve(img);
  }

  return new Promise((resolve, reject) => {
    img.onload = () => resolve(img);

    img.onerror = reject;
  });
}
/** @typedef {LOAD_STATE[keyof LOAD_STATE]} LoadState */

/** @type {{ IDLE: 'idle'; LOADING: 'loading'; LOADED: 'loaded'; ERROR: 'error' }} */

const LOAD_STATE = {
  IDLE: 'idle',
  LOADING: 'loading',
  LOADED: 'loaded',
  ERROR: 'error'
};
/**
 * Check if click or keydown event was dispatched
 * with a special key or via mouse wheel.
 *
 * @param {MouseEvent | KeyboardEvent} e
 * @returns {boolean}
 */

function specialKeyUsed(e) {
  return 'button' in e && e.button === 1 || e.ctrlKey || e.metaKey || e.altKey || e.shiftKey;
}
/**
 * Parse `gallery` or `children` options.
 *
 * @param {import('../photoswipe.js').ElementProvider} [option]
 * @param {string} [legacySelector]
 * @param {HTMLElement | Document} [parent]
 * @returns HTMLElement[]
 */

function getElementsFromOption(option, legacySelector, parent = document) {
  /** @type {HTMLElement[]} */
  let elements = [];

  if (option instanceof Element) {
    elements = [option];
  } else if (option instanceof NodeList || Array.isArray(option)) {
    elements = Array.from(option);
  } else {
    const selector = typeof option === 'string' ? option : legacySelector;

    if (selector) {
      elements = Array.from(parent.querySelectorAll(selector));
    }
  }

  return elements;
}
/**
 * Check if browser is Safari
 *
 * @returns {boolean}
 */

function isSafari() {
  return !!(navigator.vendor && navigator.vendor.match(/apple/i));
}

// Detect passive event listener support
let supportsPassive = false;
/* eslint-disable */

try {
  /* @ts-ignore */
  window.addEventListener('test', null, Object.defineProperty({}, 'passive', {
    get: () => {
      supportsPassive = true;
    }
  }));
} catch (e) {}
/* eslint-enable */

/**
 * @typedef {Object} PoolItem
 * @prop {HTMLElement | Window | Document | undefined | null} target
 * @prop {string} type
 * @prop {EventListenerOrEventListenerObject} listener
 * @prop {boolean} [passive]
 */


class DOMEvents {
  constructor() {
    /**
     * @type {PoolItem[]}
     * @private
     */
    this._pool = [];
  }
  /**
   * Adds event listeners
   *
   * @param {PoolItem['target']} target
   * @param {PoolItem['type']} type Can be multiple, separated by space.
   * @param {PoolItem['listener']} listener
   * @param {PoolItem['passive']} [passive]
   */


  add(target, type, listener, passive) {
    this._toggleListener(target, type, listener, passive);
  }
  /**
   * Removes event listeners
   *
   * @param {PoolItem['target']} target
   * @param {PoolItem['type']} type
   * @param {PoolItem['listener']} listener
   * @param {PoolItem['passive']} [passive]
   */


  remove(target, type, listener, passive) {
    this._toggleListener(target, type, listener, passive, true);
  }
  /**
   * Removes all bound events
   */


  removeAll() {
    this._pool.forEach(poolItem => {
      this._toggleListener(poolItem.target, poolItem.type, poolItem.listener, poolItem.passive, true, true);
    });

    this._pool = [];
  }
  /**
   * Adds or removes event
   *
   * @private
   * @param {PoolItem['target']} target
   * @param {PoolItem['type']} type
   * @param {PoolItem['listener']} listener
   * @param {PoolItem['passive']} [passive]
   * @param {boolean} [unbind] Whether the event should be added or removed
   * @param {boolean} [skipPool] Whether events pool should be skipped
   */


  _toggleListener(target, type, listener, passive, unbind, skipPool) {
    if (!target) {
      return;
    }

    const methodName = unbind ? 'removeEventListener' : 'addEventListener';
    const types = type.split(' ');
    types.forEach(eType => {
      if (eType) {
        // Events pool is used to easily unbind all events when PhotoSwipe is closed,
        // so developer doesn't need to do this manually
        if (!skipPool) {
          if (unbind) {
            // Remove from the events pool
            this._pool = this._pool.filter(poolItem => {
              return poolItem.type !== eType || poolItem.listener !== listener || poolItem.target !== target;
            });
          } else {
            // Add to the events pool
            this._pool.push({
              target,
              type: eType,
              listener,
              passive
            });
          }
        } // most PhotoSwipe events call preventDefault,
        // and we do not need browser to scroll the page


        const eventOptions = supportsPassive ? {
          passive: passive || false
        } : false;
        target[methodName](eType, listener, eventOptions);
      }
    });
  }

}

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../core/base.js').default} PhotoSwipeBase */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/**
 * @param {PhotoSwipeOptions} options
 * @param {PhotoSwipeBase} pswp
 * @returns {Point}
 */
function getViewportSize(options, pswp) {
  if (options.getViewportSizeFn) {
    const newViewportSize = options.getViewportSizeFn(options, pswp);

    if (newViewportSize) {
      return newViewportSize;
    }
  }

  return {
    x: document.documentElement.clientWidth,
    // TODO: height on mobile is very incosistent due to toolbar
    // find a way to improve this
    //
    // document.documentElement.clientHeight - doesn't seem to work well
    y: window.innerHeight
  };
}
/**
 * Parses padding option.
 * Supported formats:
 *
 * // Object
 * padding: {
 *  top: 0,
 *  bottom: 0,
 *  left: 0,
 *  right: 0
 * }
 *
 * // A function that returns the object
 * paddingFn: (viewportSize, itemData, index) => {
 *  return {
 *    top: 0,
 *    bottom: 0,
 *    left: 0,
 *    right: 0
 *  };
 * }
 *
 * // Legacy variant
 * paddingLeft: 0,
 * paddingRight: 0,
 * paddingTop: 0,
 * paddingBottom: 0,
 *
 * @param {'left' | 'top' | 'bottom' | 'right'} prop
 * @param {PhotoSwipeOptions} options PhotoSwipe options
 * @param {Point} viewportSize PhotoSwipe viewport size, for example: { x:800, y:600 }
 * @param {SlideData} itemData Data about the slide
 * @param {number} index Slide index
 * @returns {number}
 */

function parsePaddingOption(prop, options, viewportSize, itemData, index) {
  let paddingValue = 0;

  if (options.paddingFn) {
    paddingValue = options.paddingFn(viewportSize, itemData, index)[prop];
  } else if (options.padding) {
    paddingValue = options.padding[prop];
  } else {
    const legacyPropName = 'padding' + prop[0].toUpperCase() + prop.slice(1); // @ts-expect-error

    if (options[legacyPropName]) {
      // @ts-expect-error
      paddingValue = options[legacyPropName];
    }
  }

  return Number(paddingValue) || 0;
}
/**
 * @param {PhotoSwipeOptions} options
 * @param {Point} viewportSize
 * @param {SlideData} itemData
 * @param {number} index
 * @returns {Point}
 */

function getPanAreaSize(options, viewportSize, itemData, index) {
  return {
    x: viewportSize.x - parsePaddingOption('left', options, viewportSize, itemData, index) - parsePaddingOption('right', options, viewportSize, itemData, index),
    y: viewportSize.y - parsePaddingOption('top', options, viewportSize, itemData, index) - parsePaddingOption('bottom', options, viewportSize, itemData, index)
  };
}

/** @typedef {import('./slide.js').default} Slide */

/** @typedef {Record<Axis, number>} Point */

/** @typedef {'x' | 'y'} Axis */

/**
 * Calculates minimum, maximum and initial (center) bounds of a slide
 */

class PanBounds {
  /**
   * @param {Slide} slide
   */
  constructor(slide) {
    this.slide = slide;
    this.currZoomLevel = 1;
    this.center =
    /** @type {Point} */
    {
      x: 0,
      y: 0
    };
    this.max =
    /** @type {Point} */
    {
      x: 0,
      y: 0
    };
    this.min =
    /** @type {Point} */
    {
      x: 0,
      y: 0
    };
  }
  /**
   * _getItemBounds
   *
   * @param {number} currZoomLevel
   */


  update(currZoomLevel) {
    this.currZoomLevel = currZoomLevel;

    if (!this.slide.width) {
      this.reset();
    } else {
      this._updateAxis('x');

      this._updateAxis('y');

      this.slide.pswp.dispatch('calcBounds', {
        slide: this.slide
      });
    }
  }
  /**
   * _calculateItemBoundsForAxis
   *
   * @param {Axis} axis
   */


  _updateAxis(axis) {
    const {
      pswp
    } = this.slide;
    const elSize = this.slide[axis === 'x' ? 'width' : 'height'] * this.currZoomLevel;
    const paddingProp = axis === 'x' ? 'left' : 'top';
    const padding = parsePaddingOption(paddingProp, pswp.options, pswp.viewportSize, this.slide.data, this.slide.index);
    const panAreaSize = this.slide.panAreaSize[axis]; // Default position of element.
    // By default, it is center of viewport:

    this.center[axis] = Math.round((panAreaSize - elSize) / 2) + padding; // maximum pan position

    this.max[axis] = elSize > panAreaSize ? Math.round(panAreaSize - elSize) + padding : this.center[axis]; // minimum pan position

    this.min[axis] = elSize > panAreaSize ? padding : this.center[axis];
  } // _getZeroBounds


  reset() {
    this.center.x = 0;
    this.center.y = 0;
    this.max.x = 0;
    this.max.y = 0;
    this.min.x = 0;
    this.min.y = 0;
  }
  /**
   * Correct pan position if it's beyond the bounds
   *
   * @param {Axis} axis x or y
   * @param {number} panOffset
   * @returns {number}
   */


  correctPan(axis, panOffset) {
    // checkPanBounds
    return clamp(panOffset, this.max[axis], this.min[axis]);
  }

}

const MAX_IMAGE_WIDTH = 4000;
/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/** @typedef {'fit' | 'fill' | number | ((zoomLevelObject: ZoomLevel) => number)} ZoomLevelOption */

/**
 * Calculates zoom levels for specific slide.
 * Depends on viewport size and image size.
 */

class ZoomLevel {
  /**
   * @param {PhotoSwipeOptions} options PhotoSwipe options
   * @param {SlideData} itemData Slide data
   * @param {number} index Slide index
   * @param {PhotoSwipe} [pswp] PhotoSwipe instance, can be undefined if not initialized yet
   */
  constructor(options, itemData, index, pswp) {
    this.pswp = pswp;
    this.options = options;
    this.itemData = itemData;
    this.index = index;
    /** @type { Point | null } */

    this.panAreaSize = null;
    /** @type { Point | null } */

    this.elementSize = null;
    this.fit = 1;
    this.fill = 1;
    this.vFill = 1;
    this.initial = 1;
    this.secondary = 1;
    this.max = 1;
    this.min = 1;
  }
  /**
   * Calculate initial, secondary and maximum zoom level for the specified slide.
   *
   * It should be called when either image or viewport size changes.
   *
   * @param {number} maxWidth
   * @param {number} maxHeight
   * @param {Point} panAreaSize
   */


  update(maxWidth, maxHeight, panAreaSize) {
    /** @type {Point} */
    const elementSize = {
      x: maxWidth,
      y: maxHeight
    };
    this.elementSize = elementSize;
    this.panAreaSize = panAreaSize;
    const hRatio = panAreaSize.x / elementSize.x;
    const vRatio = panAreaSize.y / elementSize.y;
    this.fit = Math.min(1, hRatio < vRatio ? hRatio : vRatio);
    this.fill = Math.min(1, hRatio > vRatio ? hRatio : vRatio); // zoom.vFill defines zoom level of the image
    // when it has 100% of viewport vertical space (height)

    this.vFill = Math.min(1, vRatio);
    this.initial = this._getInitial();
    this.secondary = this._getSecondary();
    this.max = Math.max(this.initial, this.secondary, this._getMax());
    this.min = Math.min(this.fit, this.initial, this.secondary);

    if (this.pswp) {
      this.pswp.dispatch('zoomLevelsUpdate', {
        zoomLevels: this,
        slideData: this.itemData
      });
    }
  }
  /**
   * Parses user-defined zoom option.
   *
   * @private
   * @param {'initial' | 'secondary' | 'max'} optionPrefix Zoom level option prefix (initial, secondary, max)
   * @returns { number | undefined }
   */


  _parseZoomLevelOption(optionPrefix) {
    const optionName =
    /** @type {'initialZoomLevel' | 'secondaryZoomLevel' | 'maxZoomLevel'} */
    optionPrefix + 'ZoomLevel';
    const optionValue = this.options[optionName];

    if (!optionValue) {
      return;
    }

    if (typeof optionValue === 'function') {
      return optionValue(this);
    }

    if (optionValue === 'fill') {
      return this.fill;
    }

    if (optionValue === 'fit') {
      return this.fit;
    }

    return Number(optionValue);
  }
  /**
   * Get zoom level to which image will be zoomed after double-tap gesture,
   * or when user clicks on zoom icon,
   * or mouse-click on image itself.
   * If you return 1 image will be zoomed to its original size.
   *
   * @private
   * @return {number}
   */


  _getSecondary() {
    let currZoomLevel = this._parseZoomLevelOption('secondary');

    if (currZoomLevel) {
      return currZoomLevel;
    } // 3x of "fit" state, but not larger than original


    currZoomLevel = Math.min(1, this.fit * 3);

    if (this.elementSize && currZoomLevel * this.elementSize.x > MAX_IMAGE_WIDTH) {
      currZoomLevel = MAX_IMAGE_WIDTH / this.elementSize.x;
    }

    return currZoomLevel;
  }
  /**
   * Get initial image zoom level.
   *
   * @private
   * @return {number}
   */


  _getInitial() {
    return this._parseZoomLevelOption('initial') || this.fit;
  }
  /**
   * Maximum zoom level when user zooms
   * via zoom/pinch gesture,
   * via cmd/ctrl-wheel or via trackpad.
   *
   * @private
   * @return {number}
   */


  _getMax() {
    // max zoom level is x4 from "fit state",
    // used for zoom gesture and ctrl/trackpad zoom
    return this._parseZoomLevelOption('max') || Math.max(1, this.fit * 4);
  }

}

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */
/**
 * Renders and allows to control a single slide
 */

class Slide {
  /**
   * @param {SlideData} data
   * @param {number} index
   * @param {PhotoSwipe} pswp
   */
  constructor(data, index, pswp) {
    this.data = data;
    this.index = index;
    this.pswp = pswp;
    this.isActive = index === pswp.currIndex;
    this.currentResolution = 0;
    /** @type {Point} */

    this.panAreaSize = {
      x: 0,
      y: 0
    };
    /** @type {Point} */

    this.pan = {
      x: 0,
      y: 0
    };
    this.isFirstSlide = this.isActive && !pswp.opener.isOpen;
    this.zoomLevels = new ZoomLevel(pswp.options, data, index, pswp);
    this.pswp.dispatch('gettingData', {
      slide: this,
      data: this.data,
      index
    });
    this.content = this.pswp.contentLoader.getContentBySlide(this);
    this.container = createElement('pswp__zoom-wrap', 'div');
    /** @type {HTMLElement | null} */

    this.holderElement = null;
    this.currZoomLevel = 1;
    /** @type {number} */

    this.width = this.content.width;
    /** @type {number} */

    this.height = this.content.height;
    this.heavyAppended = false;
    this.bounds = new PanBounds(this);
    this.prevDisplayedWidth = -1;
    this.prevDisplayedHeight = -1;
    this.pswp.dispatch('slideInit', {
      slide: this
    });
  }
  /**
   * If this slide is active/current/visible
   *
   * @param {boolean} isActive
   */


  setIsActive(isActive) {
    if (isActive && !this.isActive) {
      // slide just became active
      this.activate();
    } else if (!isActive && this.isActive) {
      // slide just became non-active
      this.deactivate();
    }
  }
  /**
   * Appends slide content to DOM
   *
   * @param {HTMLElement} holderElement
   */


  append(holderElement) {
    this.holderElement = holderElement;
    this.container.style.transformOrigin = '0 0'; // Slide appended to DOM

    if (!this.data) {
      return;
    }

    this.calculateSize();
    this.load();
    this.updateContentSize();
    this.appendHeavy();
    this.holderElement.appendChild(this.container);
    this.zoomAndPanToInitial();
    this.pswp.dispatch('firstZoomPan', {
      slide: this
    });
    this.applyCurrentZoomPan();
    this.pswp.dispatch('afterSetContent', {
      slide: this
    });

    if (this.isActive) {
      this.activate();
    }
  }

  load() {
    this.content.load(false);
    this.pswp.dispatch('slideLoad', {
      slide: this
    });
  }
  /**
   * Append "heavy" DOM elements
   *
   * This may depend on a type of slide,
   * but generally these are large images.
   */


  appendHeavy() {
    const {
      pswp
    } = this;
    const appendHeavyNearby = true; // todo
    // Avoid appending heavy elements during animations

    if (this.heavyAppended || !pswp.opener.isOpen || pswp.mainScroll.isShifted() || !this.isActive && !appendHeavyNearby) {
      return;
    }

    if (this.pswp.dispatch('appendHeavy', {
      slide: this
    }).defaultPrevented) {
      return;
    }

    this.heavyAppended = true;
    this.content.append();
    this.pswp.dispatch('appendHeavyContent', {
      slide: this
    });
  }
  /**
   * Triggered when this slide is active (selected).
   *
   * If it's part of opening/closing transition -
   * activate() will trigger after the transition is ended.
   */


  activate() {
    this.isActive = true;
    this.appendHeavy();
    this.content.activate();
    this.pswp.dispatch('slideActivate', {
      slide: this
    });
  }
  /**
   * Triggered when this slide becomes inactive.
   *
   * Slide can become inactive only after it was active.
   */


  deactivate() {
    this.isActive = false;
    this.content.deactivate();

    if (this.currZoomLevel !== this.zoomLevels.initial) {
      // allow filtering
      this.calculateSize();
    } // reset zoom level


    this.currentResolution = 0;
    this.zoomAndPanToInitial();
    this.applyCurrentZoomPan();
    this.updateContentSize();
    this.pswp.dispatch('slideDeactivate', {
      slide: this
    });
  }
  /**
   * The slide should destroy itself, it will never be used again.
   * (unbind all events and destroy internal components)
   */


  destroy() {
    this.content.hasSlide = false;
    this.content.remove();
    this.container.remove();
    this.pswp.dispatch('slideDestroy', {
      slide: this
    });
  }

  resize() {
    if (this.currZoomLevel === this.zoomLevels.initial || !this.isActive) {
      // Keep initial zoom level if it was before the resize,
      // as well as when this slide is not active
      // Reset position and scale to original state
      this.calculateSize();
      this.currentResolution = 0;
      this.zoomAndPanToInitial();
      this.applyCurrentZoomPan();
      this.updateContentSize();
    } else {
      // readjust pan position if it's beyond the bounds
      this.calculateSize();
      this.bounds.update(this.currZoomLevel);
      this.panTo(this.pan.x, this.pan.y);
    }
  }
  /**
   * Apply size to current slide content,
   * based on the current resolution and scale.
   *
   * @param {boolean} [force] if size should be updated even if dimensions weren't changed
   */


  updateContentSize(force) {
    // Use initial zoom level
    // if resolution is not defined (user didn't zoom yet)
    const scaleMultiplier = this.currentResolution || this.zoomLevels.initial;

    if (!scaleMultiplier) {
      return;
    }

    const width = Math.round(this.width * scaleMultiplier) || this.pswp.viewportSize.x;
    const height = Math.round(this.height * scaleMultiplier) || this.pswp.viewportSize.y;

    if (!this.sizeChanged(width, height) && !force) {
      return;
    }

    this.content.setDisplayedSize(width, height);
  }
  /**
   * @param {number} width
   * @param {number} height
   */


  sizeChanged(width, height) {
    if (width !== this.prevDisplayedWidth || height !== this.prevDisplayedHeight) {
      this.prevDisplayedWidth = width;
      this.prevDisplayedHeight = height;
      return true;
    }

    return false;
  }
  /** @returns {HTMLImageElement | HTMLDivElement | null | undefined} */


  getPlaceholderElement() {
    var _this$content$placeho;

    return (_this$content$placeho = this.content.placeholder) === null || _this$content$placeho === void 0 ? void 0 : _this$content$placeho.element;
  }
  /**
   * Zoom current slide image to...
   *
   * @param {number} destZoomLevel Destination zoom level.
   * @param {Point} [centerPoint]
   * Transform origin center point, or false if viewport center should be used.
   * @param {number | false} [transitionDuration] Transition duration, may be set to 0.
   * @param {boolean} [ignoreBounds] Minimum and maximum zoom levels will be ignored.
   */


  zoomTo(destZoomLevel, centerPoint, transitionDuration, ignoreBounds) {
    const {
      pswp
    } = this;

    if (!this.isZoomable() || pswp.mainScroll.isShifted()) {
      return;
    }

    pswp.dispatch('beforeZoomTo', {
      destZoomLevel,
      centerPoint,
      transitionDuration
    }); // stop all pan and zoom transitions

    pswp.animations.stopAllPan(); // if (!centerPoint) {
    //   centerPoint = pswp.getViewportCenterPoint();
    // }

    const prevZoomLevel = this.currZoomLevel;

    if (!ignoreBounds) {
      destZoomLevel = clamp(destZoomLevel, this.zoomLevels.min, this.zoomLevels.max);
    } // if (transitionDuration === undefined) {
    //   transitionDuration = this.pswp.options.zoomAnimationDuration;
    // }


    this.setZoomLevel(destZoomLevel);
    this.pan.x = this.calculateZoomToPanOffset('x', centerPoint, prevZoomLevel);
    this.pan.y = this.calculateZoomToPanOffset('y', centerPoint, prevZoomLevel);
    roundPoint(this.pan);

    const finishTransition = () => {
      this._setResolution(destZoomLevel);

      this.applyCurrentZoomPan();
    };

    if (!transitionDuration) {
      finishTransition();
    } else {
      pswp.animations.startTransition({
        isPan: true,
        name: 'zoomTo',
        target: this.container,
        transform: this.getCurrentTransform(),
        onComplete: finishTransition,
        duration: transitionDuration,
        easing: pswp.options.easing
      });
    }
  }
  /**
   * @param {Point} [centerPoint]
   */


  toggleZoom(centerPoint) {
    this.zoomTo(this.currZoomLevel === this.zoomLevels.initial ? this.zoomLevels.secondary : this.zoomLevels.initial, centerPoint, this.pswp.options.zoomAnimationDuration);
  }
  /**
   * Updates zoom level property and recalculates new pan bounds,
   * unlike zoomTo it does not apply transform (use applyCurrentZoomPan)
   *
   * @param {number} currZoomLevel
   */


  setZoomLevel(currZoomLevel) {
    this.currZoomLevel = currZoomLevel;
    this.bounds.update(this.currZoomLevel);
  }
  /**
   * Get pan position after zoom at a given `point`.
   *
   * Always call setZoomLevel(newZoomLevel) beforehand to recalculate
   * pan bounds according to the new zoom level.
   *
   * @param {'x' | 'y'} axis
   * @param {Point} [point]
   * point based on which zoom is performed, usually refers to the current mouse position,
   * if false - viewport center will be used.
   * @param {number} [prevZoomLevel] Zoom level before new zoom was applied.
   * @returns {number}
   */


  calculateZoomToPanOffset(axis, point, prevZoomLevel) {
    const totalPanDistance = this.bounds.max[axis] - this.bounds.min[axis];

    if (totalPanDistance === 0) {
      return this.bounds.center[axis];
    }

    if (!point) {
      point = this.pswp.getViewportCenterPoint();
    }

    if (!prevZoomLevel) {
      prevZoomLevel = this.zoomLevels.initial;
    }

    const zoomFactor = this.currZoomLevel / prevZoomLevel;
    return this.bounds.correctPan(axis, (this.pan[axis] - point[axis]) * zoomFactor + point[axis]);
  }
  /**
   * Apply pan and keep it within bounds.
   *
   * @param {number} panX
   * @param {number} panY
   */


  panTo(panX, panY) {
    this.pan.x = this.bounds.correctPan('x', panX);
    this.pan.y = this.bounds.correctPan('y', panY);
    this.applyCurrentZoomPan();
  }
  /**
   * If the slide in the current state can be panned by the user
   * @returns {boolean}
   */


  isPannable() {
    return Boolean(this.width) && this.currZoomLevel > this.zoomLevels.fit;
  }
  /**
   * If the slide can be zoomed
   * @returns {boolean}
   */


  isZoomable() {
    return Boolean(this.width) && this.content.isZoomable();
  }
  /**
   * Apply transform and scale based on
   * the current pan position (this.pan) and zoom level (this.currZoomLevel)
   */


  applyCurrentZoomPan() {
    this._applyZoomTransform(this.pan.x, this.pan.y, this.currZoomLevel);

    if (this === this.pswp.currSlide) {
      this.pswp.dispatch('zoomPanUpdate', {
        slide: this
      });
    }
  }

  zoomAndPanToInitial() {
    this.currZoomLevel = this.zoomLevels.initial; // pan according to the zoom level

    this.bounds.update(this.currZoomLevel);
    equalizePoints(this.pan, this.bounds.center);
    this.pswp.dispatch('initialZoomPan', {
      slide: this
    });
  }
  /**
   * Set translate and scale based on current resolution
   *
   * @param {number} x
   * @param {number} y
   * @param {number} zoom
   * @private
   */


  _applyZoomTransform(x, y, zoom) {
    zoom /= this.currentResolution || this.zoomLevels.initial;
    setTransform(this.container, x, y, zoom);
  }

  calculateSize() {
    const {
      pswp
    } = this;
    equalizePoints(this.panAreaSize, getPanAreaSize(pswp.options, pswp.viewportSize, this.data, this.index));
    this.zoomLevels.update(this.width, this.height, this.panAreaSize);
    pswp.dispatch('calcSlideSize', {
      slide: this
    });
  }
  /** @returns {string} */


  getCurrentTransform() {
    const scale = this.currZoomLevel / (this.currentResolution || this.zoomLevels.initial);
    return toTransformString(this.pan.x, this.pan.y, scale);
  }
  /**
   * Set resolution and re-render the image.
   *
   * For example, if the real image size is 2000x1500,
   * and resolution is 0.5 - it will be rendered as 1000x750.
   *
   * Image with zoom level 2 and resolution 0.5 is
   * the same as image with zoom level 1 and resolution 1.
   *
   * Used to optimize animations and make
   * sure that browser renders image in the highest quality.
   * Also used by responsive images to load the correct one.
   *
   * @param {number} newResolution
   */


  _setResolution(newResolution) {
    if (newResolution === this.currentResolution) {
      return;
    }

    this.currentResolution = newResolution;
    this.updateContentSize();
    this.pswp.dispatch('resolutionChanged');
  }

}

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('./gestures.js').default} Gestures */

const PAN_END_FRICTION = 0.35;
const VERTICAL_DRAG_FRICTION = 0.6; // 1 corresponds to the third of viewport height

const MIN_RATIO_TO_CLOSE = 0.4; // Minimum speed required to navigate
// to next or previous slide

const MIN_NEXT_SLIDE_SPEED = 0.5;
/**
 * @param {number} initialVelocity
 * @param {number} decelerationRate
 * @returns {number}
 */

function project(initialVelocity, decelerationRate) {
  return initialVelocity * decelerationRate / (1 - decelerationRate);
}
/**
 * Handles single pointer dragging
 */


class DragHandler {
  /**
   * @param {Gestures} gestures
   */
  constructor(gestures) {
    this.gestures = gestures;
    this.pswp = gestures.pswp;
    /** @type {Point} */

    this.startPan = {
      x: 0,
      y: 0
    };
  }

  start() {
    if (this.pswp.currSlide) {
      equalizePoints(this.startPan, this.pswp.currSlide.pan);
    }

    this.pswp.animations.stopAll();
  }

  change() {
    const {
      p1,
      prevP1,
      dragAxis
    } = this.gestures;
    const {
      currSlide
    } = this.pswp;

    if (dragAxis === 'y' && this.pswp.options.closeOnVerticalDrag && currSlide && currSlide.currZoomLevel <= currSlide.zoomLevels.fit && !this.gestures.isMultitouch) {
      // Handle vertical drag to close
      const panY = currSlide.pan.y + (p1.y - prevP1.y);

      if (!this.pswp.dispatch('verticalDrag', {
        panY
      }).defaultPrevented) {
        this._setPanWithFriction('y', panY, VERTICAL_DRAG_FRICTION);

        const bgOpacity = 1 - Math.abs(this._getVerticalDragRatio(currSlide.pan.y));
        this.pswp.applyBgOpacity(bgOpacity);
        currSlide.applyCurrentZoomPan();
      }
    } else {
      const mainScrollChanged = this._panOrMoveMainScroll('x');

      if (!mainScrollChanged) {
        this._panOrMoveMainScroll('y');

        if (currSlide) {
          roundPoint(currSlide.pan);
          currSlide.applyCurrentZoomPan();
        }
      }
    }
  }

  end() {
    const {
      velocity
    } = this.gestures;
    const {
      mainScroll,
      currSlide
    } = this.pswp;
    let indexDiff = 0;
    this.pswp.animations.stopAll(); // Handle main scroll if it's shifted

    if (mainScroll.isShifted()) {
      // Position of the main scroll relative to the viewport
      const mainScrollShiftDiff = mainScroll.x - mainScroll.getCurrSlideX(); // Ratio between 0 and 1:
      // 0 - slide is not visible at all,
      // 0.5 - half of the slide is visible
      // 1 - slide is fully visible

      const currentSlideVisibilityRatio = mainScrollShiftDiff / this.pswp.viewportSize.x; // Go next slide.
      //
      // - if velocity and its direction is matched,
      //   and we see at least tiny part of the next slide
      //
      // - or if we see less than 50% of the current slide
      //   and velocity is close to 0
      //

      if (velocity.x < -MIN_NEXT_SLIDE_SPEED && currentSlideVisibilityRatio < 0 || velocity.x < 0.1 && currentSlideVisibilityRatio < -0.5) {
        // Go to next slide
        indexDiff = 1;
        velocity.x = Math.min(velocity.x, 0);
      } else if (velocity.x > MIN_NEXT_SLIDE_SPEED && currentSlideVisibilityRatio > 0 || velocity.x > -0.1 && currentSlideVisibilityRatio > 0.5) {
        // Go to prev slide
        indexDiff = -1;
        velocity.x = Math.max(velocity.x, 0);
      }

      mainScroll.moveIndexBy(indexDiff, true, velocity.x);
    } // Restore zoom level


    if (currSlide && currSlide.currZoomLevel > currSlide.zoomLevels.max || this.gestures.isMultitouch) {
      this.gestures.zoomLevels.correctZoomPan(true);
    } else {
      // we run two animations instead of one,
      // as each axis has own pan boundaries and thus different spring function
      // (correctZoomPan does not have this functionality,
      //  it animates all properties with single timing function)
      this._finishPanGestureForAxis('x');

      this._finishPanGestureForAxis('y');
    }
  }
  /**
   * @private
   * @param {'x' | 'y'} axis
   */


  _finishPanGestureForAxis(axis) {
    const {
      velocity
    } = this.gestures;
    const {
      currSlide
    } = this.pswp;

    if (!currSlide) {
      return;
    }

    const {
      pan,
      bounds
    } = currSlide;
    const panPos = pan[axis];
    const restoreBgOpacity = this.pswp.bgOpacity < 1 && axis === 'y'; // 0.995 means - scroll view loses 0.5% of its velocity per millisecond
    // Increasing this number will reduce travel distance

    const decelerationRate = 0.995; // 0.99
    // Pan position if there is no bounds

    const projectedPosition = panPos + project(velocity[axis], decelerationRate);

    if (restoreBgOpacity) {
      const vDragRatio = this._getVerticalDragRatio(panPos);

      const projectedVDragRatio = this._getVerticalDragRatio(projectedPosition); // If we are above and moving upwards,
      // or if we are below and moving downwards


      if (vDragRatio < 0 && projectedVDragRatio < -MIN_RATIO_TO_CLOSE || vDragRatio > 0 && projectedVDragRatio > MIN_RATIO_TO_CLOSE) {
        this.pswp.close();
        return;
      }
    } // Pan position with corrected bounds


    const correctedPanPosition = bounds.correctPan(axis, projectedPosition); // Exit if pan position should not be changed
    // or if speed it too low

    if (panPos === correctedPanPosition) {
      return;
    } // Overshoot if the final position is out of pan bounds


    const dampingRatio = correctedPanPosition === projectedPosition ? 1 : 0.82;
    const initialBgOpacity = this.pswp.bgOpacity;
    const totalPanDist = correctedPanPosition - panPos;
    this.pswp.animations.startSpring({
      name: 'panGesture' + axis,
      isPan: true,
      start: panPos,
      end: correctedPanPosition,
      velocity: velocity[axis],
      dampingRatio,
      onUpdate: pos => {
        // Animate opacity of background relative to Y pan position of an image
        if (restoreBgOpacity && this.pswp.bgOpacity < 1) {
          // 0 - start of animation, 1 - end of animation
          const animationProgressRatio = 1 - (correctedPanPosition - pos) / totalPanDist; // We clamp opacity to keep it between 0 and 1.
          // As progress ratio can be larger than 1 due to overshoot,
          // and we do not want to bounce opacity.

          this.pswp.applyBgOpacity(clamp(initialBgOpacity + (1 - initialBgOpacity) * animationProgressRatio, 0, 1));
        }

        pan[axis] = Math.floor(pos);
        currSlide.applyCurrentZoomPan();
      }
    });
  }
  /**
   * Update position of the main scroll,
   * or/and update pan position of the current slide.
   *
   * Should return true if it changes (or can change) main scroll.
   *
   * @private
   * @param {'x' | 'y'} axis
   * @returns {boolean}
   */


  _panOrMoveMainScroll(axis) {
    const {
      p1,
      dragAxis,
      prevP1,
      isMultitouch
    } = this.gestures;
    const {
      currSlide,
      mainScroll
    } = this.pswp;
    const delta = p1[axis] - prevP1[axis];
    const newMainScrollX = mainScroll.x + delta;

    if (!delta || !currSlide) {
      return false;
    } // Always move main scroll if image can not be panned


    if (axis === 'x' && !currSlide.isPannable() && !isMultitouch) {
      mainScroll.moveTo(newMainScrollX, true);
      return true; // changed main scroll
    }

    const {
      bounds
    } = currSlide;
    const newPan = currSlide.pan[axis] + delta;

    if (this.pswp.options.allowPanToNext && dragAxis === 'x' && axis === 'x' && !isMultitouch) {
      const currSlideMainScrollX = mainScroll.getCurrSlideX(); // Position of the main scroll relative to the viewport

      const mainScrollShiftDiff = mainScroll.x - currSlideMainScrollX;
      const isLeftToRight = delta > 0;
      const isRightToLeft = !isLeftToRight;

      if (newPan > bounds.min[axis] && isLeftToRight) {
        // Panning from left to right, beyond the left edge
        // Wether the image was at minimum pan position (or less)
        // when this drag gesture started.
        // Minimum pan position refers to the left edge of the image.
        const wasAtMinPanPosition = bounds.min[axis] <= this.startPan[axis];

        if (wasAtMinPanPosition) {
          mainScroll.moveTo(newMainScrollX, true);
          return true;
        } else {
          this._setPanWithFriction(axis, newPan); //currSlide.pan[axis] = newPan;

        }
      } else if (newPan < bounds.max[axis] && isRightToLeft) {
        // Paning from right to left, beyond the right edge
        // Maximum pan position refers to the right edge of the image.
        const wasAtMaxPanPosition = this.startPan[axis] <= bounds.max[axis];

        if (wasAtMaxPanPosition) {
          mainScroll.moveTo(newMainScrollX, true);
          return true;
        } else {
          this._setPanWithFriction(axis, newPan); //currSlide.pan[axis] = newPan;

        }
      } else {
        // If main scroll is shifted
        if (mainScrollShiftDiff !== 0) {
          // If main scroll is shifted right
          if (mainScrollShiftDiff > 0
          /*&& isRightToLeft*/
          ) {
            mainScroll.moveTo(Math.max(newMainScrollX, currSlideMainScrollX), true);
            return true;
          } else if (mainScrollShiftDiff < 0
          /*&& isLeftToRight*/
          ) {
            // Main scroll is shifted left (Position is less than 0 comparing to the viewport 0)
            mainScroll.moveTo(Math.min(newMainScrollX, currSlideMainScrollX), true);
            return true;
          }
        } else {
          // We are within pan bounds, so just pan
          this._setPanWithFriction(axis, newPan);
        }
      }
    } else {
      if (axis === 'y') {
        // Do not pan vertically if main scroll is shifted o
        if (!mainScroll.isShifted() && bounds.min.y !== bounds.max.y) {
          this._setPanWithFriction(axis, newPan);
        }
      } else {
        this._setPanWithFriction(axis, newPan);
      }
    }

    return false;
  } // If we move above - the ratio is negative
  // If we move below the ratio is positive

  /**
   * Relation between pan Y position and third of viewport height.
   *
   * When we are at initial position (center bounds) - the ratio is 0,
   * if position is shifted upwards - the ratio is negative,
   * if position is shifted downwards - the ratio is positive.
   *
   * @private
   * @param {number} panY The current pan Y position.
   * @returns {number}
   */


  _getVerticalDragRatio(panY) {
    var _this$pswp$currSlide$, _this$pswp$currSlide;

    return (panY - ((_this$pswp$currSlide$ = (_this$pswp$currSlide = this.pswp.currSlide) === null || _this$pswp$currSlide === void 0 ? void 0 : _this$pswp$currSlide.bounds.center.y) !== null && _this$pswp$currSlide$ !== void 0 ? _this$pswp$currSlide$ : 0)) / (this.pswp.viewportSize.y / 3);
  }
  /**
   * Set pan position of the current slide.
   * Apply friction if the position is beyond the pan bounds,
   * or if custom friction is defined.
   *
   * @private
   * @param {'x' | 'y'} axis
   * @param {number} potentialPan
   * @param {number} [customFriction] (0.1 - 1)
   */


  _setPanWithFriction(axis, potentialPan, customFriction) {
    const {
      currSlide
    } = this.pswp;

    if (!currSlide) {
      return;
    }

    const {
      pan,
      bounds
    } = currSlide;
    const correctedPan = bounds.correctPan(axis, potentialPan); // If we are out of pan bounds

    if (correctedPan !== potentialPan || customFriction) {
      const delta = Math.round(potentialPan - pan[axis]);
      pan[axis] += delta * (customFriction || PAN_END_FRICTION);
    } else {
      pan[axis] = potentialPan;
    }
  }

}

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {import('./gestures.js').default} Gestures */

const UPPER_ZOOM_FRICTION = 0.05;
const LOWER_ZOOM_FRICTION = 0.15;
/**
 * Get center point between two points
 *
 * @param {Point} p
 * @param {Point} p1
 * @param {Point} p2
 * @returns {Point}
 */

function getZoomPointsCenter(p, p1, p2) {
  p.x = (p1.x + p2.x) / 2;
  p.y = (p1.y + p2.y) / 2;
  return p;
}

class ZoomHandler {
  /**
   * @param {Gestures} gestures
   */
  constructor(gestures) {
    this.gestures = gestures;
    /**
     * @private
     * @type {Point}
     */

    this._startPan = {
      x: 0,
      y: 0
    };
    /**
     * @private
     * @type {Point}
     */

    this._startZoomPoint = {
      x: 0,
      y: 0
    };
    /**
     * @private
     * @type {Point}
     */

    this._zoomPoint = {
      x: 0,
      y: 0
    };
    /** @private */

    this._wasOverFitZoomLevel = false;
    /** @private */

    this._startZoomLevel = 1;
  }

  start() {
    const {
      currSlide
    } = this.gestures.pswp;

    if (currSlide) {
      this._startZoomLevel = currSlide.currZoomLevel;
      equalizePoints(this._startPan, currSlide.pan);
    }

    this.gestures.pswp.animations.stopAllPan();
    this._wasOverFitZoomLevel = false;
  }

  change() {
    const {
      p1,
      startP1,
      p2,
      startP2,
      pswp
    } = this.gestures;
    const {
      currSlide
    } = pswp;

    if (!currSlide) {
      return;
    }

    const minZoomLevel = currSlide.zoomLevels.min;
    const maxZoomLevel = currSlide.zoomLevels.max;

    if (!currSlide.isZoomable() || pswp.mainScroll.isShifted()) {
      return;
    }

    getZoomPointsCenter(this._startZoomPoint, startP1, startP2);
    getZoomPointsCenter(this._zoomPoint, p1, p2);

    let currZoomLevel = 1 / getDistanceBetween(startP1, startP2) * getDistanceBetween(p1, p2) * this._startZoomLevel; // slightly over the zoom.fit


    if (currZoomLevel > currSlide.zoomLevels.initial + currSlide.zoomLevels.initial / 15) {
      this._wasOverFitZoomLevel = true;
    }

    if (currZoomLevel < minZoomLevel) {
      if (pswp.options.pinchToClose && !this._wasOverFitZoomLevel && this._startZoomLevel <= currSlide.zoomLevels.initial) {
        // fade out background if zooming out
        const bgOpacity = 1 - (minZoomLevel - currZoomLevel) / (minZoomLevel / 1.2);

        if (!pswp.dispatch('pinchClose', {
          bgOpacity
        }).defaultPrevented) {
          pswp.applyBgOpacity(bgOpacity);
        }
      } else {
        // Apply the friction if zoom level is below the min
        currZoomLevel = minZoomLevel - (minZoomLevel - currZoomLevel) * LOWER_ZOOM_FRICTION;
      }
    } else if (currZoomLevel > maxZoomLevel) {
      // Apply the friction if zoom level is above the max
      currZoomLevel = maxZoomLevel + (currZoomLevel - maxZoomLevel) * UPPER_ZOOM_FRICTION;
    }

    currSlide.pan.x = this._calculatePanForZoomLevel('x', currZoomLevel);
    currSlide.pan.y = this._calculatePanForZoomLevel('y', currZoomLevel);
    currSlide.setZoomLevel(currZoomLevel);
    currSlide.applyCurrentZoomPan();
  }

  end() {
    const {
      pswp
    } = this.gestures;
    const {
      currSlide
    } = pswp;

    if ((!currSlide || currSlide.currZoomLevel < currSlide.zoomLevels.initial) && !this._wasOverFitZoomLevel && pswp.options.pinchToClose) {
      pswp.close();
    } else {
      this.correctZoomPan();
    }
  }
  /**
   * @private
   * @param {'x' | 'y'} axis
   * @param {number} currZoomLevel
   * @returns {number}
   */


  _calculatePanForZoomLevel(axis, currZoomLevel) {
    const zoomFactor = currZoomLevel / this._startZoomLevel;
    return this._zoomPoint[axis] - (this._startZoomPoint[axis] - this._startPan[axis]) * zoomFactor;
  }
  /**
   * Correct currZoomLevel and pan if they are
   * beyond minimum or maximum values.
   * With animation.
   *
   * @param {boolean} [ignoreGesture]
   * Wether gesture coordinates should be ignored when calculating destination pan position.
   */


  correctZoomPan(ignoreGesture) {
    const {
      pswp
    } = this.gestures;
    const {
      currSlide
    } = pswp;

    if (!(currSlide !== null && currSlide !== void 0 && currSlide.isZoomable())) {
      return;
    }

    if (this._zoomPoint.x === 0) {
      ignoreGesture = true;
    }

    const prevZoomLevel = currSlide.currZoomLevel;
    /** @type {number} */

    let destinationZoomLevel;
    let currZoomLevelNeedsChange = true;

    if (prevZoomLevel < currSlide.zoomLevels.initial) {
      destinationZoomLevel = currSlide.zoomLevels.initial; // zoom to min
    } else if (prevZoomLevel > currSlide.zoomLevels.max) {
      destinationZoomLevel = currSlide.zoomLevels.max; // zoom to max
    } else {
      currZoomLevelNeedsChange = false;
      destinationZoomLevel = prevZoomLevel;
    }

    const initialBgOpacity = pswp.bgOpacity;
    const restoreBgOpacity = pswp.bgOpacity < 1;
    const initialPan = equalizePoints({
      x: 0,
      y: 0
    }, currSlide.pan);
    let destinationPan = equalizePoints({
      x: 0,
      y: 0
    }, initialPan);

    if (ignoreGesture) {
      this._zoomPoint.x = 0;
      this._zoomPoint.y = 0;
      this._startZoomPoint.x = 0;
      this._startZoomPoint.y = 0;
      this._startZoomLevel = prevZoomLevel;
      equalizePoints(this._startPan, initialPan);
    }

    if (currZoomLevelNeedsChange) {
      destinationPan = {
        x: this._calculatePanForZoomLevel('x', destinationZoomLevel),
        y: this._calculatePanForZoomLevel('y', destinationZoomLevel)
      };
    } // set zoom level, so pan bounds are updated according to it


    currSlide.setZoomLevel(destinationZoomLevel);
    destinationPan = {
      x: currSlide.bounds.correctPan('x', destinationPan.x),
      y: currSlide.bounds.correctPan('y', destinationPan.y)
    }; // return zoom level and its bounds to initial

    currSlide.setZoomLevel(prevZoomLevel);
    const panNeedsChange = !pointsEqual(destinationPan, initialPan);

    if (!panNeedsChange && !currZoomLevelNeedsChange && !restoreBgOpacity) {
      // update resolution after gesture
      currSlide._setResolution(destinationZoomLevel);

      currSlide.applyCurrentZoomPan(); // nothing to animate

      return;
    }

    pswp.animations.stopAllPan();
    pswp.animations.startSpring({
      isPan: true,
      start: 0,
      end: 1000,
      velocity: 0,
      dampingRatio: 1,
      naturalFrequency: 40,
      onUpdate: now => {
        now /= 1000; // 0 - start, 1 - end

        if (panNeedsChange || currZoomLevelNeedsChange) {
          if (panNeedsChange) {
            currSlide.pan.x = initialPan.x + (destinationPan.x - initialPan.x) * now;
            currSlide.pan.y = initialPan.y + (destinationPan.y - initialPan.y) * now;
          }

          if (currZoomLevelNeedsChange) {
            const newZoomLevel = prevZoomLevel + (destinationZoomLevel - prevZoomLevel) * now;
            currSlide.setZoomLevel(newZoomLevel);
          }

          currSlide.applyCurrentZoomPan();
        } // Restore background opacity


        if (restoreBgOpacity && pswp.bgOpacity < 1) {
          // We clamp opacity to keep it between 0 and 1.
          // As progress ratio can be larger than 1 due to overshoot,
          // and we do not want to bounce opacity.
          pswp.applyBgOpacity(clamp(initialBgOpacity + (1 - initialBgOpacity) * now, 0, 1));
        }
      },
      onComplete: () => {
        // update resolution after transition ends
        currSlide._setResolution(destinationZoomLevel);

        currSlide.applyCurrentZoomPan();
      }
    });
  }

}

/**
 * @template {string} T
 * @template {string} P
 * @typedef {import('../types.js').AddPostfix<T, P>} AddPostfix<T, P>
 */

/** @typedef {import('./gestures.js').default} Gestures */

/** @typedef {import('../photoswipe.js').Point} Point */

/** @typedef {'imageClick' | 'bgClick' | 'tap' | 'doubleTap'} Actions */

/**
 * Whether the tap was performed on the main slide
 * (rather than controls or caption).
 *
 * @param {PointerEvent} event
 * @returns {boolean}
 */
function didTapOnMainContent(event) {
  return !!
  /** @type {HTMLElement} */
  event.target.closest('.pswp__container');
}
/**
 * Tap, double-tap handler.
 */


class TapHandler {
  /**
   * @param {Gestures} gestures
   */
  constructor(gestures) {
    this.gestures = gestures;
  }
  /**
   * @param {Point} point
   * @param {PointerEvent} originalEvent
   */


  click(point, originalEvent) {
    const targetClassList =
    /** @type {HTMLElement} */
    originalEvent.target.classList;
    const isImageClick = targetClassList.contains('pswp__img');
    const isBackgroundClick = targetClassList.contains('pswp__item') || targetClassList.contains('pswp__zoom-wrap');

    if (isImageClick) {
      this._doClickOrTapAction('imageClick', point, originalEvent);
    } else if (isBackgroundClick) {
      this._doClickOrTapAction('bgClick', point, originalEvent);
    }
  }
  /**
   * @param {Point} point
   * @param {PointerEvent} originalEvent
   */


  tap(point, originalEvent) {
    if (didTapOnMainContent(originalEvent)) {
      this._doClickOrTapAction('tap', point, originalEvent);
    }
  }
  /**
   * @param {Point} point
   * @param {PointerEvent} originalEvent
   */


  doubleTap(point, originalEvent) {
    if (didTapOnMainContent(originalEvent)) {
      this._doClickOrTapAction('doubleTap', point, originalEvent);
    }
  }
  /**
   * @private
   * @param {Actions} actionName
   * @param {Point} point
   * @param {PointerEvent} originalEvent
   */


  _doClickOrTapAction(actionName, point, originalEvent) {
    var _this$gestures$pswp$e;

    const {
      pswp
    } = this.gestures;
    const {
      currSlide
    } = pswp;
    const actionFullName =
    /** @type {AddPostfix<Actions, 'Action'>} */
    actionName + 'Action';
    const optionValue = pswp.options[actionFullName];

    if (pswp.dispatch(actionFullName, {
      point,
      originalEvent
    }).defaultPrevented) {
      return;
    }

    if (typeof optionValue === 'function') {
      optionValue.call(pswp, point, originalEvent);
      return;
    }

    switch (optionValue) {
      case 'close':
      case 'next':
        pswp[optionValue]();
        break;

      case 'zoom':
        currSlide === null || currSlide === void 0 || currSlide.toggleZoom(point);
        break;

      case 'zoom-or-close':
        // by default click zooms current image,
        // if it can not be zoomed - gallery will be closed
        if (currSlide !== null && currSlide !== void 0 && currSlide.isZoomable() && currSlide.zoomLevels.secondary !== currSlide.zoomLevels.initial) {
          currSlide.toggleZoom(point);
        } else if (pswp.options.clickToCloseNonZoomable) {
          pswp.close();
        }

        break;

      case 'toggle-controls':
        (_this$gestures$pswp$e = this.gestures.pswp.element) === null || _this$gestures$pswp$e === void 0 || _this$gestures$pswp$e.classList.toggle('pswp--ui-visible'); // if (_controlsVisible) {
        //   _ui.hideControls();
        // } else {
        //   _ui.showControls();
        // }

        break;
    }
  }

}

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').Point} Point */
// How far should user should drag
// until we can determine that the gesture is swipe and its direction

const AXIS_SWIPE_HYSTERISIS = 10; //const PAN_END_FRICTION = 0.35;

const DOUBLE_TAP_DELAY = 300; // ms

const MIN_TAP_DISTANCE = 25; // px

/**
 * Gestures class bind touch, pointer or mouse events
 * and emits drag to drag-handler and zoom events zoom-handler.
 *
 * Drag and zoom events are emited in requestAnimationFrame,
 * and only when one of pointers was actually changed.
 */

class Gestures {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    /** @type {'x' | 'y' | null} */

    this.dragAxis = null; // point objects are defined once and reused
    // PhotoSwipe keeps track only of two pointers, others are ignored

    /** @type {Point} */

    this.p1 = {
      x: 0,
      y: 0
    }; // the first pressed pointer

    /** @type {Point} */

    this.p2 = {
      x: 0,
      y: 0
    }; // the second pressed pointer

    /** @type {Point} */

    this.prevP1 = {
      x: 0,
      y: 0
    };
    /** @type {Point} */

    this.prevP2 = {
      x: 0,
      y: 0
    };
    /** @type {Point} */

    this.startP1 = {
      x: 0,
      y: 0
    };
    /** @type {Point} */

    this.startP2 = {
      x: 0,
      y: 0
    };
    /** @type {Point} */

    this.velocity = {
      x: 0,
      y: 0
    };
    /** @type {Point}
     * @private
     */

    this._lastStartP1 = {
      x: 0,
      y: 0
    };
    /** @type {Point}
     * @private
     */

    this._intervalP1 = {
      x: 0,
      y: 0
    };
    /** @private */

    this._numActivePoints = 0;
    /** @type {Point[]}
     * @private
     */

    this._ongoingPointers = [];
    /** @private */

    this._touchEventEnabled = 'ontouchstart' in window;
    /** @private */

    this._pointerEventEnabled = !!window.PointerEvent;
    this.supportsTouch = this._touchEventEnabled || this._pointerEventEnabled && navigator.maxTouchPoints > 1;
    /** @private */

    this._numActivePoints = 0;
    /** @private */

    this._intervalTime = 0;
    /** @private */

    this._velocityCalculated = false;
    this.isMultitouch = false;
    this.isDragging = false;
    this.isZooming = false;
    /** @type {number | null} */

    this.raf = null;
    /** @type {NodeJS.Timeout | null}
     * @private
     */

    this._tapTimer = null;

    if (!this.supportsTouch) {
      // disable pan to next slide for non-touch devices
      pswp.options.allowPanToNext = false;
    }

    this.drag = new DragHandler(this);
    this.zoomLevels = new ZoomHandler(this);
    this.tapHandler = new TapHandler(this);
    pswp.on('bindEvents', () => {
      pswp.events.add(pswp.scrollWrap, 'click',
      /** @type EventListener */
      this._onClick.bind(this));

      if (this._pointerEventEnabled) {
        this._bindEvents('pointer', 'down', 'up', 'cancel');
      } else if (this._touchEventEnabled) {
        this._bindEvents('touch', 'start', 'end', 'cancel'); // In previous versions we also bound mouse event here,
        // in case device supports both touch and mouse events,
        // but newer versions of browsers now support PointerEvent.
        // on iOS10 if you bind touchmove/end after touchstart,
        // and you don't preventDefault touchstart (which PhotoSwipe does),
        // preventDefault will have no effect on touchmove and touchend.
        // Unless you bind it previously.


        if (pswp.scrollWrap) {
          pswp.scrollWrap.ontouchmove = () => {};

          pswp.scrollWrap.ontouchend = () => {};
        }
      } else {
        this._bindEvents('mouse', 'down', 'up');
      }
    });
  }
  /**
   * @private
   * @param {'mouse' | 'touch' | 'pointer'} pref
   * @param {'down' | 'start'} down
   * @param {'up' | 'end'} up
   * @param {'cancel'} [cancel]
   */


  _bindEvents(pref, down, up, cancel) {
    const {
      pswp
    } = this;
    const {
      events
    } = pswp;
    const cancelEvent = cancel ? pref + cancel : '';
    events.add(pswp.scrollWrap, pref + down,
    /** @type EventListener */
    this.onPointerDown.bind(this));
    events.add(window, pref + 'move',
    /** @type EventListener */
    this.onPointerMove.bind(this));
    events.add(window, pref + up,
    /** @type EventListener */
    this.onPointerUp.bind(this));

    if (cancelEvent) {
      events.add(pswp.scrollWrap, cancelEvent,
      /** @type EventListener */
      this.onPointerUp.bind(this));
    }
  }
  /**
   * @param {PointerEvent} e
   */


  onPointerDown(e) {
    // We do not call preventDefault for touch events
    // to allow browser to show native dialog on longpress
    // (the one that allows to save image or open it in new tab).
    //
    // Desktop Safari allows to drag images when preventDefault isn't called on mousedown,
    // even though preventDefault IS called on mousemove. That's why we preventDefault mousedown.
    const isMousePointer = e.type === 'mousedown' || e.pointerType === 'mouse'; // Allow dragging only via left mouse button.
    // http://www.quirksmode.org/js/events_properties.html
    // https://developer.mozilla.org/en-US/docs/Web/API/event.button

    if (isMousePointer && e.button > 0) {
      return;
    }

    const {
      pswp
    } = this; // if PhotoSwipe is opening or closing

    if (!pswp.opener.isOpen) {
      e.preventDefault();
      return;
    }

    if (pswp.dispatch('pointerDown', {
      originalEvent: e
    }).defaultPrevented) {
      return;
    }

    if (isMousePointer) {
      pswp.mouseDetected(); // preventDefault mouse event to prevent
      // browser image drag feature

      this._preventPointerEventBehaviour(e, 'down');
    }

    pswp.animations.stopAll();

    this._updatePoints(e, 'down');

    if (this._numActivePoints === 1) {
      this.dragAxis = null; // we need to store initial point to determine the main axis,
      // drag is activated only after the axis is determined

      equalizePoints(this.startP1, this.p1);
    }

    if (this._numActivePoints > 1) {
      // Tap or double tap should not trigger if more than one pointer
      this._clearTapTimer();

      this.isMultitouch = true;
    } else {
      this.isMultitouch = false;
    }
  }
  /**
   * @param {PointerEvent} e
   */


  onPointerMove(e) {
    this._preventPointerEventBehaviour(e, 'move');

    if (!this._numActivePoints) {
      return;
    }

    this._updatePoints(e, 'move');

    if (this.pswp.dispatch('pointerMove', {
      originalEvent: e
    }).defaultPrevented) {
      return;
    }

    if (this._numActivePoints === 1 && !this.isDragging) {
      if (!this.dragAxis) {
        this._calculateDragDirection();
      } // Drag axis was detected, emit drag.start


      if (this.dragAxis && !this.isDragging) {
        if (this.isZooming) {
          this.isZooming = false;
          this.zoomLevels.end();
        }

        this.isDragging = true;

        this._clearTapTimer(); // Tap can not trigger after drag
        // Adjust starting point


        this._updateStartPoints();

        this._intervalTime = Date.now(); //this._startTime = this._intervalTime;

        this._velocityCalculated = false;
        equalizePoints(this._intervalP1, this.p1);
        this.velocity.x = 0;
        this.velocity.y = 0;
        this.drag.start();

        this._rafStopLoop();

        this._rafRenderLoop();
      }
    } else if (this._numActivePoints > 1 && !this.isZooming) {
      this._finishDrag();

      this.isZooming = true; // Adjust starting points

      this._updateStartPoints();

      this.zoomLevels.start();

      this._rafStopLoop();

      this._rafRenderLoop();
    }
  }
  /**
   * @private
   */


  _finishDrag() {
    if (this.isDragging) {
      this.isDragging = false; // Try to calculate velocity,
      // if it wasn't calculated yet in drag.change

      if (!this._velocityCalculated) {
        this._updateVelocity(true);
      }

      this.drag.end();
      this.dragAxis = null;
    }
  }
  /**
   * @param {PointerEvent} e
   */


  onPointerUp(e) {
    if (!this._numActivePoints) {
      return;
    }

    this._updatePoints(e, 'up');

    if (this.pswp.dispatch('pointerUp', {
      originalEvent: e
    }).defaultPrevented) {
      return;
    }

    if (this._numActivePoints === 0) {
      this._rafStopLoop();

      if (this.isDragging) {
        this._finishDrag();
      } else if (!this.isZooming && !this.isMultitouch) {
        //this.zoomLevels.correctZoomPan();
        this._finishTap(e);
      }
    }

    if (this._numActivePoints < 2 && this.isZooming) {
      this.isZooming = false;
      this.zoomLevels.end();

      if (this._numActivePoints === 1) {
        // Since we have 1 point left, we need to reinitiate drag
        this.dragAxis = null;

        this._updateStartPoints();
      }
    }
  }
  /**
   * @private
   */


  _rafRenderLoop() {
    if (this.isDragging || this.isZooming) {
      this._updateVelocity();

      if (this.isDragging) {
        // make sure that pointer moved since the last update
        if (!pointsEqual(this.p1, this.prevP1)) {
          this.drag.change();
        }
      } else
        /* if (this.isZooming) */
        {
          if (!pointsEqual(this.p1, this.prevP1) || !pointsEqual(this.p2, this.prevP2)) {
            this.zoomLevels.change();
          }
        }

      this._updatePrevPoints();

      this.raf = requestAnimationFrame(this._rafRenderLoop.bind(this));
    }
  }
  /**
   * Update velocity at 50ms interval
   *
   * @private
   * @param {boolean} [force]
   */


  _updateVelocity(force) {
    const time = Date.now();
    const duration = time - this._intervalTime;

    if (duration < 50 && !force) {
      return;
    }

    this.velocity.x = this._getVelocity('x', duration);
    this.velocity.y = this._getVelocity('y', duration);
    this._intervalTime = time;
    equalizePoints(this._intervalP1, this.p1);
    this._velocityCalculated = true;
  }
  /**
   * @private
   * @param {PointerEvent} e
   */


  _finishTap(e) {
    const {
      mainScroll
    } = this.pswp; // Do not trigger tap events if main scroll is shifted

    if (mainScroll.isShifted()) {
      // restore main scroll position
      // (usually happens if stopped in the middle of animation)
      mainScroll.moveIndexBy(0, true);
      return;
    } // Do not trigger tap for touchcancel or pointercancel


    if (e.type.indexOf('cancel') > 0) {
      return;
    } // Trigger click instead of tap for mouse events


    if (e.type === 'mouseup' || e.pointerType === 'mouse') {
      this.tapHandler.click(this.startP1, e);
      return;
    } // Disable delay if there is no doubleTapAction


    const tapDelay = this.pswp.options.doubleTapAction ? DOUBLE_TAP_DELAY : 0; // If tapTimer is defined - we tapped recently,
    // check if the current tap is close to the previous one,
    // if yes - trigger double tap

    if (this._tapTimer) {
      this._clearTapTimer(); // Check if two taps were more or less on the same place


      if (getDistanceBetween(this._lastStartP1, this.startP1) < MIN_TAP_DISTANCE) {
        this.tapHandler.doubleTap(this.startP1, e);
      }
    } else {
      equalizePoints(this._lastStartP1, this.startP1);
      this._tapTimer = setTimeout(() => {
        this.tapHandler.tap(this.startP1, e);

        this._clearTapTimer();
      }, tapDelay);
    }
  }
  /**
   * @private
   */


  _clearTapTimer() {
    if (this._tapTimer) {
      clearTimeout(this._tapTimer);
      this._tapTimer = null;
    }
  }
  /**
   * Get velocity for axis
   *
   * @private
   * @param {'x' | 'y'} axis
   * @param {number} duration
   * @returns {number}
   */


  _getVelocity(axis, duration) {
    // displacement is like distance, but can be negative.
    const displacement = this.p1[axis] - this._intervalP1[axis];

    if (Math.abs(displacement) > 1 && duration > 5) {
      return displacement / duration;
    }

    return 0;
  }
  /**
   * @private
   */


  _rafStopLoop() {
    if (this.raf) {
      cancelAnimationFrame(this.raf);
      this.raf = null;
    }
  }
  /**
   * @private
   * @param {PointerEvent} e
   * @param {'up' | 'down' | 'move'} pointerType Normalized pointer type
   */


  _preventPointerEventBehaviour(e, pointerType) {
    const preventPointerEvent = this.pswp.applyFilters('preventPointerEvent', true, e, pointerType);

    if (preventPointerEvent) {
      e.preventDefault();
    }
  }
  /**
   * Parses and normalizes points from the touch, mouse or pointer event.
   * Updates p1 and p2.
   *
   * @private
   * @param {PointerEvent | TouchEvent} e
   * @param {'up' | 'down' | 'move'} pointerType Normalized pointer type
   */


  _updatePoints(e, pointerType) {
    if (this._pointerEventEnabled) {
      const pointerEvent =
      /** @type {PointerEvent} */
      e; // Try to find the current pointer in ongoing pointers by its ID

      const pointerIndex = this._ongoingPointers.findIndex(ongoingPointer => {
        return ongoingPointer.id === pointerEvent.pointerId;
      });

      if (pointerType === 'up' && pointerIndex > -1) {
        // release the pointer - remove it from ongoing
        this._ongoingPointers.splice(pointerIndex, 1);
      } else if (pointerType === 'down' && pointerIndex === -1) {
        // add new pointer
        this._ongoingPointers.push(this._convertEventPosToPoint(pointerEvent, {
          x: 0,
          y: 0
        }));
      } else if (pointerIndex > -1) {
        // update existing pointer
        this._convertEventPosToPoint(pointerEvent, this._ongoingPointers[pointerIndex]);
      }

      this._numActivePoints = this._ongoingPointers.length; // update points that PhotoSwipe uses
      // to calculate position and scale

      if (this._numActivePoints > 0) {
        equalizePoints(this.p1, this._ongoingPointers[0]);
      }

      if (this._numActivePoints > 1) {
        equalizePoints(this.p2, this._ongoingPointers[1]);
      }
    } else {
      const touchEvent =
      /** @type {TouchEvent} */
      e;
      this._numActivePoints = 0;

      if (touchEvent.type.indexOf('touch') > -1) {
        // Touch Event
        // https://developer.mozilla.org/en-US/docs/Web/API/TouchEvent
        if (touchEvent.touches && touchEvent.touches.length > 0) {
          this._convertEventPosToPoint(touchEvent.touches[0], this.p1);

          this._numActivePoints++;

          if (touchEvent.touches.length > 1) {
            this._convertEventPosToPoint(touchEvent.touches[1], this.p2);

            this._numActivePoints++;
          }
        }
      } else {
        // Mouse Event
        this._convertEventPosToPoint(
        /** @type {PointerEvent} */
        e, this.p1);

        if (pointerType === 'up') {
          // clear all points on mouseup
          this._numActivePoints = 0;
        } else {
          this._numActivePoints++;
        }
      }
    }
  }
  /** update points that were used during previous rAF tick
   * @private
   */


  _updatePrevPoints() {
    equalizePoints(this.prevP1, this.p1);
    equalizePoints(this.prevP2, this.p2);
  }
  /** update points at the start of gesture
   * @private
   */


  _updateStartPoints() {
    equalizePoints(this.startP1, this.p1);
    equalizePoints(this.startP2, this.p2);

    this._updatePrevPoints();
  }
  /** @private */


  _calculateDragDirection() {
    if (this.pswp.mainScroll.isShifted()) {
      // if main scroll position is shifted – direction is always horizontal
      this.dragAxis = 'x';
    } else {
      // calculate delta of the last touchmove tick
      const diff = Math.abs(this.p1.x - this.startP1.x) - Math.abs(this.p1.y - this.startP1.y);

      if (diff !== 0) {
        // check if pointer was shifted horizontally or vertically
        const axisToCheck = diff > 0 ? 'x' : 'y';

        if (Math.abs(this.p1[axisToCheck] - this.startP1[axisToCheck]) >= AXIS_SWIPE_HYSTERISIS) {
          this.dragAxis = axisToCheck;
        }
      }
    }
  }
  /**
   * Converts touch, pointer or mouse event
   * to PhotoSwipe point.
   *
   * @private
   * @param {Touch | PointerEvent} e
   * @param {Point} p
   * @returns {Point}
   */


  _convertEventPosToPoint(e, p) {
    p.x = e.pageX - this.pswp.offset.x;
    p.y = e.pageY - this.pswp.offset.y;

    if ('pointerId' in e) {
      p.id = e.pointerId;
    } else if (e.identifier !== undefined) {
      p.id = e.identifier;
    }

    return p;
  }
  /**
   * @private
   * @param {PointerEvent} e
   */


  _onClick(e) {
    // Do not allow click event to pass through after drag
    if (this.pswp.mainScroll.isShifted()) {
      e.preventDefault();
      e.stopPropagation();
    }
  }

}

/** @typedef {import('./photoswipe.js').default} PhotoSwipe */

/** @typedef {import('./slide/slide.js').default} Slide */

/** @typedef {{ el: HTMLDivElement; slide?: Slide }} ItemHolder */

const MAIN_SCROLL_END_FRICTION = 0.35; // const MIN_SWIPE_TRANSITION_DURATION = 250;
// const MAX_SWIPE_TRABSITION_DURATION = 500;
// const DEFAULT_SWIPE_TRANSITION_DURATION = 333;

/**
 * Handles movement of the main scrolling container
 * (for example, it repositions when user swipes left or right).
 *
 * Also stores its state.
 */

class MainScroll {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    this.x = 0;
    this.slideWidth = 0;
    /** @private */

    this._currPositionIndex = 0;
    /** @private */

    this._prevPositionIndex = 0;
    /** @private */

    this._containerShiftIndex = -1;
    /** @type {ItemHolder[]} */

    this.itemHolders = [];
  }
  /**
   * Position the scroller and slide containers
   * according to viewport size.
   *
   * @param {boolean} [resizeSlides] Whether slides content should resized
   */


  resize(resizeSlides) {
    const {
      pswp
    } = this;
    const newSlideWidth = Math.round(pswp.viewportSize.x + pswp.viewportSize.x * pswp.options.spacing); // Mobile browsers might trigger a resize event during a gesture.
    // (due to toolbar appearing or hiding).
    // Avoid re-adjusting main scroll position if width wasn't changed

    const slideWidthChanged = newSlideWidth !== this.slideWidth;

    if (slideWidthChanged) {
      this.slideWidth = newSlideWidth;
      this.moveTo(this.getCurrSlideX());
    }

    this.itemHolders.forEach((itemHolder, index) => {
      if (slideWidthChanged) {
        setTransform(itemHolder.el, (index + this._containerShiftIndex) * this.slideWidth);
      }

      if (resizeSlides && itemHolder.slide) {
        itemHolder.slide.resize();
      }
    });
  }
  /**
   * Reset X position of the main scroller to zero
   */


  resetPosition() {
    // Position on the main scroller (offset)
    // it is independent from slide index
    this._currPositionIndex = 0;
    this._prevPositionIndex = 0; // This will force recalculation of size on next resize()

    this.slideWidth = 0; // _containerShiftIndex*viewportSize will give you amount of transform of the current slide

    this._containerShiftIndex = -1;
  }
  /**
   * Create and append array of three items
   * that hold data about slides in DOM
   */


  appendHolders() {
    this.itemHolders = []; // append our three slide holders -
    // previous, current, and next

    for (let i = 0; i < 3; i++) {
      const el = createElement('pswp__item', 'div', this.pswp.container);
      el.setAttribute('role', 'group');
      el.setAttribute('aria-roledescription', 'slide');
      el.setAttribute('aria-hidden', 'true'); // hide nearby item holders until initial zoom animation finishes (to avoid extra Paints)

      el.style.display = i === 1 ? 'block' : 'none';
      this.itemHolders.push({
        el //index: -1

      });
    }
  }
  /**
   * Whether the main scroll can be horizontally swiped to the next or previous slide.
   * @returns {boolean}
   */


  canBeSwiped() {
    return this.pswp.getNumItems() > 1;
  }
  /**
   * Move main scroll by X amount of slides.
   * For example:
   *   `-1` will move to the previous slide,
   *    `0` will reset the scroll position of the current slide,
   *    `3` will move three slides forward
   *
   * If loop option is enabled - index will be automatically looped too,
   * (for example `-1` will move to the last slide of the gallery).
   *
   * @param {number} diff
   * @param {boolean} [animate]
   * @param {number} [velocityX]
   * @returns {boolean} whether index was changed or not
   */


  moveIndexBy(diff, animate, velocityX) {
    const {
      pswp
    } = this;
    let newIndex = pswp.potentialIndex + diff;
    const numSlides = pswp.getNumItems();

    if (pswp.canLoop()) {
      newIndex = pswp.getLoopedIndex(newIndex);
      const distance = (diff + numSlides) % numSlides;

      if (distance <= numSlides / 2) {
        // go forward
        diff = distance;
      } else {
        // go backwards
        diff = distance - numSlides;
      }
    } else {
      if (newIndex < 0) {
        newIndex = 0;
      } else if (newIndex >= numSlides) {
        newIndex = numSlides - 1;
      }

      diff = newIndex - pswp.potentialIndex;
    }

    pswp.potentialIndex = newIndex;
    this._currPositionIndex -= diff;
    pswp.animations.stopMainScroll();
    const destinationX = this.getCurrSlideX();

    if (!animate) {
      this.moveTo(destinationX);
      this.updateCurrItem();
    } else {
      pswp.animations.startSpring({
        isMainScroll: true,
        start: this.x,
        end: destinationX,
        velocity: velocityX || 0,
        naturalFrequency: 30,
        dampingRatio: 1,
        //0.7,
        onUpdate: x => {
          this.moveTo(x);
        },
        onComplete: () => {
          this.updateCurrItem();
          pswp.appendHeavy();
        }
      });
      let currDiff = pswp.potentialIndex - pswp.currIndex;

      if (pswp.canLoop()) {
        const currDistance = (currDiff + numSlides) % numSlides;

        if (currDistance <= numSlides / 2) {
          // go forward
          currDiff = currDistance;
        } else {
          // go backwards
          currDiff = currDistance - numSlides;
        }
      } // Force-append new slides during transition
      // if difference between slides is more than 1


      if (Math.abs(currDiff) > 1) {
        this.updateCurrItem();
      }
    }

    return Boolean(diff);
  }
  /**
   * X position of the main scroll for the current slide
   * (ignores position during dragging)
   * @returns {number}
   */


  getCurrSlideX() {
    return this.slideWidth * this._currPositionIndex;
  }
  /**
   * Whether scroll position is shifted.
   * For example, it will return true if the scroll is being dragged or animated.
   * @returns {boolean}
   */


  isShifted() {
    return this.x !== this.getCurrSlideX();
  }
  /**
   * Update slides X positions and set their content
   */


  updateCurrItem() {
    var _this$itemHolders$;

    const {
      pswp
    } = this;
    const positionDifference = this._prevPositionIndex - this._currPositionIndex;

    if (!positionDifference) {
      return;
    }

    this._prevPositionIndex = this._currPositionIndex;
    pswp.currIndex = pswp.potentialIndex;
    let diffAbs = Math.abs(positionDifference);
    /** @type {ItemHolder | undefined} */

    let tempHolder;

    if (diffAbs >= 3) {
      this._containerShiftIndex += positionDifference + (positionDifference > 0 ? -3 : 3);
      diffAbs = 3; // If slides are changed by 3 screens or more - clean up previous slides

      this.itemHolders.forEach(itemHolder => {
        var _itemHolder$slide;

        (_itemHolder$slide = itemHolder.slide) === null || _itemHolder$slide === void 0 || _itemHolder$slide.destroy();
        itemHolder.slide = undefined;
      });
    }

    for (let i = 0; i < diffAbs; i++) {
      if (positionDifference > 0) {
        tempHolder = this.itemHolders.shift();

        if (tempHolder) {
          this.itemHolders[2] = tempHolder; // move first to last

          this._containerShiftIndex++;
          setTransform(tempHolder.el, (this._containerShiftIndex + 2) * this.slideWidth);
          pswp.setContent(tempHolder, pswp.currIndex - diffAbs + i + 2);
        }
      } else {
        tempHolder = this.itemHolders.pop();

        if (tempHolder) {
          this.itemHolders.unshift(tempHolder); // move last to first

          this._containerShiftIndex--;
          setTransform(tempHolder.el, this._containerShiftIndex * this.slideWidth);
          pswp.setContent(tempHolder, pswp.currIndex + diffAbs - i - 2);
        }
      }
    } // Reset transfrom every 50ish navigations in one direction.
    //
    // Otherwise transform will keep growing indefinitely,
    // which might cause issues as browsers have a maximum transform limit.
    // I wasn't able to reach it, but just to be safe.
    // This should not cause noticable lag.


    if (Math.abs(this._containerShiftIndex) > 50 && !this.isShifted()) {
      this.resetPosition();
      this.resize();
    } // Pan transition might be running (and consntantly updating pan position)


    pswp.animations.stopAllPan();
    this.itemHolders.forEach((itemHolder, i) => {
      if (itemHolder.slide) {
        // Slide in the 2nd holder is always active
        itemHolder.slide.setIsActive(i === 1);
      }
    });
    pswp.currSlide = (_this$itemHolders$ = this.itemHolders[1]) === null || _this$itemHolders$ === void 0 ? void 0 : _this$itemHolders$.slide;
    pswp.contentLoader.updateLazy(positionDifference);

    if (pswp.currSlide) {
      pswp.currSlide.applyCurrentZoomPan();
    }

    pswp.dispatch('change');
  }
  /**
   * Move the X position of the main scroll container
   *
   * @param {number} x
   * @param {boolean} [dragging]
   */


  moveTo(x, dragging) {
    if (!this.pswp.canLoop() && dragging) {
      // Apply friction
      let newSlideIndexOffset = (this.slideWidth * this._currPositionIndex - x) / this.slideWidth;
      newSlideIndexOffset += this.pswp.currIndex;
      const delta = Math.round(x - this.x);

      if (newSlideIndexOffset < 0 && delta > 0 || newSlideIndexOffset >= this.pswp.getNumItems() - 1 && delta < 0) {
        x = this.x + delta * MAIN_SCROLL_END_FRICTION;
      }
    }

    this.x = x;

    if (this.pswp.container) {
      setTransform(this.pswp.container, x);
    }

    this.pswp.dispatch('moveMainScroll', {
      x,
      dragging: dragging !== null && dragging !== void 0 ? dragging : false
    });
  }

}

/** @typedef {import('./photoswipe.js').default} PhotoSwipe */

/**
 * @template T
 * @typedef {import('./types.js').Methods<T>} Methods<T>
 */

const KeyboardKeyCodesMap = {
  Escape: 27,
  z: 90,
  ArrowLeft: 37,
  ArrowUp: 38,
  ArrowRight: 39,
  ArrowDown: 40,
  Tab: 9
};
/**
 * @template {keyof KeyboardKeyCodesMap} T
 * @param {T} key
 * @param {boolean} isKeySupported
 * @returns {T | number | undefined}
 */

const getKeyboardEventKey = (key, isKeySupported) => {
  return isKeySupported ? key : KeyboardKeyCodesMap[key];
};
/**
 * - Manages keyboard shortcuts.
 * - Helps trap focus within photoswipe.
 */


class Keyboard {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    /** @private */

    this._wasFocused = false;
    pswp.on('bindEvents', () => {
      if (pswp.options.trapFocus) {
        // Dialog was likely opened by keyboard if initial point is not defined
        if (!pswp.options.initialPointerPos) {
          // focus causes layout,
          // which causes lag during the animation,
          // that's why we delay it until the opener transition ends
          this._focusRoot();
        }

        pswp.events.add(document, 'focusin',
        /** @type EventListener */
        this._onFocusIn.bind(this));
      }

      pswp.events.add(document, 'keydown',
      /** @type EventListener */
      this._onKeyDown.bind(this));
    });
    const lastActiveElement =
    /** @type {HTMLElement} */
    document.activeElement;
    pswp.on('destroy', () => {
      if (pswp.options.returnFocus && lastActiveElement && this._wasFocused) {
        lastActiveElement.focus();
      }
    });
  }
  /** @private */


  _focusRoot() {
    if (!this._wasFocused && this.pswp.element) {
      this.pswp.element.focus();
      this._wasFocused = true;
    }
  }
  /**
   * @private
   * @param {KeyboardEvent} e
   */


  _onKeyDown(e) {
    const {
      pswp
    } = this;

    if (pswp.dispatch('keydown', {
      originalEvent: e
    }).defaultPrevented) {
      return;
    }

    if (specialKeyUsed(e)) {
      // don't do anything if special key pressed
      // to prevent from overriding default browser actions
      // for example, in Chrome on Mac cmd+arrow-left returns to previous page
      return;
    }
    /** @type {Methods<PhotoSwipe> | undefined} */


    let keydownAction;
    /** @type {'x' | 'y' | undefined} */

    let axis;
    let isForward = false;
    const isKeySupported = ('key' in e);

    switch (isKeySupported ? e.key : e.keyCode) {
      case getKeyboardEventKey('Escape', isKeySupported):
        if (pswp.options.escKey) {
          keydownAction = 'close';
        }

        break;

      case getKeyboardEventKey('z', isKeySupported):
        keydownAction = 'toggleZoom';
        break;

      case getKeyboardEventKey('ArrowLeft', isKeySupported):
        axis = 'x';
        break;

      case getKeyboardEventKey('ArrowUp', isKeySupported):
        axis = 'y';
        break;

      case getKeyboardEventKey('ArrowRight', isKeySupported):
        axis = 'x';
        isForward = true;
        break;

      case getKeyboardEventKey('ArrowDown', isKeySupported):
        isForward = true;
        axis = 'y';
        break;

      case getKeyboardEventKey('Tab', isKeySupported):
        this._focusRoot();

        break;
    } // if left/right/top/bottom key


    if (axis) {
      // prevent page scroll
      e.preventDefault();
      const {
        currSlide
      } = pswp;

      if (pswp.options.arrowKeys && axis === 'x' && pswp.getNumItems() > 1) {
        keydownAction = isForward ? 'next' : 'prev';
      } else if (currSlide && currSlide.currZoomLevel > currSlide.zoomLevels.fit) {
        // up/down arrow keys pan the image vertically
        // left/right arrow keys pan horizontally.
        // Unless there is only one image,
        // or arrowKeys option is disabled
        currSlide.pan[axis] += isForward ? -80 : 80;
        currSlide.panTo(currSlide.pan.x, currSlide.pan.y);
      }
    }

    if (keydownAction) {
      e.preventDefault(); // @ts-ignore

      pswp[keydownAction]();
    }
  }
  /**
   * Trap focus inside photoswipe
   *
   * @private
   * @param {FocusEvent} e
   */


  _onFocusIn(e) {
    const {
      template
    } = this.pswp;

    if (template && document !== e.target && template !== e.target && !template.contains(
    /** @type {Node} */
    e.target)) {
      // focus root element
      template.focus();
    }
  }

}

const DEFAULT_EASING = 'cubic-bezier(.4,0,.22,1)';
/** @typedef {import('./animations.js').SharedAnimationProps} SharedAnimationProps */

/** @typedef {Object} DefaultCssAnimationProps
 *
 * @prop {HTMLElement} target
 * @prop {number} [duration]
 * @prop {string} [easing]
 * @prop {string} [transform]
 * @prop {string} [opacity]
 * */

/** @typedef {SharedAnimationProps & DefaultCssAnimationProps} CssAnimationProps */

/**
 * Runs CSS transition.
 */

class CSSAnimation {
  /**
   * onComplete can be unpredictable, be careful about current state
   *
   * @param {CssAnimationProps} props
   */
  constructor(props) {
    var _props$prop;

    this.props = props;
    const {
      target,
      onComplete,
      transform,
      onFinish = () => {},
      duration = 333,
      easing = DEFAULT_EASING
    } = props;
    this.onFinish = onFinish; // support only transform and opacity

    const prop = transform ? 'transform' : 'opacity';
    const propValue = (_props$prop = props[prop]) !== null && _props$prop !== void 0 ? _props$prop : '';
    /** @private */

    this._target = target;
    /** @private */

    this._onComplete = onComplete;
    /** @private */

    this._finished = false;
    /** @private */

    this._onTransitionEnd = this._onTransitionEnd.bind(this); // Using timeout hack to make sure that animation
    // starts even if the animated property was changed recently,
    // otherwise transitionend might not fire or transition won't start.
    // https://drafts.csswg.org/css-transitions/#starting
    //
    // ¯\_(ツ)_/¯

    /** @private */

    this._helperTimeout = setTimeout(() => {
      setTransitionStyle(target, prop, duration, easing);
      this._helperTimeout = setTimeout(() => {
        target.addEventListener('transitionend', this._onTransitionEnd, false);
        target.addEventListener('transitioncancel', this._onTransitionEnd, false); // Safari occasionally does not emit transitionend event
        // if element property was modified during the transition,
        // which may be caused by resize or third party component,
        // using timeout as a safety fallback

        this._helperTimeout = setTimeout(() => {
          this._finalizeAnimation();
        }, duration + 500);
        target.style[prop] = propValue;
      }, 30); // Do not reduce this number
    }, 0);
  }
  /**
   * @private
   * @param {TransitionEvent} e
   */


  _onTransitionEnd(e) {
    if (e.target === this._target) {
      this._finalizeAnimation();
    }
  }
  /**
   * @private
   */


  _finalizeAnimation() {
    if (!this._finished) {
      this._finished = true;
      this.onFinish();

      if (this._onComplete) {
        this._onComplete();
      }
    }
  } // Destroy is called automatically onFinish


  destroy() {
    if (this._helperTimeout) {
      clearTimeout(this._helperTimeout);
    }

    removeTransitionStyle(this._target);

    this._target.removeEventListener('transitionend', this._onTransitionEnd, false);

    this._target.removeEventListener('transitioncancel', this._onTransitionEnd, false);

    if (!this._finished) {
      this._finalizeAnimation();
    }
  }

}

const DEFAULT_NATURAL_FREQUENCY = 12;
const DEFAULT_DAMPING_RATIO = 0.75;
/**
 * Spring easing helper
 */

class SpringEaser {
  /**
   * @param {number} initialVelocity Initial velocity, px per ms.
   *
   * @param {number} [dampingRatio]
   * Determines how bouncy animation will be.
   * From 0 to 1, 0 - always overshoot, 1 - do not overshoot.
   * "overshoot" refers to part of animation that
   * goes beyond the final value.
   *
   * @param {number} [naturalFrequency]
   * Determines how fast animation will slow down.
   * The higher value - the stiffer the transition will be,
   * and the faster it will slow down.
   * Recommended value from 10 to 50
   */
  constructor(initialVelocity, dampingRatio, naturalFrequency) {
    this.velocity = initialVelocity * 1000; // convert to "pixels per second"
    // https://en.wikipedia.org/wiki/Damping_ratio

    this._dampingRatio = dampingRatio || DEFAULT_DAMPING_RATIO; // https://en.wikipedia.org/wiki/Natural_frequency

    this._naturalFrequency = naturalFrequency || DEFAULT_NATURAL_FREQUENCY;
    this._dampedFrequency = this._naturalFrequency;

    if (this._dampingRatio < 1) {
      this._dampedFrequency *= Math.sqrt(1 - this._dampingRatio * this._dampingRatio);
    }
  }
  /**
   * @param {number} deltaPosition Difference between current and end position of the animation
   * @param {number} deltaTime Frame duration in milliseconds
   *
   * @returns {number} Displacement, relative to the end position.
   */


  easeFrame(deltaPosition, deltaTime) {
    // Inspired by Apple Webkit and Android spring function implementation
    // https://en.wikipedia.org/wiki/Oscillation
    // https://en.wikipedia.org/wiki/Damping_ratio
    // we ignore mass (assume that it's 1kg)
    let displacement = 0;
    let coeff;
    deltaTime /= 1000;
    const naturalDumpingPow = Math.E ** (-this._dampingRatio * this._naturalFrequency * deltaTime);

    if (this._dampingRatio === 1) {
      coeff = this.velocity + this._naturalFrequency * deltaPosition;
      displacement = (deltaPosition + coeff * deltaTime) * naturalDumpingPow;
      this.velocity = displacement * -this._naturalFrequency + coeff * naturalDumpingPow;
    } else if (this._dampingRatio < 1) {
      coeff = 1 / this._dampedFrequency * (this._dampingRatio * this._naturalFrequency * deltaPosition + this.velocity);
      const dumpedFCos = Math.cos(this._dampedFrequency * deltaTime);
      const dumpedFSin = Math.sin(this._dampedFrequency * deltaTime);
      displacement = naturalDumpingPow * (deltaPosition * dumpedFCos + coeff * dumpedFSin);
      this.velocity = displacement * -this._naturalFrequency * this._dampingRatio + naturalDumpingPow * (-this._dampedFrequency * deltaPosition * dumpedFSin + this._dampedFrequency * coeff * dumpedFCos);
    } // Overdamped (>1) damping ratio is not supported


    return displacement;
  }

}

/** @typedef {import('./animations.js').SharedAnimationProps} SharedAnimationProps */

/**
 * @typedef {Object} DefaultSpringAnimationProps
 *
 * @prop {number} start
 * @prop {number} end
 * @prop {number} velocity
 * @prop {number} [dampingRatio]
 * @prop {number} [naturalFrequency]
 * @prop {(end: number) => void} onUpdate
 */

/** @typedef {SharedAnimationProps & DefaultSpringAnimationProps} SpringAnimationProps */

class SpringAnimation {
  /**
   * @param {SpringAnimationProps} props
   */
  constructor(props) {
    this.props = props;
    this._raf = 0;
    const {
      start,
      end,
      velocity,
      onUpdate,
      onComplete,
      onFinish = () => {},
      dampingRatio,
      naturalFrequency
    } = props;
    this.onFinish = onFinish;
    const easer = new SpringEaser(velocity, dampingRatio, naturalFrequency);
    let prevTime = Date.now();
    let deltaPosition = start - end;

    const animationLoop = () => {
      if (this._raf) {
        deltaPosition = easer.easeFrame(deltaPosition, Date.now() - prevTime); // Stop the animation if velocity is low and position is close to end

        if (Math.abs(deltaPosition) < 1 && Math.abs(easer.velocity) < 50) {
          // Finalize the animation
          onUpdate(end);

          if (onComplete) {
            onComplete();
          }

          this.onFinish();
        } else {
          prevTime = Date.now();
          onUpdate(deltaPosition + end);
          this._raf = requestAnimationFrame(animationLoop);
        }
      }
    };

    this._raf = requestAnimationFrame(animationLoop);
  } // Destroy is called automatically onFinish


  destroy() {
    if (this._raf >= 0) {
      cancelAnimationFrame(this._raf);
    }

    this._raf = 0;
  }

}

/** @typedef {import('./css-animation.js').CssAnimationProps} CssAnimationProps */

/** @typedef {import('./spring-animation.js').SpringAnimationProps} SpringAnimationProps */

/** @typedef {Object} SharedAnimationProps
 * @prop {string} [name]
 * @prop {boolean} [isPan]
 * @prop {boolean} [isMainScroll]
 * @prop {VoidFunction} [onComplete]
 * @prop {VoidFunction} [onFinish]
 */

/** @typedef {SpringAnimation | CSSAnimation} Animation */

/** @typedef {SpringAnimationProps | CssAnimationProps} AnimationProps */

/**
 * Manages animations
 */

class Animations {
  constructor() {
    /** @type {Animation[]} */
    this.activeAnimations = [];
  }
  /**
   * @param {SpringAnimationProps} props
   */


  startSpring(props) {
    this._start(props, true);
  }
  /**
   * @param {CssAnimationProps} props
   */


  startTransition(props) {
    this._start(props);
  }
  /**
   * @private
   * @param {AnimationProps} props
   * @param {boolean} [isSpring]
   * @returns {Animation}
   */


  _start(props, isSpring) {
    const animation = isSpring ? new SpringAnimation(
    /** @type SpringAnimationProps */
    props) : new CSSAnimation(
    /** @type CssAnimationProps */
    props);
    this.activeAnimations.push(animation);

    animation.onFinish = () => this.stop(animation);

    return animation;
  }
  /**
   * @param {Animation} animation
   */


  stop(animation) {
    animation.destroy();
    const index = this.activeAnimations.indexOf(animation);

    if (index > -1) {
      this.activeAnimations.splice(index, 1);
    }
  }

  stopAll() {
    // _stopAllAnimations
    this.activeAnimations.forEach(animation => {
      animation.destroy();
    });
    this.activeAnimations = [];
  }
  /**
   * Stop all pan or zoom transitions
   */


  stopAllPan() {
    this.activeAnimations = this.activeAnimations.filter(animation => {
      if (animation.props.isPan) {
        animation.destroy();
        return false;
      }

      return true;
    });
  }

  stopMainScroll() {
    this.activeAnimations = this.activeAnimations.filter(animation => {
      if (animation.props.isMainScroll) {
        animation.destroy();
        return false;
      }

      return true;
    });
  }
  /**
   * Returns true if main scroll transition is running
   */
  // isMainScrollRunning() {
  //   return this.activeAnimations.some((animation) => {
  //     return animation.props.isMainScroll;
  //   });
  // }

  /**
   * Returns true if any pan or zoom transition is running
   */


  isPanRunning() {
    return this.activeAnimations.some(animation => {
      return animation.props.isPan;
    });
  }

}

/** @typedef {import('./photoswipe.js').default} PhotoSwipe */

/**
 * Handles scroll wheel.
 * Can pan and zoom current slide image.
 */
class ScrollWheel {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    pswp.events.add(pswp.element, 'wheel',
    /** @type EventListener */
    this._onWheel.bind(this));
  }
  /**
   * @private
   * @param {WheelEvent} e
   */


  _onWheel(e) {
    e.preventDefault();
    const {
      currSlide
    } = this.pswp;
    let {
      deltaX,
      deltaY
    } = e;

    if (!currSlide) {
      return;
    }

    if (this.pswp.dispatch('wheel', {
      originalEvent: e
    }).defaultPrevented) {
      return;
    }

    if (e.ctrlKey || this.pswp.options.wheelToZoom) {
      // zoom
      if (currSlide.isZoomable()) {
        let zoomFactor = -deltaY;

        if (e.deltaMode === 1
        /* DOM_DELTA_LINE */
        ) {
          zoomFactor *= 0.05;
        } else {
          zoomFactor *= e.deltaMode ? 1 : 0.002;
        }

        zoomFactor = 2 ** zoomFactor;
        const destZoomLevel = currSlide.currZoomLevel * zoomFactor;
        currSlide.zoomTo(destZoomLevel, {
          x: e.clientX,
          y: e.clientY
        });
      }
    } else {
      // pan
      if (currSlide.isPannable()) {
        if (e.deltaMode === 1
        /* DOM_DELTA_LINE */
        ) {
          // 18 - average line height
          deltaX *= 18;
          deltaY *= 18;
        }

        currSlide.panTo(currSlide.pan.x - deltaX, currSlide.pan.y - deltaY);
      }
    }
  }

}

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/**
 * @template T
 * @typedef {import('../types.js').Methods<T>} Methods<T>
 */

/**
 * @typedef {Object} UIElementMarkupProps
 * @prop {boolean} [isCustomSVG]
 * @prop {string} inner
 * @prop {string} [outlineID]
 * @prop {number | string} [size]
 */

/**
 * @typedef {Object} UIElementData
 * @prop {DefaultUIElements | string} [name]
 * @prop {string} [className]
 * @prop {UIElementMarkup} [html]
 * @prop {boolean} [isButton]
 * @prop {keyof HTMLElementTagNameMap} [tagName]
 * @prop {string} [title]
 * @prop {string} [ariaLabel]
 * @prop {(element: HTMLElement, pswp: PhotoSwipe) => void} [onInit]
 * @prop {Methods<PhotoSwipe> | ((e: MouseEvent, element: HTMLElement, pswp: PhotoSwipe) => void)} [onClick]
 * @prop {'bar' | 'wrapper' | 'root'} [appendTo]
 * @prop {number} [order]
 */

/** @typedef {'arrowPrev' | 'arrowNext' | 'close' | 'zoom' | 'counter'} DefaultUIElements */

/** @typedef {string | UIElementMarkupProps} UIElementMarkup */

/**
 * @param {UIElementMarkup} [htmlData]
 * @returns {string}
 */

function addElementHTML(htmlData) {
  if (typeof htmlData === 'string') {
    // Allow developers to provide full svg,
    // For example:
    // <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" class="pswp__icn">
    //   <path d="..." />
    //   <circle ... />
    // </svg>
    // Can also be any HTML string.
    return htmlData;
  }

  if (!htmlData || !htmlData.isCustomSVG) {
    return '';
  }

  const svgData = htmlData;
  let out = '<svg aria-hidden="true" class="pswp__icn" viewBox="0 0 %d %d" width="%d" height="%d">'; // replace all %d with size

  out = out.split('%d').join(
  /** @type {string} */
  svgData.size || 32); // Icons may contain outline/shadow,
  // to make it we "clone" base icon shape and add border to it.
  // Icon itself and border are styled via CSS.
  //
  // Property shadowID defines ID of element that should be cloned.

  if (svgData.outlineID) {
    out += '<use class="pswp__icn-shadow" xlink:href="#' + svgData.outlineID + '"/>';
  }

  out += svgData.inner;
  out += '</svg>';
  return out;
}

class UIElement {
  /**
   * @param {PhotoSwipe} pswp
   * @param {UIElementData} data
   */
  constructor(pswp, data) {
    var _container;

    const name = data.name || data.className;
    let elementHTML = data.html; // @ts-expect-error lookup only by `data.name` maybe?

    if (pswp.options[name] === false) {
      // exit if element is disabled from options
      return;
    } // Allow to override SVG icons from options
    // @ts-expect-error lookup only by `data.name` maybe?


    if (typeof pswp.options[name + 'SVG'] === 'string') {
      // arrowPrevSVG
      // arrowNextSVG
      // closeSVG
      // zoomSVG
      // @ts-expect-error lookup only by `data.name` maybe?
      elementHTML = pswp.options[name + 'SVG'];
    }

    pswp.dispatch('uiElementCreate', {
      data
    });
    let className = '';

    if (data.isButton) {
      className += 'pswp__button ';
      className += data.className || `pswp__button--${data.name}`;
    } else {
      className += data.className || `pswp__${data.name}`;
    }

    let tagName = data.isButton ? data.tagName || 'button' : data.tagName || 'div';
    tagName =
    /** @type {keyof HTMLElementTagNameMap} */
    tagName.toLowerCase();
    /** @type {HTMLElement} */

    const element = createElement(className, tagName);

    if (data.isButton) {
      if (tagName === 'button') {
        /** @type {HTMLButtonElement} */
        element.type = 'button';
      }

      let {
        title
      } = data;
      const {
        ariaLabel
      } = data; // @ts-expect-error lookup only by `data.name` maybe?

      if (typeof pswp.options[name + 'Title'] === 'string') {
        // @ts-expect-error lookup only by `data.name` maybe?
        title = pswp.options[name + 'Title'];
      }

      if (title) {
        element.title = title;
      }

      const ariaText = ariaLabel || title;

      if (ariaText) {
        element.setAttribute('aria-label', ariaText);
      }
    }

    element.innerHTML = addElementHTML(elementHTML);

    if (data.onInit) {
      data.onInit(element, pswp);
    }

    if (data.onClick) {
      element.onclick = e => {
        if (typeof data.onClick === 'string') {
          // @ts-ignore
          pswp[data.onClick]();
        } else if (typeof data.onClick === 'function') {
          data.onClick(e, element, pswp);
        }
      };
    } // Top bar is default position


    const appendTo = data.appendTo || 'bar';
    /** @type {HTMLElement | undefined} root element by default */

    let container = pswp.element;

    if (appendTo === 'bar') {
      if (!pswp.topBar) {
        pswp.topBar = createElement('pswp__top-bar pswp__hide-on-close', 'div', pswp.scrollWrap);
      }

      container = pswp.topBar;
    } else {
      // element outside of top bar gets a secondary class
      // that makes element fade out on close
      element.classList.add('pswp__hide-on-close');

      if (appendTo === 'wrapper') {
        container = pswp.scrollWrap;
      }
    }

    (_container = container) === null || _container === void 0 || _container.appendChild(pswp.applyFilters('uiElement', element, data));
  }

}

/*
  Backward and forward arrow buttons
 */

/** @typedef {import('./ui-element.js').UIElementData} UIElementData */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/**
 *
 * @param {HTMLElement} element
 * @param {PhotoSwipe} pswp
 * @param {boolean} [isNextButton]
 */
function initArrowButton(element, pswp, isNextButton) {
  element.classList.add('pswp__button--arrow'); // TODO: this should point to a unique id for this instance

  element.setAttribute('aria-controls', 'pswp__items');
  pswp.on('change', () => {
    if (!pswp.options.loop) {
      if (isNextButton) {
        /** @type {HTMLButtonElement} */
        element.disabled = !(pswp.currIndex < pswp.getNumItems() - 1);
      } else {
        /** @type {HTMLButtonElement} */
        element.disabled = !(pswp.currIndex > 0);
      }
    }
  });
}
/** @type {UIElementData} */


const arrowPrev = {
  name: 'arrowPrev',
  className: 'pswp__button--arrow--prev',
  title: 'Previous',
  order: 10,
  isButton: true,
  appendTo: 'wrapper',
  html: {
    isCustomSVG: true,
    size: 60,
    inner: '<path d="M29 43l-3 3-16-16 16-16 3 3-13 13 13 13z" id="pswp__icn-arrow"/>',
    outlineID: 'pswp__icn-arrow'
  },
  onClick: 'prev',
  onInit: initArrowButton
};
/** @type {UIElementData} */

const arrowNext = {
  name: 'arrowNext',
  className: 'pswp__button--arrow--next',
  title: 'Next',
  order: 11,
  isButton: true,
  appendTo: 'wrapper',
  html: {
    isCustomSVG: true,
    size: 60,
    inner: '<use xlink:href="#pswp__icn-arrow"/>',
    outlineID: 'pswp__icn-arrow'
  },
  onClick: 'next',
  onInit: (el, pswp) => {
    initArrowButton(el, pswp, true);
  }
};

/** @type {import('./ui-element.js').UIElementData} UIElementData */
const closeButton = {
  name: 'close',
  title: 'Close',
  order: 20,
  isButton: true,
  html: {
    isCustomSVG: true,
    inner: '<path d="M24 10l-2-2-6 6-6-6-2 2 6 6-6 6 2 2 6-6 6 6 2-2-6-6z" id="pswp__icn-close"/>',
    outlineID: 'pswp__icn-close'
  },
  onClick: 'close'
};

/** @type {import('./ui-element.js').UIElementData} UIElementData */
const zoomButton = {
  name: 'zoom',
  title: 'Zoom',
  order: 10,
  isButton: true,
  html: {
    isCustomSVG: true,
    // eslint-disable-next-line max-len
    inner: '<path d="M17.426 19.926a6 6 0 1 1 1.5-1.5L23 22.5 21.5 24l-4.074-4.074z" id="pswp__icn-zoom"/>' + '<path fill="currentColor" class="pswp__zoom-icn-bar-h" d="M11 16v-2h6v2z"/>' + '<path fill="currentColor" class="pswp__zoom-icn-bar-v" d="M13 12h2v6h-2z"/>',
    outlineID: 'pswp__icn-zoom'
  },
  onClick: 'toggleZoom'
};

/** @type {import('./ui-element.js').UIElementData} UIElementData */
const loadingIndicator = {
  name: 'preloader',
  appendTo: 'bar',
  order: 7,
  html: {
    isCustomSVG: true,
    // eslint-disable-next-line max-len
    inner: '<path fill-rule="evenodd" clip-rule="evenodd" d="M21.2 16a5.2 5.2 0 1 1-5.2-5.2V8a8 8 0 1 0 8 8h-2.8Z" id="pswp__icn-loading"/>',
    outlineID: 'pswp__icn-loading'
  },
  onInit: (indicatorElement, pswp) => {
    /** @type {boolean | undefined} */
    let isVisible;
    /** @type {NodeJS.Timeout | null} */

    let delayTimeout = null;
    /**
     * @param {string} className
     * @param {boolean} add
     */

    const toggleIndicatorClass = (className, add) => {
      indicatorElement.classList.toggle('pswp__preloader--' + className, add);
    };
    /**
     * @param {boolean} visible
     */


    const setIndicatorVisibility = visible => {
      if (isVisible !== visible) {
        isVisible = visible;
        toggleIndicatorClass('active', visible);
      }
    };

    const updatePreloaderVisibility = () => {
      var _pswp$currSlide;

      if (!((_pswp$currSlide = pswp.currSlide) !== null && _pswp$currSlide !== void 0 && _pswp$currSlide.content.isLoading())) {
        setIndicatorVisibility(false);

        if (delayTimeout) {
          clearTimeout(delayTimeout);
          delayTimeout = null;
        }

        return;
      }

      if (!delayTimeout) {
        // display loading indicator with delay
        delayTimeout = setTimeout(() => {
          var _pswp$currSlide2;

          setIndicatorVisibility(Boolean((_pswp$currSlide2 = pswp.currSlide) === null || _pswp$currSlide2 === void 0 ? void 0 : _pswp$currSlide2.content.isLoading()));
          delayTimeout = null;
        }, pswp.options.preloaderDelay);
      }
    };

    pswp.on('change', updatePreloaderVisibility);
    pswp.on('loadComplete', e => {
      if (pswp.currSlide === e.slide) {
        updatePreloaderVisibility();
      }
    }); // expose the method

    if (pswp.ui) {
      pswp.ui.updatePreloaderVisibility = updatePreloaderVisibility;
    }
  }
};

/** @type {import('./ui-element.js').UIElementData} UIElementData */
const counterIndicator = {
  name: 'counter',
  order: 5,
  onInit: (counterElement, pswp) => {
    pswp.on('change', () => {
      counterElement.innerText = pswp.currIndex + 1 + pswp.options.indexIndicatorSep + pswp.getNumItems();
    });
  }
};

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('./ui-element.js').UIElementData} UIElementData */

/**
 * Set special class on element when image is zoomed.
 *
 * By default, it is used to adjust
 * zoom icon and zoom cursor via CSS.
 *
 * @param {HTMLElement} el
 * @param {boolean} isZoomedIn
 */

function setZoomedIn(el, isZoomedIn) {
  el.classList.toggle('pswp--zoomed-in', isZoomedIn);
}

class UI {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    this.isRegistered = false;
    /** @type {UIElementData[]} */

    this.uiElementsData = [];
    /** @type {(UIElement | UIElementData)[]} */

    this.items = [];
    /** @type {() => void} */

    this.updatePreloaderVisibility = () => {};
    /**
     * @private
     * @type {number | undefined}
     */


    this._lastUpdatedZoomLevel = undefined;
  }

  init() {
    const {
      pswp
    } = this;
    this.isRegistered = false;
    this.uiElementsData = [closeButton, arrowPrev, arrowNext, zoomButton, loadingIndicator, counterIndicator];
    pswp.dispatch('uiRegister'); // sort by order

    this.uiElementsData.sort((a, b) => {
      // default order is 0
      return (a.order || 0) - (b.order || 0);
    });
    this.items = [];
    this.isRegistered = true;
    this.uiElementsData.forEach(uiElementData => {
      this.registerElement(uiElementData);
    });
    pswp.on('change', () => {
      var _pswp$element;

      (_pswp$element = pswp.element) === null || _pswp$element === void 0 || _pswp$element.classList.toggle('pswp--one-slide', pswp.getNumItems() === 1);
    });
    pswp.on('zoomPanUpdate', () => this._onZoomPanUpdate());
  }
  /**
   * @param {UIElementData} elementData
   */


  registerElement(elementData) {
    if (this.isRegistered) {
      this.items.push(new UIElement(this.pswp, elementData));
    } else {
      this.uiElementsData.push(elementData);
    }
  }
  /**
   * Fired each time zoom or pan position is changed.
   * Update classes that control visibility of zoom button and cursor icon.
   *
   * @private
   */


  _onZoomPanUpdate() {
    const {
      template,
      currSlide,
      options
    } = this.pswp;

    if (this.pswp.opener.isClosing || !template || !currSlide) {
      return;
    }

    let {
      currZoomLevel
    } = currSlide; // if not open yet - check against initial zoom level

    if (!this.pswp.opener.isOpen) {
      currZoomLevel = currSlide.zoomLevels.initial;
    }

    if (currZoomLevel === this._lastUpdatedZoomLevel) {
      return;
    }

    this._lastUpdatedZoomLevel = currZoomLevel;
    const currZoomLevelDiff = currSlide.zoomLevels.initial - currSlide.zoomLevels.secondary; // Initial and secondary zoom levels are almost equal

    if (Math.abs(currZoomLevelDiff) < 0.01 || !currSlide.isZoomable()) {
      // disable zoom
      setZoomedIn(template, false);
      template.classList.remove('pswp--zoom-allowed');
      return;
    }

    template.classList.add('pswp--zoom-allowed');
    const potentialZoomLevel = currZoomLevel === currSlide.zoomLevels.initial ? currSlide.zoomLevels.secondary : currSlide.zoomLevels.initial;
    setZoomedIn(template, potentialZoomLevel <= currZoomLevel);

    if (options.imageClickAction === 'zoom' || options.imageClickAction === 'zoom-or-close') {
      template.classList.add('pswp--click-to-zoom');
    }
  }

}

/** @typedef {import('./slide.js').SlideData} SlideData */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {{ x: number; y: number; w: number; innerRect?: { w: number; h: number; x: number; y: number } }} Bounds */

/**
 * @param {HTMLElement} el
 * @returns Bounds
 */
function getBoundsByElement(el) {
  const thumbAreaRect = el.getBoundingClientRect();
  return {
    x: thumbAreaRect.left,
    y: thumbAreaRect.top,
    w: thumbAreaRect.width
  };
}
/**
 * @param {HTMLElement} el
 * @param {number} imageWidth
 * @param {number} imageHeight
 * @returns Bounds
 */


function getCroppedBoundsByElement(el, imageWidth, imageHeight) {
  const thumbAreaRect = el.getBoundingClientRect(); // fill image into the area
  // (do they same as object-fit:cover does to retrieve coordinates)

  const hRatio = thumbAreaRect.width / imageWidth;
  const vRatio = thumbAreaRect.height / imageHeight;
  const fillZoomLevel = hRatio > vRatio ? hRatio : vRatio;
  const offsetX = (thumbAreaRect.width - imageWidth * fillZoomLevel) / 2;
  const offsetY = (thumbAreaRect.height - imageHeight * fillZoomLevel) / 2;
  /**
   * Coordinates of the image,
   * as if it was not cropped,
   * height is calculated automatically
   *
   * @type {Bounds}
   */

  const bounds = {
    x: thumbAreaRect.left + offsetX,
    y: thumbAreaRect.top + offsetY,
    w: imageWidth * fillZoomLevel
  }; // Coordinates of inner crop area
  // relative to the image

  bounds.innerRect = {
    w: thumbAreaRect.width,
    h: thumbAreaRect.height,
    x: offsetX,
    y: offsetY
  };
  return bounds;
}
/**
 * Get dimensions of thumbnail image
 * (click on which opens photoswipe or closes photoswipe to)
 *
 * @param {number} index
 * @param {SlideData} itemData
 * @param {PhotoSwipe} instance PhotoSwipe instance
 * @returns {Bounds | undefined}
 */


function getThumbBounds(index, itemData, instance) {
  // legacy event, before filters were introduced
  const event = instance.dispatch('thumbBounds', {
    index,
    itemData,
    instance
  }); // @ts-expect-error

  if (event.thumbBounds) {
    // @ts-expect-error
    return event.thumbBounds;
  }

  const {
    element
  } = itemData;
  /** @type {Bounds | undefined} */

  let thumbBounds;
  /** @type {HTMLElement | null | undefined} */

  let thumbnail;

  if (element && instance.options.thumbSelector !== false) {
    const thumbSelector = instance.options.thumbSelector || 'img';
    thumbnail = element.matches(thumbSelector) ? element :
    /** @type {HTMLElement | null} */
    element.querySelector(thumbSelector);
  }

  thumbnail = instance.applyFilters('thumbEl', thumbnail, itemData, index);

  if (thumbnail) {
    if (!itemData.thumbCropped) {
      thumbBounds = getBoundsByElement(thumbnail);
    } else {
      thumbBounds = getCroppedBoundsByElement(thumbnail, itemData.width || itemData.w || 0, itemData.height || itemData.h || 0);
    }
  }

  return instance.applyFilters('thumbBounds', thumbBounds, itemData, index);
}

/** @typedef {import('../lightbox/lightbox.js').default} PhotoSwipeLightbox */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

/** @typedef {import('../photoswipe.js').PhotoSwipeOptions} PhotoSwipeOptions */

/** @typedef {import('../photoswipe.js').DataSource} DataSource */

/** @typedef {import('../ui/ui-element.js').UIElementData} UIElementData */

/** @typedef {import('../slide/content.js').default} ContentDefault */

/** @typedef {import('../slide/slide.js').default} Slide */

/** @typedef {import('../slide/slide.js').SlideData} SlideData */

/** @typedef {import('../slide/zoom-level.js').default} ZoomLevel */

/** @typedef {import('../slide/get-thumb-bounds.js').Bounds} Bounds */

/**
 * Allow adding an arbitrary props to the Content
 * https://photoswipe.com/custom-content/#using-webp-image-format
 * @typedef {ContentDefault & Record<string, any>} Content
 */

/** @typedef {{ x?: number; y?: number }} Point */

/**
 * @typedef {Object} PhotoSwipeEventsMap https://photoswipe.com/events/
 *
 *
 * https://photoswipe.com/adding-ui-elements/
 *
 * @prop {undefined} uiRegister
 * @prop {{ data: UIElementData }} uiElementCreate
 *
 *
 * https://photoswipe.com/events/#initialization-events
 *
 * @prop {undefined} beforeOpen
 * @prop {undefined} firstUpdate
 * @prop {undefined} initialLayout
 * @prop {undefined} change
 * @prop {undefined} afterInit
 * @prop {undefined} bindEvents
 *
 *
 * https://photoswipe.com/events/#opening-or-closing-transition-events
 *
 * @prop {undefined} openingAnimationStart
 * @prop {undefined} openingAnimationEnd
 * @prop {undefined} closingAnimationStart
 * @prop {undefined} closingAnimationEnd
 *
 *
 * https://photoswipe.com/events/#closing-events
 *
 * @prop {undefined} close
 * @prop {undefined} destroy
 *
 *
 * https://photoswipe.com/events/#pointer-and-gesture-events
 *
 * @prop {{ originalEvent: PointerEvent }} pointerDown
 * @prop {{ originalEvent: PointerEvent }} pointerMove
 * @prop {{ originalEvent: PointerEvent }} pointerUp
 * @prop {{ bgOpacity: number }} pinchClose can be default prevented
 * @prop {{ panY: number }} verticalDrag can be default prevented
 *
 *
 * https://photoswipe.com/events/#slide-content-events
 *
 * @prop {{ content: Content }} contentInit
 * @prop {{ content: Content; isLazy: boolean }} contentLoad can be default prevented
 * @prop {{ content: Content; isLazy: boolean }} contentLoadImage can be default prevented
 * @prop {{ content: Content; slide: Slide; isError?: boolean }} loadComplete
 * @prop {{ content: Content; slide: Slide }} loadError
 * @prop {{ content: Content; width: number; height: number }} contentResize can be default prevented
 * @prop {{ content: Content; width: number; height: number; slide: Slide }} imageSizeChange
 * @prop {{ content: Content }} contentLazyLoad can be default prevented
 * @prop {{ content: Content }} contentAppend can be default prevented
 * @prop {{ content: Content }} contentActivate can be default prevented
 * @prop {{ content: Content }} contentDeactivate can be default prevented
 * @prop {{ content: Content }} contentRemove can be default prevented
 * @prop {{ content: Content }} contentDestroy can be default prevented
 *
 *
 * undocumented
 *
 * @prop {{ point: Point; originalEvent: PointerEvent }} imageClickAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} bgClickAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} tapAction can be default prevented
 * @prop {{ point: Point; originalEvent: PointerEvent }} doubleTapAction can be default prevented
 *
 * @prop {{ originalEvent: KeyboardEvent }} keydown can be default prevented
 * @prop {{ x: number; dragging: boolean }} moveMainScroll
 * @prop {{ slide: Slide }} firstZoomPan
 * @prop {{ slide: Slide | undefined, data: SlideData, index: number }} gettingData
 * @prop {undefined} beforeResize
 * @prop {undefined} resize
 * @prop {undefined} viewportSize
 * @prop {undefined} updateScrollOffset
 * @prop {{ slide: Slide }} slideInit
 * @prop {{ slide: Slide }} afterSetContent
 * @prop {{ slide: Slide }} slideLoad
 * @prop {{ slide: Slide }} appendHeavy can be default prevented
 * @prop {{ slide: Slide }} appendHeavyContent
 * @prop {{ slide: Slide }} slideActivate
 * @prop {{ slide: Slide }} slideDeactivate
 * @prop {{ slide: Slide }} slideDestroy
 * @prop {{ destZoomLevel: number, centerPoint: Point | undefined, transitionDuration: number | false | undefined }} beforeZoomTo
 * @prop {{ slide: Slide }} zoomPanUpdate
 * @prop {{ slide: Slide }} initialZoomPan
 * @prop {{ slide: Slide }} calcSlideSize
 * @prop {undefined} resolutionChanged
 * @prop {{ originalEvent: WheelEvent }} wheel can be default prevented
 * @prop {{ content: Content }} contentAppendImage can be default prevented
 * @prop {{ index: number; itemData: SlideData }} lazyLoadSlide can be default prevented
 * @prop {undefined} lazyLoad
 * @prop {{ slide: Slide }} calcBounds
 * @prop {{ zoomLevels: ZoomLevel, slideData: SlideData }} zoomLevelsUpdate
 *
 *
 * legacy
 *
 * @prop {undefined} init
 * @prop {undefined} initialZoomIn
 * @prop {undefined} initialZoomOut
 * @prop {undefined} initialZoomInEnd
 * @prop {undefined} initialZoomOutEnd
 * @prop {{ dataSource: DataSource | undefined, numItems: number }} numItems
 * @prop {{ itemData: SlideData; index: number }} itemData
 * @prop {{ index: number, itemData: SlideData, instance: PhotoSwipe }} thumbBounds
 */

/**
 * @typedef {Object} PhotoSwipeFiltersMap https://photoswipe.com/filters/
 *
 * @prop {(numItems: number, dataSource: DataSource | undefined) => number} numItems
 * Modify the total amount of slides. Example on Data sources page.
 * https://photoswipe.com/filters/#numitems
 *
 * @prop {(itemData: SlideData, index: number) => SlideData} itemData
 * Modify slide item data. Example on Data sources page.
 * https://photoswipe.com/filters/#itemdata
 *
 * @prop {(itemData: SlideData, element: HTMLElement, linkEl: HTMLAnchorElement) => SlideData} domItemData
 * Modify item data when it's parsed from DOM element. Example on Data sources page.
 * https://photoswipe.com/filters/#domitemdata
 *
 * @prop {(clickedIndex: number, e: MouseEvent, instance: PhotoSwipeLightbox) => number} clickedIndex
 * Modify clicked gallery item index.
 * https://photoswipe.com/filters/#clickedindex
 *
 * @prop {(placeholderSrc: string | false, content: Content) => string | false} placeholderSrc
 * Modify placeholder image source.
 * https://photoswipe.com/filters/#placeholdersrc
 *
 * @prop {(isContentLoading: boolean, content: Content) => boolean} isContentLoading
 * Modify if the content is currently loading.
 * https://photoswipe.com/filters/#iscontentloading
 *
 * @prop {(isContentZoomable: boolean, content: Content) => boolean} isContentZoomable
 * Modify if the content can be zoomed.
 * https://photoswipe.com/filters/#iscontentzoomable
 *
 * @prop {(useContentPlaceholder: boolean, content: Content) => boolean} useContentPlaceholder
 * Modify if the placeholder should be used for the content.
 * https://photoswipe.com/filters/#usecontentplaceholder
 *
 * @prop {(isKeepingPlaceholder: boolean, content: Content) => boolean} isKeepingPlaceholder
 * Modify if the placeholder should be kept after the content is loaded.
 * https://photoswipe.com/filters/#iskeepingplaceholder
 *
 *
 * @prop {(contentErrorElement: HTMLElement, content: Content) => HTMLElement} contentErrorElement
 * Modify an element when the content has error state (for example, if image cannot be loaded).
 * https://photoswipe.com/filters/#contenterrorelement
 *
 * @prop {(element: HTMLElement, data: UIElementData) => HTMLElement} uiElement
 * Modify a UI element that's being created.
 * https://photoswipe.com/filters/#uielement
 *
 * @prop {(thumbnail: HTMLElement | null | undefined, itemData: SlideData, index: number) => HTMLElement} thumbEl
 * Modify the thumbnail element from which opening zoom animation starts or ends.
 * https://photoswipe.com/filters/#thumbel
 *
 * @prop {(thumbBounds: Bounds | undefined, itemData: SlideData, index: number) => Bounds} thumbBounds
 * Modify the thumbnail bounds from which opening zoom animation starts or ends.
 * https://photoswipe.com/filters/#thumbbounds
 *
 * @prop {(srcsetSizesWidth: number, content: Content) => number} srcsetSizesWidth
 *
 * @prop {(preventPointerEvent: boolean, event: PointerEvent, pointerType: string) => boolean} preventPointerEvent
 *
 */

/**
 * @template {keyof PhotoSwipeFiltersMap} T
 * @typedef {{ fn: PhotoSwipeFiltersMap[T], priority: number }} Filter
 */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {PhotoSwipeEventsMap[T] extends undefined ? PhotoSwipeEvent<T> : PhotoSwipeEvent<T> & PhotoSwipeEventsMap[T]} AugmentedEvent
 */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {(event: AugmentedEvent<T>) => void} EventCallback
 */

/**
 * Base PhotoSwipe event object
 *
 * @template {keyof PhotoSwipeEventsMap} T
 */
class PhotoSwipeEvent {
  /**
   * @param {T} type
   * @param {PhotoSwipeEventsMap[T]} [details]
   */
  constructor(type, details) {
    this.type = type;
    this.defaultPrevented = false;

    if (details) {
      Object.assign(this, details);
    }
  }

  preventDefault() {
    this.defaultPrevented = true;
  }

}
/**
 * PhotoSwipe base class that can listen and dispatch for events.
 * Shared by PhotoSwipe Core and PhotoSwipe Lightbox, extended by base.js
 */


class Eventable {
  constructor() {
    /**
     * @type {{ [T in keyof PhotoSwipeEventsMap]?: ((event: AugmentedEvent<T>) => void)[] }}
     */
    this._listeners = {};
    /**
     * @type {{ [T in keyof PhotoSwipeFiltersMap]?: Filter<T>[] }}
     */

    this._filters = {};
    /** @type {PhotoSwipe | undefined} */

    this.pswp = undefined;
    /** @type {PhotoSwipeOptions | undefined} */

    this.options = undefined;
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {PhotoSwipeFiltersMap[T]} fn
   * @param {number} priority
   */


  addFilter(name, fn, priority = 100) {
    var _this$_filters$name, _this$_filters$name2, _this$pswp;

    if (!this._filters[name]) {
      this._filters[name] = [];
    }

    (_this$_filters$name = this._filters[name]) === null || _this$_filters$name === void 0 || _this$_filters$name.push({
      fn,
      priority
    });
    (_this$_filters$name2 = this._filters[name]) === null || _this$_filters$name2 === void 0 || _this$_filters$name2.sort((f1, f2) => f1.priority - f2.priority);
    (_this$pswp = this.pswp) === null || _this$pswp === void 0 || _this$pswp.addFilter(name, fn, priority);
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {PhotoSwipeFiltersMap[T]} fn
   */


  removeFilter(name, fn) {
    if (this._filters[name]) {
      // @ts-expect-error
      this._filters[name] = this._filters[name].filter(filter => filter.fn !== fn);
    }

    if (this.pswp) {
      this.pswp.removeFilter(name, fn);
    }
  }
  /**
   * @template {keyof PhotoSwipeFiltersMap} T
   * @param {T} name
   * @param {Parameters<PhotoSwipeFiltersMap[T]>} args
   * @returns {Parameters<PhotoSwipeFiltersMap[T]>[0]}
   */


  applyFilters(name, ...args) {
    var _this$_filters$name3;

    (_this$_filters$name3 = this._filters[name]) === null || _this$_filters$name3 === void 0 || _this$_filters$name3.forEach(filter => {
      // @ts-expect-error
      args[0] = filter.fn.apply(this, args);
    });
    return args[0];
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {EventCallback<T>} fn
   */


  on(name, fn) {
    var _this$_listeners$name, _this$pswp2;

    if (!this._listeners[name]) {
      this._listeners[name] = [];
    }

    (_this$_listeners$name = this._listeners[name]) === null || _this$_listeners$name === void 0 || _this$_listeners$name.push(fn); // When binding events to lightbox,
    // also bind events to PhotoSwipe Core,
    // if it's open.

    (_this$pswp2 = this.pswp) === null || _this$pswp2 === void 0 || _this$pswp2.on(name, fn);
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {EventCallback<T>} fn
   */


  off(name, fn) {
    var _this$pswp3;

    if (this._listeners[name]) {
      // @ts-expect-error
      this._listeners[name] = this._listeners[name].filter(listener => fn !== listener);
    }

    (_this$pswp3 = this.pswp) === null || _this$pswp3 === void 0 || _this$pswp3.off(name, fn);
  }
  /**
   * @template {keyof PhotoSwipeEventsMap} T
   * @param {T} name
   * @param {PhotoSwipeEventsMap[T]} [details]
   * @returns {AugmentedEvent<T>}
   */


  dispatch(name, details) {
    var _this$_listeners$name2;

    if (this.pswp) {
      return this.pswp.dispatch(name, details);
    }

    const event =
    /** @type {AugmentedEvent<T>} */
    new PhotoSwipeEvent(name, details);
    (_this$_listeners$name2 = this._listeners[name]) === null || _this$_listeners$name2 === void 0 || _this$_listeners$name2.forEach(listener => {
      listener.call(this, event);
    });
    return event;
  }

}

class Placeholder {
  /**
   * @param {string | false} imageSrc
   * @param {HTMLElement} container
   */
  constructor(imageSrc, container) {
    // Create placeholder
    // (stretched thumbnail or simple div behind the main image)

    /** @type {HTMLImageElement | HTMLDivElement | null} */
    this.element = createElement('pswp__img pswp__img--placeholder', imageSrc ? 'img' : 'div', container);

    if (imageSrc) {
      const imgEl =
      /** @type {HTMLImageElement} */
      this.element;
      imgEl.decoding = 'async';
      imgEl.alt = '';
      imgEl.src = imageSrc;
      imgEl.setAttribute('role', 'presentation');
    }

    this.element.setAttribute('aria-hidden', 'true');
  }
  /**
   * @param {number} width
   * @param {number} height
   */


  setDisplayedSize(width, height) {
    if (!this.element) {
      return;
    }

    if (this.element.tagName === 'IMG') {
      // Use transform scale() to modify img placeholder size
      // (instead of changing width/height directly).
      // This helps with performance, specifically in iOS15 Safari.
      setWidthHeight(this.element, 250, 'auto');
      this.element.style.transformOrigin = '0 0';
      this.element.style.transform = toTransformString(0, 0, width / 250);
    } else {
      setWidthHeight(this.element, width, height);
    }
  }

  destroy() {
    var _this$element;

    if ((_this$element = this.element) !== null && _this$element !== void 0 && _this$element.parentNode) {
      this.element.remove();
    }

    this.element = null;
  }

}

/** @typedef {import('./slide.js').default} Slide */

/** @typedef {import('./slide.js').SlideData} SlideData */

/** @typedef {import('../core/base.js').default} PhotoSwipeBase */

/** @typedef {import('../util/util.js').LoadState} LoadState */

class Content {
  /**
   * @param {SlideData} itemData Slide data
   * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox instance
   * @param {number} index
   */
  constructor(itemData, instance, index) {
    this.instance = instance;
    this.data = itemData;
    this.index = index;
    /** @type {HTMLImageElement | HTMLDivElement | undefined} */

    this.element = undefined;
    /** @type {Placeholder | undefined} */

    this.placeholder = undefined;
    /** @type {Slide | undefined} */

    this.slide = undefined;
    this.displayedImageWidth = 0;
    this.displayedImageHeight = 0;
    this.width = Number(this.data.w) || Number(this.data.width) || 0;
    this.height = Number(this.data.h) || Number(this.data.height) || 0;
    this.isAttached = false;
    this.hasSlide = false;
    this.isDecoding = false;
    /** @type {LoadState} */

    this.state = LOAD_STATE.IDLE;

    if (this.data.type) {
      this.type = this.data.type;
    } else if (this.data.src) {
      this.type = 'image';
    } else {
      this.type = 'html';
    }

    this.instance.dispatch('contentInit', {
      content: this
    });
  }

  removePlaceholder() {
    if (this.placeholder && !this.keepPlaceholder()) {
      // With delay, as image might be loaded, but not rendered
      setTimeout(() => {
        if (this.placeholder) {
          this.placeholder.destroy();
          this.placeholder = undefined;
        }
      }, 1000);
    }
  }
  /**
   * Preload content
   *
   * @param {boolean} isLazy
   * @param {boolean} [reload]
   */


  load(isLazy, reload) {
    if (this.slide && this.usePlaceholder()) {
      if (!this.placeholder) {
        const placeholderSrc = this.instance.applyFilters('placeholderSrc', // use  image-based placeholder only for the first slide,
        // as rendering (even small stretched thumbnail) is an expensive operation
        this.data.msrc && this.slide.isFirstSlide ? this.data.msrc : false, this);
        this.placeholder = new Placeholder(placeholderSrc, this.slide.container);
      } else {
        const placeholderEl = this.placeholder.element; // Add placeholder to DOM if it was already created

        if (placeholderEl && !placeholderEl.parentElement) {
          this.slide.container.prepend(placeholderEl);
        }
      }
    }

    if (this.element && !reload) {
      return;
    }

    if (this.instance.dispatch('contentLoad', {
      content: this,
      isLazy
    }).defaultPrevented) {
      return;
    }

    if (this.isImageContent()) {
      this.element = createElement('pswp__img', 'img'); // Start loading only after width is defined, as sizes might depend on it.
      // Due to Safari feature, we must define sizes before srcset.

      if (this.displayedImageWidth) {
        this.loadImage(isLazy);
      }
    } else {
      this.element = createElement('pswp__content', 'div');
      this.element.innerHTML = this.data.html || '';
    }

    if (reload && this.slide) {
      this.slide.updateContentSize(true);
    }
  }
  /**
   * Preload image
   *
   * @param {boolean} isLazy
   */


  loadImage(isLazy) {
    var _this$data$src, _this$data$alt;

    if (!this.isImageContent() || !this.element || this.instance.dispatch('contentLoadImage', {
      content: this,
      isLazy
    }).defaultPrevented) {
      return;
    }

    const imageElement =
    /** @type HTMLImageElement */
    this.element;
    this.updateSrcsetSizes();

    if (this.data.srcset) {
      imageElement.srcset = this.data.srcset;
    }

    imageElement.src = (_this$data$src = this.data.src) !== null && _this$data$src !== void 0 ? _this$data$src : '';
    imageElement.alt = (_this$data$alt = this.data.alt) !== null && _this$data$alt !== void 0 ? _this$data$alt : '';
    this.state = LOAD_STATE.LOADING;

    if (imageElement.complete) {
      this.onLoaded();
    } else {
      imageElement.onload = () => {
        this.onLoaded();
      };

      imageElement.onerror = () => {
        this.onError();
      };
    }
  }
  /**
   * Assign slide to content
   *
   * @param {Slide} slide
   */


  setSlide(slide) {
    this.slide = slide;
    this.hasSlide = true;
    this.instance = slide.pswp; // todo: do we need to unset slide?
  }
  /**
   * Content load success handler
   */


  onLoaded() {
    this.state = LOAD_STATE.LOADED;

    if (this.slide && this.element) {
      this.instance.dispatch('loadComplete', {
        slide: this.slide,
        content: this
      }); // if content is reloaded

      if (this.slide.isActive && this.slide.heavyAppended && !this.element.parentNode) {
        this.append();
        this.slide.updateContentSize(true);
      }

      if (this.state === LOAD_STATE.LOADED || this.state === LOAD_STATE.ERROR) {
        this.removePlaceholder();
      }
    }
  }
  /**
   * Content load error handler
   */


  onError() {
    this.state = LOAD_STATE.ERROR;

    if (this.slide) {
      this.displayError();
      this.instance.dispatch('loadComplete', {
        slide: this.slide,
        isError: true,
        content: this
      });
      this.instance.dispatch('loadError', {
        slide: this.slide,
        content: this
      });
    }
  }
  /**
   * @returns {Boolean} If the content is currently loading
   */


  isLoading() {
    return this.instance.applyFilters('isContentLoading', this.state === LOAD_STATE.LOADING, this);
  }
  /**
   * @returns {Boolean} If the content is in error state
   */


  isError() {
    return this.state === LOAD_STATE.ERROR;
  }
  /**
   * @returns {boolean} If the content is image
   */


  isImageContent() {
    return this.type === 'image';
  }
  /**
   * Update content size
   *
   * @param {Number} width
   * @param {Number} height
   */


  setDisplayedSize(width, height) {
    if (!this.element) {
      return;
    }

    if (this.placeholder) {
      this.placeholder.setDisplayedSize(width, height);
    }

    if (this.instance.dispatch('contentResize', {
      content: this,
      width,
      height
    }).defaultPrevented) {
      return;
    }

    setWidthHeight(this.element, width, height);

    if (this.isImageContent() && !this.isError()) {
      const isInitialSizeUpdate = !this.displayedImageWidth && width;
      this.displayedImageWidth = width;
      this.displayedImageHeight = height;

      if (isInitialSizeUpdate) {
        this.loadImage(false);
      } else {
        this.updateSrcsetSizes();
      }

      if (this.slide) {
        this.instance.dispatch('imageSizeChange', {
          slide: this.slide,
          width,
          height,
          content: this
        });
      }
    }
  }
  /**
   * @returns {boolean} If the content can be zoomed
   */


  isZoomable() {
    return this.instance.applyFilters('isContentZoomable', this.isImageContent() && this.state !== LOAD_STATE.ERROR, this);
  }
  /**
   * Update image srcset sizes attribute based on width and height
   */


  updateSrcsetSizes() {
    // Handle srcset sizes attribute.
    //
    // Never lower quality, if it was increased previously.
    // Chrome does this automatically, Firefox and Safari do not,
    // so we store largest used size in dataset.
    if (!this.isImageContent() || !this.element || !this.data.srcset) {
      return;
    }

    const image =
    /** @type HTMLImageElement */
    this.element;
    const sizesWidth = this.instance.applyFilters('srcsetSizesWidth', this.displayedImageWidth, this);

    if (!image.dataset.largestUsedSize || sizesWidth > parseInt(image.dataset.largestUsedSize, 10)) {
      image.sizes = sizesWidth + 'px';
      image.dataset.largestUsedSize = String(sizesWidth);
    }
  }
  /**
   * @returns {boolean} If content should use a placeholder (from msrc by default)
   */


  usePlaceholder() {
    return this.instance.applyFilters('useContentPlaceholder', this.isImageContent(), this);
  }
  /**
   * Preload content with lazy-loading param
   */


  lazyLoad() {
    if (this.instance.dispatch('contentLazyLoad', {
      content: this
    }).defaultPrevented) {
      return;
    }

    this.load(true);
  }
  /**
   * @returns {boolean} If placeholder should be kept after content is loaded
   */


  keepPlaceholder() {
    return this.instance.applyFilters('isKeepingPlaceholder', this.isLoading(), this);
  }
  /**
   * Destroy the content
   */


  destroy() {
    this.hasSlide = false;
    this.slide = undefined;

    if (this.instance.dispatch('contentDestroy', {
      content: this
    }).defaultPrevented) {
      return;
    }

    this.remove();

    if (this.placeholder) {
      this.placeholder.destroy();
      this.placeholder = undefined;
    }

    if (this.isImageContent() && this.element) {
      this.element.onload = null;
      this.element.onerror = null;
      this.element = undefined;
    }
  }
  /**
   * Display error message
   */


  displayError() {
    if (this.slide) {
      var _this$instance$option, _this$instance$option2;

      let errorMsgEl = createElement('pswp__error-msg', 'div');
      errorMsgEl.innerText = (_this$instance$option = (_this$instance$option2 = this.instance.options) === null || _this$instance$option2 === void 0 ? void 0 : _this$instance$option2.errorMsg) !== null && _this$instance$option !== void 0 ? _this$instance$option : '';
      errorMsgEl =
      /** @type {HTMLDivElement} */
      this.instance.applyFilters('contentErrorElement', errorMsgEl, this);
      this.element = createElement('pswp__content pswp__error-msg-container', 'div');
      this.element.appendChild(errorMsgEl);
      this.slide.container.innerText = '';
      this.slide.container.appendChild(this.element);
      this.slide.updateContentSize(true);
      this.removePlaceholder();
    }
  }
  /**
   * Append the content
   */


  append() {
    if (this.isAttached || !this.element) {
      return;
    }

    this.isAttached = true;

    if (this.state === LOAD_STATE.ERROR) {
      this.displayError();
      return;
    }

    if (this.instance.dispatch('contentAppend', {
      content: this
    }).defaultPrevented) {
      return;
    }

    const supportsDecode = ('decode' in this.element);

    if (this.isImageContent()) {
      // Use decode() on nearby slides
      //
      // Nearby slide images are in DOM and not hidden via display:none.
      // However, they are placed offscreen (to the left and right side).
      //
      // Some browsers do not composite the image until it's actually visible,
      // using decode() helps.
      //
      // You might ask "why dont you just decode() and then append all images",
      // that's because I want to show image before it's fully loaded,
      // as browser can render parts of image while it is loading.
      // We do not do this in Safari due to partial loading bug.
      if (supportsDecode && this.slide && (!this.slide.isActive || isSafari())) {
        this.isDecoding = true; // purposefully using finally instead of then,
        // as if srcset sizes changes dynamically - it may cause decode error

        /** @type {HTMLImageElement} */

        this.element.decode().catch(() => {}).finally(() => {
          this.isDecoding = false;
          this.appendImage();
        });
      } else {
        this.appendImage();
      }
    } else if (this.slide && !this.element.parentNode) {
      this.slide.container.appendChild(this.element);
    }
  }
  /**
   * Activate the slide,
   * active slide is generally the current one,
   * meaning the user can see it.
   */


  activate() {
    if (this.instance.dispatch('contentActivate', {
      content: this
    }).defaultPrevented || !this.slide) {
      return;
    }

    if (this.isImageContent() && this.isDecoding && !isSafari()) {
      // add image to slide when it becomes active,
      // even if it's not finished decoding
      this.appendImage();
    } else if (this.isError()) {
      this.load(false, true); // try to reload
    }

    if (this.slide.holderElement) {
      this.slide.holderElement.setAttribute('aria-hidden', 'false');
    }
  }
  /**
   * Deactivate the content
   */


  deactivate() {
    this.instance.dispatch('contentDeactivate', {
      content: this
    });

    if (this.slide && this.slide.holderElement) {
      this.slide.holderElement.setAttribute('aria-hidden', 'true');
    }
  }
  /**
   * Remove the content from DOM
   */


  remove() {
    this.isAttached = false;

    if (this.instance.dispatch('contentRemove', {
      content: this
    }).defaultPrevented) {
      return;
    }

    if (this.element && this.element.parentNode) {
      this.element.remove();
    }

    if (this.placeholder && this.placeholder.element) {
      this.placeholder.element.remove();
    }
  }
  /**
   * Append the image content to slide container
   */


  appendImage() {
    if (!this.isAttached) {
      return;
    }

    if (this.instance.dispatch('contentAppendImage', {
      content: this
    }).defaultPrevented) {
      return;
    } // ensure that element exists and is not already appended


    if (this.slide && this.element && !this.element.parentNode) {
      this.slide.container.appendChild(this.element);
    }

    if (this.state === LOAD_STATE.LOADED || this.state === LOAD_STATE.ERROR) {
      this.removePlaceholder();
    }
  }

}

/** @typedef {import('./content.js').default} Content */

/** @typedef {import('./slide.js').default} Slide */

/** @typedef {import('./slide.js').SlideData} SlideData */

/** @typedef {import('../core/base.js').default} PhotoSwipeBase */

/** @typedef {import('../photoswipe.js').default} PhotoSwipe */

const MIN_SLIDES_TO_CACHE = 5;
/**
 * Lazy-load an image
 * This function is used both by Lightbox and PhotoSwipe core,
 * thus it can be called before dialog is opened.
 *
 * @param {SlideData} itemData Data about the slide
 * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox instance
 * @param {number} index
 * @returns {Content} Image that is being decoded or false.
 */

function lazyLoadData(itemData, instance, index) {
  const content = instance.createContentFromData(itemData, index);
  /** @type {ZoomLevel | undefined} */

  let zoomLevel;
  const {
    options
  } = instance; // We need to know dimensions of the image to preload it,
  // as it might use srcset, and we need to define sizes

  if (options) {
    zoomLevel = new ZoomLevel(options, itemData, -1);
    let viewportSize;

    if (instance.pswp) {
      viewportSize = instance.pswp.viewportSize;
    } else {
      viewportSize = getViewportSize(options, instance);
    }

    const panAreaSize = getPanAreaSize(options, viewportSize, itemData, index);
    zoomLevel.update(content.width, content.height, panAreaSize);
  }

  content.lazyLoad();

  if (zoomLevel) {
    content.setDisplayedSize(Math.ceil(content.width * zoomLevel.initial), Math.ceil(content.height * zoomLevel.initial));
  }

  return content;
}
/**
 * Lazy-loads specific slide.
 * This function is used both by Lightbox and PhotoSwipe core,
 * thus it can be called before dialog is opened.
 *
 * By default, it loads image based on viewport size and initial zoom level.
 *
 * @param {number} index Slide index
 * @param {PhotoSwipeBase} instance PhotoSwipe or PhotoSwipeLightbox eventable instance
 * @returns {Content | undefined}
 */

function lazyLoadSlide(index, instance) {
  const itemData = instance.getItemData(index);

  if (instance.dispatch('lazyLoadSlide', {
    index,
    itemData
  }).defaultPrevented) {
    return;
  }

  return lazyLoadData(itemData, instance, index);
}

class ContentLoader {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp; // Total amount of cached images

    this.limit = Math.max(pswp.options.preload[0] + pswp.options.preload[1] + 1, MIN_SLIDES_TO_CACHE);
    /** @type {Content[]} */

    this._cachedItems = [];
  }
  /**
   * Lazy load nearby slides based on `preload` option.
   *
   * @param {number} [diff] Difference between slide indexes that was changed recently, or 0.
   */


  updateLazy(diff) {
    const {
      pswp
    } = this;

    if (pswp.dispatch('lazyLoad').defaultPrevented) {
      return;
    }

    const {
      preload
    } = pswp.options;
    const isForward = diff === undefined ? true : diff >= 0;
    let i; // preload[1] - num items to preload in forward direction

    for (i = 0; i <= preload[1]; i++) {
      this.loadSlideByIndex(pswp.currIndex + (isForward ? i : -i));
    } // preload[0] - num items to preload in backward direction


    for (i = 1; i <= preload[0]; i++) {
      this.loadSlideByIndex(pswp.currIndex + (isForward ? -i : i));
    }
  }
  /**
   * @param {number} initialIndex
   */


  loadSlideByIndex(initialIndex) {
    const index = this.pswp.getLoopedIndex(initialIndex); // try to get cached content

    let content = this.getContentByIndex(index);

    if (!content) {
      // no cached content, so try to load from scratch:
      content = lazyLoadSlide(index, this.pswp); // if content can be loaded, add it to cache:

      if (content) {
        this.addToCache(content);
      }
    }
  }
  /**
   * @param {Slide} slide
   * @returns {Content}
   */


  getContentBySlide(slide) {
    let content = this.getContentByIndex(slide.index);

    if (!content) {
      // create content if not found in cache
      content = this.pswp.createContentFromData(slide.data, slide.index);
      this.addToCache(content);
    } // assign slide to content


    content.setSlide(slide);
    return content;
  }
  /**
   * @param {Content} content
   */


  addToCache(content) {
    // move to the end of array
    this.removeByIndex(content.index);

    this._cachedItems.push(content);

    if (this._cachedItems.length > this.limit) {
      // Destroy the first content that's not attached
      const indexToRemove = this._cachedItems.findIndex(item => {
        return !item.isAttached && !item.hasSlide;
      });

      if (indexToRemove !== -1) {
        const removedItem = this._cachedItems.splice(indexToRemove, 1)[0];

        removedItem.destroy();
      }
    }
  }
  /**
   * Removes an image from cache, does not destroy() it, just removes.
   *
   * @param {number} index
   */


  removeByIndex(index) {
    const indexToRemove = this._cachedItems.findIndex(item => item.index === index);

    if (indexToRemove !== -1) {
      this._cachedItems.splice(indexToRemove, 1);
    }
  }
  /**
   * @param {number} index
   * @returns {Content | undefined}
   */


  getContentByIndex(index) {
    return this._cachedItems.find(content => content.index === index);
  }

  destroy() {
    this._cachedItems.forEach(content => content.destroy());

    this._cachedItems = [];
  }

}

/** @typedef {import("../photoswipe.js").default} PhotoSwipe */

/** @typedef {import("../slide/slide.js").SlideData} SlideData */

/**
 * PhotoSwipe base class that can retrieve data about every slide.
 * Shared by PhotoSwipe Core and PhotoSwipe Lightbox
 */

class PhotoSwipeBase extends Eventable {
  /**
   * Get total number of slides
   *
   * @returns {number}
   */
  getNumItems() {
    var _this$options;

    let numItems = 0;
    const dataSource = (_this$options = this.options) === null || _this$options === void 0 ? void 0 : _this$options.dataSource;

    if (dataSource && 'length' in dataSource) {
      // may be an array or just object with length property
      numItems = dataSource.length;
    } else if (dataSource && 'gallery' in dataSource) {
      // query DOM elements
      if (!dataSource.items) {
        dataSource.items = this._getGalleryDOMElements(dataSource.gallery);
      }

      if (dataSource.items) {
        numItems = dataSource.items.length;
      }
    } // legacy event, before filters were introduced


    const event = this.dispatch('numItems', {
      dataSource,
      numItems
    });
    return this.applyFilters('numItems', event.numItems, dataSource);
  }
  /**
   * @param {SlideData} slideData
   * @param {number} index
   * @returns {Content}
   */


  createContentFromData(slideData, index) {
    return new Content(slideData, this, index);
  }
  /**
   * Get item data by index.
   *
   * "item data" should contain normalized information that PhotoSwipe needs to generate a slide.
   * For example, it may contain properties like
   * `src`, `srcset`, `w`, `h`, which will be used to generate a slide with image.
   *
   * @param {number} index
   * @returns {SlideData}
   */


  getItemData(index) {
    var _this$options2;

    const dataSource = (_this$options2 = this.options) === null || _this$options2 === void 0 ? void 0 : _this$options2.dataSource;
    /** @type {SlideData | HTMLElement} */

    let dataSourceItem = {};

    if (Array.isArray(dataSource)) {
      // Datasource is an array of elements
      dataSourceItem = dataSource[index];
    } else if (dataSource && 'gallery' in dataSource) {
      // dataSource has gallery property,
      // thus it was created by Lightbox, based on
      // gallery and children options
      // query DOM elements
      if (!dataSource.items) {
        dataSource.items = this._getGalleryDOMElements(dataSource.gallery);
      }

      dataSourceItem = dataSource.items[index];
    }

    let itemData = dataSourceItem;

    if (itemData instanceof Element) {
      itemData = this._domElementToItemData(itemData);
    } // Dispatching the itemData event,
    // it's a legacy verion before filters were introduced


    const event = this.dispatch('itemData', {
      itemData: itemData || {},
      index
    });
    return this.applyFilters('itemData', event.itemData, index);
  }
  /**
   * Get array of gallery DOM elements,
   * based on childSelector and gallery element.
   *
   * @param {HTMLElement} galleryElement
   * @returns {HTMLElement[]}
   */


  _getGalleryDOMElements(galleryElement) {
    var _this$options3, _this$options4;

    if ((_this$options3 = this.options) !== null && _this$options3 !== void 0 && _this$options3.children || (_this$options4 = this.options) !== null && _this$options4 !== void 0 && _this$options4.childSelector) {
      return getElementsFromOption(this.options.children, this.options.childSelector, galleryElement) || [];
    }

    return [galleryElement];
  }
  /**
   * Converts DOM element to item data object.
   *
   * @param {HTMLElement} element DOM element
   * @returns {SlideData}
   */


  _domElementToItemData(element) {
    /** @type {SlideData} */
    const itemData = {
      element
    };
    const linkEl =
    /** @type {HTMLAnchorElement} */
    element.tagName === 'A' ? element : element.querySelector('a');

    if (linkEl) {
      // src comes from data-pswp-src attribute,
      // if it's empty link href is used
      itemData.src = linkEl.dataset.pswpSrc || linkEl.href;

      if (linkEl.dataset.pswpSrcset) {
        itemData.srcset = linkEl.dataset.pswpSrcset;
      }

      itemData.width = linkEl.dataset.pswpWidth ? parseInt(linkEl.dataset.pswpWidth, 10) : 0;
      itemData.height = linkEl.dataset.pswpHeight ? parseInt(linkEl.dataset.pswpHeight, 10) : 0; // support legacy w & h properties

      itemData.w = itemData.width;
      itemData.h = itemData.height;

      if (linkEl.dataset.pswpType) {
        itemData.type = linkEl.dataset.pswpType;
      }

      const thumbnailEl = element.querySelector('img');

      if (thumbnailEl) {
        var _thumbnailEl$getAttri;

        // msrc is URL to placeholder image that's displayed before large image is loaded
        // by default it's displayed only for the first slide
        itemData.msrc = thumbnailEl.currentSrc || thumbnailEl.src;
        itemData.alt = (_thumbnailEl$getAttri = thumbnailEl.getAttribute('alt')) !== null && _thumbnailEl$getAttri !== void 0 ? _thumbnailEl$getAttri : '';
      }

      if (linkEl.dataset.pswpCropped || linkEl.dataset.cropped) {
        itemData.thumbCropped = true;
      }
    }

    return this.applyFilters('domItemData', itemData, element, linkEl);
  }
  /**
   * Lazy-load by slide data
   *
   * @param {SlideData} itemData Data about the slide
   * @param {number} index
   * @returns {Content} Image that is being decoded or false.
   */


  lazyLoadData(itemData, index) {
    return lazyLoadData(itemData, this, index);
  }

}

/** @typedef {import('./photoswipe.js').default} PhotoSwipe */

/** @typedef {import('./slide/get-thumb-bounds.js').Bounds} Bounds */

/** @typedef {import('./util/animations.js').AnimationProps} AnimationProps */
// some browsers do not paint
// elements which opacity is set to 0,
// since we need to pre-render elements for the animation -
// we set it to the minimum amount

const MIN_OPACITY = 0.003;
/**
 * Manages opening and closing transitions of the PhotoSwipe.
 *
 * It can perform zoom, fade or no transition.
 */

class Opener {
  /**
   * @param {PhotoSwipe} pswp
   */
  constructor(pswp) {
    this.pswp = pswp;
    this.isClosed = true;
    this.isOpen = false;
    this.isClosing = false;
    this.isOpening = false;
    /**
     * @private
     * @type {number | false | undefined}
     */

    this._duration = undefined;
    /** @private */

    this._useAnimation = false;
    /** @private */

    this._croppedZoom = false;
    /** @private */

    this._animateRootOpacity = false;
    /** @private */

    this._animateBgOpacity = false;
    /**
     * @private
     * @type { HTMLDivElement | HTMLImageElement | null | undefined }
     */

    this._placeholder = undefined;
    /**
     * @private
     * @type { HTMLDivElement | undefined }
     */

    this._opacityElement = undefined;
    /**
     * @private
     * @type { HTMLDivElement | undefined }
     */

    this._cropContainer1 = undefined;
    /**
     * @private
     * @type { HTMLElement | null | undefined }
     */

    this._cropContainer2 = undefined;
    /**
     * @private
     * @type {Bounds | undefined}
     */

    this._thumbBounds = undefined;
    this._prepareOpen = this._prepareOpen.bind(this); // Override initial zoom and pan position

    pswp.on('firstZoomPan', this._prepareOpen);
  }

  open() {
    this._prepareOpen();

    this._start();
  }

  close() {
    if (this.isClosed || this.isClosing || this.isOpening) {
      // if we close during opening animation
      // for now do nothing,
      // browsers aren't good at changing the direction of the CSS transition
      return;
    }

    const slide = this.pswp.currSlide;
    this.isOpen = false;
    this.isOpening = false;
    this.isClosing = true;
    this._duration = this.pswp.options.hideAnimationDuration;

    if (slide && slide.currZoomLevel * slide.width >= this.pswp.options.maxWidthToAnimate) {
      this._duration = 0;
    }

    this._applyStartProps();

    setTimeout(() => {
      this._start();
    }, this._croppedZoom ? 30 : 0);
  }
  /** @private */


  _prepareOpen() {
    this.pswp.off('firstZoomPan', this._prepareOpen);

    if (!this.isOpening) {
      const slide = this.pswp.currSlide;
      this.isOpening = true;
      this.isClosing = false;
      this._duration = this.pswp.options.showAnimationDuration;

      if (slide && slide.zoomLevels.initial * slide.width >= this.pswp.options.maxWidthToAnimate) {
        this._duration = 0;
      }

      this._applyStartProps();
    }
  }
  /** @private */


  _applyStartProps() {
    const {
      pswp
    } = this;
    const slide = this.pswp.currSlide;
    const {
      options
    } = pswp;

    if (options.showHideAnimationType === 'fade') {
      options.showHideOpacity = true;
      this._thumbBounds = undefined;
    } else if (options.showHideAnimationType === 'none') {
      options.showHideOpacity = false;
      this._duration = 0;
      this._thumbBounds = undefined;
    } else if (this.isOpening && pswp._initialThumbBounds) {
      // Use initial bounds if defined
      this._thumbBounds = pswp._initialThumbBounds;
    } else {
      this._thumbBounds = this.pswp.getThumbBounds();
    }

    this._placeholder = slide === null || slide === void 0 ? void 0 : slide.getPlaceholderElement();
    pswp.animations.stopAll(); // Discard animations when duration is less than 50ms

    this._useAnimation = Boolean(this._duration && this._duration > 50);
    this._animateZoom = Boolean(this._thumbBounds) && (slide === null || slide === void 0 ? void 0 : slide.content.usePlaceholder()) && (!this.isClosing || !pswp.mainScroll.isShifted());

    if (!this._animateZoom) {
      this._animateRootOpacity = true;

      if (this.isOpening && slide) {
        slide.zoomAndPanToInitial();
        slide.applyCurrentZoomPan();
      }
    } else {
      var _options$showHideOpac;

      this._animateRootOpacity = (_options$showHideOpac = options.showHideOpacity) !== null && _options$showHideOpac !== void 0 ? _options$showHideOpac : false;
    }

    this._animateBgOpacity = !this._animateRootOpacity && this.pswp.options.bgOpacity > MIN_OPACITY;
    this._opacityElement = this._animateRootOpacity ? pswp.element : pswp.bg;

    if (!this._useAnimation) {
      this._duration = 0;
      this._animateZoom = false;
      this._animateBgOpacity = false;
      this._animateRootOpacity = true;

      if (this.isOpening) {
        if (pswp.element) {
          pswp.element.style.opacity = String(MIN_OPACITY);
        }

        pswp.applyBgOpacity(1);
      }

      return;
    }

    if (this._animateZoom && this._thumbBounds && this._thumbBounds.innerRect) {
      var _this$pswp$currSlide;

      // Properties are used when animation from cropped thumbnail
      this._croppedZoom = true;
      this._cropContainer1 = this.pswp.container;
      this._cropContainer2 = (_this$pswp$currSlide = this.pswp.currSlide) === null || _this$pswp$currSlide === void 0 ? void 0 : _this$pswp$currSlide.holderElement;

      if (pswp.container) {
        pswp.container.style.overflow = 'hidden';
        pswp.container.style.width = pswp.viewportSize.x + 'px';
      }
    } else {
      this._croppedZoom = false;
    }

    if (this.isOpening) {
      // Apply styles before opening transition
      if (this._animateRootOpacity) {
        if (pswp.element) {
          pswp.element.style.opacity = String(MIN_OPACITY);
        }

        pswp.applyBgOpacity(1);
      } else {
        if (this._animateBgOpacity && pswp.bg) {
          pswp.bg.style.opacity = String(MIN_OPACITY);
        }

        if (pswp.element) {
          pswp.element.style.opacity = '1';
        }
      }

      if (this._animateZoom) {
        this._setClosedStateZoomPan();

        if (this._placeholder) {
          // tell browser that we plan to animate the placeholder
          this._placeholder.style.willChange = 'transform'; // hide placeholder to allow hiding of
          // elements that overlap it (such as icons over the thumbnail)

          this._placeholder.style.opacity = String(MIN_OPACITY);
        }
      }
    } else if (this.isClosing) {
      // hide nearby slides to make sure that
      // they are not painted during the transition
      if (pswp.mainScroll.itemHolders[0]) {
        pswp.mainScroll.itemHolders[0].el.style.display = 'none';
      }

      if (pswp.mainScroll.itemHolders[2]) {
        pswp.mainScroll.itemHolders[2].el.style.display = 'none';
      }

      if (this._croppedZoom) {
        if (pswp.mainScroll.x !== 0) {
          // shift the main scroller to zero position
          pswp.mainScroll.resetPosition();
          pswp.mainScroll.resize();
        }
      }
    }
  }
  /** @private */


  _start() {
    if (this.isOpening && this._useAnimation && this._placeholder && this._placeholder.tagName === 'IMG') {
      // To ensure smooth animation
      // we wait till the current slide image placeholder is decoded,
      // but no longer than 250ms,
      // and no shorter than 50ms
      // (just using requestanimationframe is not enough in Firefox,
      // for some reason)
      new Promise(resolve => {
        let decoded = false;
        let isDelaying = true;
        decodeImage(
        /** @type {HTMLImageElement} */
        this._placeholder).finally(() => {
          decoded = true;

          if (!isDelaying) {
            resolve(true);
          }
        });
        setTimeout(() => {
          isDelaying = false;

          if (decoded) {
            resolve(true);
          }
        }, 50);
        setTimeout(resolve, 250);
      }).finally(() => this._initiate());
    } else {
      this._initiate();
    }
  }
  /** @private */


  _initiate() {
    var _this$pswp$element, _this$pswp$element2;

    (_this$pswp$element = this.pswp.element) === null || _this$pswp$element === void 0 || _this$pswp$element.style.setProperty('--pswp-transition-duration', this._duration + 'ms');
    this.pswp.dispatch(this.isOpening ? 'openingAnimationStart' : 'closingAnimationStart'); // legacy event

    this.pswp.dispatch(
    /** @type {'initialZoomIn' | 'initialZoomOut'} */
    'initialZoom' + (this.isOpening ? 'In' : 'Out'));
    (_this$pswp$element2 = this.pswp.element) === null || _this$pswp$element2 === void 0 || _this$pswp$element2.classList.toggle('pswp--ui-visible', this.isOpening);

    if (this.isOpening) {
      if (this._placeholder) {
        // unhide the placeholder
        this._placeholder.style.opacity = '1';
      }

      this._animateToOpenState();
    } else if (this.isClosing) {
      this._animateToClosedState();
    }

    if (!this._useAnimation) {
      this._onAnimationComplete();
    }
  }
  /** @private */


  _onAnimationComplete() {
    const {
      pswp
    } = this;
    this.isOpen = this.isOpening;
    this.isClosed = this.isClosing;
    this.isOpening = false;
    this.isClosing = false;
    pswp.dispatch(this.isOpen ? 'openingAnimationEnd' : 'closingAnimationEnd'); // legacy event

    pswp.dispatch(
    /** @type {'initialZoomInEnd' | 'initialZoomOutEnd'} */
    'initialZoom' + (this.isOpen ? 'InEnd' : 'OutEnd'));

    if (this.isClosed) {
      pswp.destroy();
    } else if (this.isOpen) {
      var _pswp$currSlide;

      if (this._animateZoom && pswp.container) {
        pswp.container.style.overflow = 'visible';
        pswp.container.style.width = '100%';
      }

      (_pswp$currSlide = pswp.currSlide) === null || _pswp$currSlide === void 0 || _pswp$currSlide.applyCurrentZoomPan();
    }
  }
  /** @private */


  _animateToOpenState() {
    const {
      pswp
    } = this;

    if (this._animateZoom) {
      if (this._croppedZoom && this._cropContainer1 && this._cropContainer2) {
        this._animateTo(this._cropContainer1, 'transform', 'translate3d(0,0,0)');

        this._animateTo(this._cropContainer2, 'transform', 'none');
      }

      if (pswp.currSlide) {
        pswp.currSlide.zoomAndPanToInitial();

        this._animateTo(pswp.currSlide.container, 'transform', pswp.currSlide.getCurrentTransform());
      }
    }

    if (this._animateBgOpacity && pswp.bg) {
      this._animateTo(pswp.bg, 'opacity', String(pswp.options.bgOpacity));
    }

    if (this._animateRootOpacity && pswp.element) {
      this._animateTo(pswp.element, 'opacity', '1');
    }
  }
  /** @private */


  _animateToClosedState() {
    const {
      pswp
    } = this;

    if (this._animateZoom) {
      this._setClosedStateZoomPan(true);
    } // do not animate opacity if it's already at 0


    if (this._animateBgOpacity && pswp.bgOpacity > 0.01 && pswp.bg) {
      this._animateTo(pswp.bg, 'opacity', '0');
    }

    if (this._animateRootOpacity && pswp.element) {
      this._animateTo(pswp.element, 'opacity', '0');
    }
  }
  /**
   * @private
   * @param {boolean} [animate]
   */


  _setClosedStateZoomPan(animate) {
    if (!this._thumbBounds) return;
    const {
      pswp
    } = this;
    const {
      innerRect
    } = this._thumbBounds;
    const {
      currSlide,
      viewportSize
    } = pswp;

    if (this._croppedZoom && innerRect && this._cropContainer1 && this._cropContainer2) {
      const containerOnePanX = -viewportSize.x + (this._thumbBounds.x - innerRect.x) + innerRect.w;
      const containerOnePanY = -viewportSize.y + (this._thumbBounds.y - innerRect.y) + innerRect.h;
      const containerTwoPanX = viewportSize.x - innerRect.w;
      const containerTwoPanY = viewportSize.y - innerRect.h;

      if (animate) {
        this._animateTo(this._cropContainer1, 'transform', toTransformString(containerOnePanX, containerOnePanY));

        this._animateTo(this._cropContainer2, 'transform', toTransformString(containerTwoPanX, containerTwoPanY));
      } else {
        setTransform(this._cropContainer1, containerOnePanX, containerOnePanY);
        setTransform(this._cropContainer2, containerTwoPanX, containerTwoPanY);
      }
    }

    if (currSlide) {
      equalizePoints(currSlide.pan, innerRect || this._thumbBounds);
      currSlide.currZoomLevel = this._thumbBounds.w / currSlide.width;

      if (animate) {
        this._animateTo(currSlide.container, 'transform', currSlide.getCurrentTransform());
      } else {
        currSlide.applyCurrentZoomPan();
      }
    }
  }
  /**
   * @private
   * @param {HTMLElement} target
   * @param {'transform' | 'opacity'} prop
   * @param {string} propValue
   */


  _animateTo(target, prop, propValue) {
    if (!this._duration) {
      target.style[prop] = propValue;
      return;
    }

    const {
      animations
    } = this.pswp;
    /** @type {AnimationProps} */

    const animProps = {
      duration: this._duration,
      easing: this.pswp.options.easing,
      onComplete: () => {
        if (!animations.activeAnimations.length) {
          this._onAnimationComplete();
        }
      },
      target
    };
    animProps[prop] = propValue;
    animations.startTransition(animProps);
  }

}

/**
 * @template T
 * @typedef {import('./types.js').Type<T>} Type<T>
 */

/** @typedef {import('./slide/slide.js').SlideData} SlideData */

/** @typedef {import('./slide/zoom-level.js').ZoomLevelOption} ZoomLevelOption */

/** @typedef {import('./ui/ui-element.js').UIElementData} UIElementData */

/** @typedef {import('./main-scroll.js').ItemHolder} ItemHolder */

/** @typedef {import('./core/eventable.js').PhotoSwipeEventsMap} PhotoSwipeEventsMap */

/** @typedef {import('./core/eventable.js').PhotoSwipeFiltersMap} PhotoSwipeFiltersMap */

/** @typedef {import('./slide/get-thumb-bounds').Bounds} Bounds */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {import('./core/eventable.js').EventCallback<T>} EventCallback<T>
 */

/**
 * @template {keyof PhotoSwipeEventsMap} T
 * @typedef {import('./core/eventable.js').AugmentedEvent<T>} AugmentedEvent<T>
 */

/** @typedef {{ x: number; y: number; id?: string | number }} Point */

/** @typedef {{ top: number; bottom: number; left: number; right: number }} Padding */

/** @typedef {SlideData[]} DataSourceArray */

/** @typedef {{ gallery: HTMLElement; items?: HTMLElement[] }} DataSourceObject */

/** @typedef {DataSourceArray | DataSourceObject} DataSource */

/** @typedef {(point: Point, originalEvent: PointerEvent) => void} ActionFn */

/** @typedef {'close' | 'next' | 'zoom' | 'zoom-or-close' | 'toggle-controls'} ActionType */

/** @typedef {Type<PhotoSwipe> | { default: Type<PhotoSwipe> }} PhotoSwipeModule */

/** @typedef {PhotoSwipeModule | Promise<PhotoSwipeModule> | (() => Promise<PhotoSwipeModule>)} PhotoSwipeModuleOption */

/**
 * @typedef {string | NodeListOf<HTMLElement> | HTMLElement[] | HTMLElement} ElementProvider
 */

/** @typedef {Partial<PreparedPhotoSwipeOptions>} PhotoSwipeOptions https://photoswipe.com/options/ */

/**
 * @typedef {Object} PreparedPhotoSwipeOptions
 *
 * @prop {DataSource} [dataSource]
 * Pass an array of any items via dataSource option. Its length will determine amount of slides
 * (which may be modified further from numItems event).
 *
 * Each item should contain data that you need to generate slide
 * (for image slide it would be src (image URL), width (image width), height, srcset, alt).
 *
 * If these properties are not present in your initial array, you may "pre-parse" each item from itemData filter.
 *
 * @prop {number} bgOpacity
 * Background backdrop opacity, always define it via this option and not via CSS rgba color.
 *
 * @prop {number} spacing
 * Spacing between slides. Defined as ratio relative to the viewport width (0.1 = 10% of viewport).
 *
 * @prop {boolean} allowPanToNext
 * Allow swipe navigation to the next slide when the current slide is zoomed. Does not apply to mouse events.
 *
 * @prop {boolean} loop
 * If set to true you'll be able to swipe from the last to the first image.
 * Option is always false when there are less than 3 slides.
 *
 * @prop {boolean} [wheelToZoom]
 * By default PhotoSwipe zooms image with ctrl-wheel, if you enable this option - image will zoom just via wheel.
 *
 * @prop {boolean} pinchToClose
 * Pinch touch gesture to close the gallery.
 *
 * @prop {boolean} closeOnVerticalDrag
 * Vertical drag gesture to close the PhotoSwipe.
 *
 * @prop {Padding} [padding]
 * Slide area padding (in pixels).
 *
 * @prop {(viewportSize: Point, itemData: SlideData, index: number) => Padding} [paddingFn]
 * The option is checked frequently, so make sure it's performant. Overrides padding option if defined. For example:
 *
 * @prop {number | false} hideAnimationDuration
 * Transition duration in milliseconds, can be 0.
 *
 * @prop {number | false} showAnimationDuration
 * Transition duration in milliseconds, can be 0.
 *
 * @prop {number | false} zoomAnimationDuration
 * Transition duration in milliseconds, can be 0.
 *
 * @prop {string} easing
 * String, 'cubic-bezier(.4,0,.22,1)'. CSS easing function for open/close/zoom transitions.
 *
 * @prop {boolean} escKey
 * Esc key to close.
 *
 * @prop {boolean} arrowKeys
 * Left/right arrow keys for navigation.
 *
 * @prop {boolean} trapFocus
 * Trap focus within PhotoSwipe element while it's open.
 *
 * @prop {boolean} returnFocus
 * Restore focus the last active element after PhotoSwipe is closed.
 *
 * @prop {boolean} clickToCloseNonZoomable
 * If image is not zoomable (for example, smaller than viewport) it can be closed by clicking on it.
 *
 * @prop {ActionType | ActionFn | false} imageClickAction
 * Refer to click and tap actions page.
 *
 * @prop {ActionType | ActionFn | false} bgClickAction
 * Refer to click and tap actions page.
 *
 * @prop {ActionType | ActionFn | false} tapAction
 * Refer to click and tap actions page.
 *
 * @prop {ActionType | ActionFn | false} doubleTapAction
 * Refer to click and tap actions page.
 *
 * @prop {number} preloaderDelay
 * Delay before the loading indicator will be displayed,
 * if image is loaded during it - the indicator will not be displayed at all. Can be zero.
 *
 * @prop {string} indexIndicatorSep
 * Used for slide count indicator ("1 of 10 ").
 *
 * @prop {(options: PhotoSwipeOptions, pswp: PhotoSwipeBase) => Point} [getViewportSizeFn]
 * A function that should return slide viewport width and height, in format {x: 100, y: 100}.
 *
 * @prop {string} errorMsg
 * Message to display when the image wasn't able to load. If you need to display HTML - use contentErrorElement filter.
 *
 * @prop {[number, number]} preload
 * Lazy loading of nearby slides based on direction of movement. Should be an array with two integers,
 * first one - number of items to preload before the current image, second one - after the current image.
 * Two nearby images are always loaded.
 *
 * @prop {string} [mainClass]
 * Class that will be added to the root element of PhotoSwipe, may contain multiple separated by space.
 * Example on Styling page.
 *
 * @prop {HTMLElement} [appendToEl]
 * Element to which PhotoSwipe dialog will be appended when it opens.
 *
 * @prop {number} maxWidthToAnimate
 * Maximum width of image to animate, if initial rendered image width
 * is larger than this value - the opening/closing transition will be automatically disabled.
 *
 * @prop {string} [closeTitle]
 * Translating
 *
 * @prop {string} [zoomTitle]
 * Translating
 *
 * @prop {string} [arrowPrevTitle]
 * Translating
 *
 * @prop {string} [arrowNextTitle]
 * Translating
 *
 * @prop {'zoom' | 'fade' | 'none'} [showHideAnimationType]
 * To adjust opening or closing transition type use lightbox option `showHideAnimationType` (`String`).
 * It supports three values - `zoom` (default), `fade` (default if there is no thumbnail) and `none`.
 *
 * Animations are automatically disabled if user `(prefers-reduced-motion: reduce)`.
 *
 * @prop {number} index
 * Defines start slide index.
 *
 * @prop {(e: MouseEvent) => number} [getClickedIndexFn]
 *
 * @prop {boolean} [arrowPrev]
 * @prop {boolean} [arrowNext]
 * @prop {boolean} [zoom]
 * @prop {boolean} [close]
 * @prop {boolean} [counter]
 *
 * @prop {string} [arrowPrevSVG]
 * @prop {string} [arrowNextSVG]
 * @prop {string} [zoomSVG]
 * @prop {string} [closeSVG]
 * @prop {string} [counterSVG]
 *
 * @prop {string} [arrowPrevTitle]
 * @prop {string} [arrowNextTitle]
 * @prop {string} [zoomTitle]
 * @prop {string} [closeTitle]
 * @prop {string} [counterTitle]
 *
 * @prop {ZoomLevelOption} [initialZoomLevel]
 * @prop {ZoomLevelOption} [secondaryZoomLevel]
 * @prop {ZoomLevelOption} [maxZoomLevel]
 *
 * @prop {boolean} [mouseMovePan]
 * @prop {Point | null} [initialPointerPos]
 * @prop {boolean} [showHideOpacity]
 *
 * @prop {PhotoSwipeModuleOption} [pswpModule]
 * @prop {() => Promise<any>} [openPromise]
 * @prop {boolean} [preloadFirstSlide]
 * @prop {ElementProvider} [gallery]
 * @prop {string} [gallerySelector]
 * @prop {ElementProvider} [children]
 * @prop {string} [childSelector]
 * @prop {string | false} [thumbSelector]
 */

/** @type {PreparedPhotoSwipeOptions} */

const defaultOptions = {
  allowPanToNext: true,
  spacing: 0.1,
  loop: true,
  pinchToClose: true,
  closeOnVerticalDrag: true,
  hideAnimationDuration: 333,
  showAnimationDuration: 333,
  zoomAnimationDuration: 333,
  escKey: true,
  arrowKeys: true,
  trapFocus: true,
  returnFocus: true,
  maxWidthToAnimate: 4000,
  clickToCloseNonZoomable: true,
  imageClickAction: 'zoom-or-close',
  bgClickAction: 'close',
  tapAction: 'toggle-controls',
  doubleTapAction: 'zoom',
  indexIndicatorSep: ' / ',
  preloaderDelay: 2000,
  bgOpacity: 0.8,
  index: 0,
  errorMsg: 'The image cannot be loaded',
  preload: [1, 2],
  easing: 'cubic-bezier(.4,0,.22,1)'
};
/**
 * PhotoSwipe Core
 */

class PhotoSwipe extends PhotoSwipeBase {
  /**
   * @param {PhotoSwipeOptions} [options]
   */
  constructor(options) {
    super();
    this.options = this._prepareOptions(options || {});
    /**
     * offset of viewport relative to document
     *
     * @type {Point}
     */

    this.offset = {
      x: 0,
      y: 0
    };
    /**
     * @type {Point}
     * @private
     */

    this._prevViewportSize = {
      x: 0,
      y: 0
    };
    /**
     * Size of scrollable PhotoSwipe viewport
     *
     * @type {Point}
     */

    this.viewportSize = {
      x: 0,
      y: 0
    };
    /**
     * background (backdrop) opacity
     */

    this.bgOpacity = 1;
    this.currIndex = 0;
    this.potentialIndex = 0;
    this.isOpen = false;
    this.isDestroying = false;
    this.hasMouse = false;
    /**
     * @private
     * @type {SlideData}
     */

    this._initialItemData = {};
    /** @type {Bounds | undefined} */

    this._initialThumbBounds = undefined;
    /** @type {HTMLDivElement | undefined} */

    this.topBar = undefined;
    /** @type {HTMLDivElement | undefined} */

    this.element = undefined;
    /** @type {HTMLDivElement | undefined} */

    this.template = undefined;
    /** @type {HTMLDivElement | undefined} */

    this.container = undefined;
    /** @type {HTMLElement | undefined} */

    this.scrollWrap = undefined;
    /** @type {Slide | undefined} */

    this.currSlide = undefined;
    this.events = new DOMEvents();
    this.animations = new Animations();
    this.mainScroll = new MainScroll(this);
    this.gestures = new Gestures(this);
    this.opener = new Opener(this);
    this.keyboard = new Keyboard(this);
    this.contentLoader = new ContentLoader(this);
  }
  /** @returns {boolean} */


  init() {
    if (this.isOpen || this.isDestroying) {
      return false;
    }

    this.isOpen = true;
    this.dispatch('init'); // legacy

    this.dispatch('beforeOpen');

    this._createMainStructure(); // add classes to the root element of PhotoSwipe


    let rootClasses = 'pswp--open';

    if (this.gestures.supportsTouch) {
      rootClasses += ' pswp--touch';
    }

    if (this.options.mainClass) {
      rootClasses += ' ' + this.options.mainClass;
    }

    if (this.element) {
      this.element.className += ' ' + rootClasses;
    }

    this.currIndex = this.options.index || 0;
    this.potentialIndex = this.currIndex;
    this.dispatch('firstUpdate'); // starting index can be modified here
    // initialize scroll wheel handler to block the scroll

    this.scrollWheel = new ScrollWheel(this); // sanitize index

    if (Number.isNaN(this.currIndex) || this.currIndex < 0 || this.currIndex >= this.getNumItems()) {
      this.currIndex = 0;
    }

    if (!this.gestures.supportsTouch) {
      // enable mouse features if no touch support detected
      this.mouseDetected();
    } // causes forced synchronous layout


    this.updateSize();
    this.offset.y = window.pageYOffset;
    this._initialItemData = this.getItemData(this.currIndex);
    this.dispatch('gettingData', {
      index: this.currIndex,
      data: this._initialItemData,
      slide: undefined
    }); // *Layout* - calculate size and position of elements here

    this._initialThumbBounds = this.getThumbBounds();
    this.dispatch('initialLayout');
    this.on('openingAnimationEnd', () => {
      const {
        itemHolders
      } = this.mainScroll; // Add content to the previous and next slide

      if (itemHolders[0]) {
        itemHolders[0].el.style.display = 'block';
        this.setContent(itemHolders[0], this.currIndex - 1);
      }

      if (itemHolders[2]) {
        itemHolders[2].el.style.display = 'block';
        this.setContent(itemHolders[2], this.currIndex + 1);
      }

      this.appendHeavy();
      this.contentLoader.updateLazy();
      this.events.add(window, 'resize', this._handlePageResize.bind(this));
      this.events.add(window, 'scroll', this._updatePageScrollOffset.bind(this));
      this.dispatch('bindEvents');
    }); // set content for center slide (first time)

    if (this.mainScroll.itemHolders[1]) {
      this.setContent(this.mainScroll.itemHolders[1], this.currIndex);
    }

    this.dispatch('change');
    this.opener.open();
    this.dispatch('afterInit');
    return true;
  }
  /**
   * Get looped slide index
   * (for example, -1 will return the last slide)
   *
   * @param {number} index
   * @returns {number}
   */


  getLoopedIndex(index) {
    const numSlides = this.getNumItems();

    if (this.options.loop) {
      if (index > numSlides - 1) {
        index -= numSlides;
      }

      if (index < 0) {
        index += numSlides;
      }
    }

    return clamp(index, 0, numSlides - 1);
  }

  appendHeavy() {
    this.mainScroll.itemHolders.forEach(itemHolder => {
      var _itemHolder$slide;

      (_itemHolder$slide = itemHolder.slide) === null || _itemHolder$slide === void 0 || _itemHolder$slide.appendHeavy();
    });
  }
  /**
   * Change the slide
   * @param {number} index New index
   */


  goTo(index) {
    this.mainScroll.moveIndexBy(this.getLoopedIndex(index) - this.potentialIndex);
  }
  /**
   * Go to the next slide.
   */


  next() {
    this.goTo(this.potentialIndex + 1);
  }
  /**
   * Go to the previous slide.
   */


  prev() {
    this.goTo(this.potentialIndex - 1);
  }
  /**
   * @see slide/slide.js zoomTo
   *
   * @param {Parameters<Slide['zoomTo']>} args
   */


  zoomTo(...args) {
    var _this$currSlide;

    (_this$currSlide = this.currSlide) === null || _this$currSlide === void 0 || _this$currSlide.zoomTo(...args);
  }
  /**
   * @see slide/slide.js toggleZoom
   */


  toggleZoom() {
    var _this$currSlide2;

    (_this$currSlide2 = this.currSlide) === null || _this$currSlide2 === void 0 || _this$currSlide2.toggleZoom();
  }
  /**
   * Close the gallery.
   * After closing transition ends - destroy it
   */


  close() {
    if (!this.opener.isOpen || this.isDestroying) {
      return;
    }

    this.isDestroying = true;
    this.dispatch('close');
    this.events.removeAll();
    this.opener.close();
  }
  /**
   * Destroys the gallery:
   * - instantly closes the gallery
   * - unbinds events,
   * - cleans intervals and timeouts
   * - removes elements from DOM
   */


  destroy() {
    var _this$element;

    if (!this.isDestroying) {
      this.options.showHideAnimationType = 'none';
      this.close();
      return;
    }

    this.dispatch('destroy');
    this._listeners = {};

    if (this.scrollWrap) {
      this.scrollWrap.ontouchmove = null;
      this.scrollWrap.ontouchend = null;
    }

    (_this$element = this.element) === null || _this$element === void 0 || _this$element.remove();
    this.mainScroll.itemHolders.forEach(itemHolder => {
      var _itemHolder$slide2;

      (_itemHolder$slide2 = itemHolder.slide) === null || _itemHolder$slide2 === void 0 || _itemHolder$slide2.destroy();
    });
    this.contentLoader.destroy();
    this.events.removeAll();
  }
  /**
   * Refresh/reload content of a slide by its index
   *
   * @param {number} slideIndex
   */


  refreshSlideContent(slideIndex) {
    this.contentLoader.removeByIndex(slideIndex);
    this.mainScroll.itemHolders.forEach((itemHolder, i) => {
      var _this$currSlide$index, _this$currSlide3;

      let potentialHolderIndex = ((_this$currSlide$index = (_this$currSlide3 = this.currSlide) === null || _this$currSlide3 === void 0 ? void 0 : _this$currSlide3.index) !== null && _this$currSlide$index !== void 0 ? _this$currSlide$index : 0) - 1 + i;

      if (this.canLoop()) {
        potentialHolderIndex = this.getLoopedIndex(potentialHolderIndex);
      }

      if (potentialHolderIndex === slideIndex) {
        // set the new slide content
        this.setContent(itemHolder, slideIndex, true); // activate the new slide if it's current

        if (i === 1) {
          var _itemHolder$slide3;

          this.currSlide = itemHolder.slide;
          (_itemHolder$slide3 = itemHolder.slide) === null || _itemHolder$slide3 === void 0 || _itemHolder$slide3.setIsActive(true);
        }
      }
    });
    this.dispatch('change');
  }
  /**
   * Set slide content
   *
   * @param {ItemHolder} holder mainScroll.itemHolders array item
   * @param {number} index Slide index
   * @param {boolean} [force] If content should be set even if index wasn't changed
   */


  setContent(holder, index, force) {
    if (this.canLoop()) {
      index = this.getLoopedIndex(index);
    }

    if (holder.slide) {
      if (holder.slide.index === index && !force) {
        // exit if holder already contains this slide
        // this could be common when just three slides are used
        return;
      } // destroy previous slide


      holder.slide.destroy();
      holder.slide = undefined;
    } // exit if no loop and index is out of bounds


    if (!this.canLoop() && (index < 0 || index >= this.getNumItems())) {
      return;
    }

    const itemData = this.getItemData(index);
    holder.slide = new Slide(itemData, index, this); // set current slide

    if (index === this.currIndex) {
      this.currSlide = holder.slide;
    }

    holder.slide.append(holder.el);
  }
  /** @returns {Point} */


  getViewportCenterPoint() {
    return {
      x: this.viewportSize.x / 2,
      y: this.viewportSize.y / 2
    };
  }
  /**
   * Update size of all elements.
   * Executed on init and on page resize.
   *
   * @param {boolean} [force] Update size even if size of viewport was not changed.
   */


  updateSize(force) {
    // let item;
    // let itemIndex;
    if (this.isDestroying) {
      // exit if PhotoSwipe is closed or closing
      // (to avoid errors, as resize event might be delayed)
      return;
    } //const newWidth = this.scrollWrap.clientWidth;
    //const newHeight = this.scrollWrap.clientHeight;


    const newViewportSize = getViewportSize(this.options, this);

    if (!force && pointsEqual(newViewportSize, this._prevViewportSize)) {
      // Exit if dimensions were not changed
      return;
    } //this._prevViewportSize.x = newWidth;
    //this._prevViewportSize.y = newHeight;


    equalizePoints(this._prevViewportSize, newViewportSize);
    this.dispatch('beforeResize');
    equalizePoints(this.viewportSize, this._prevViewportSize);

    this._updatePageScrollOffset();

    this.dispatch('viewportSize'); // Resize slides only after opener animation is finished
    // and don't re-calculate size on inital size update

    this.mainScroll.resize(this.opener.isOpen);

    if (!this.hasMouse && window.matchMedia('(any-hover: hover)').matches) {
      this.mouseDetected();
    }

    this.dispatch('resize');
  }
  /**
   * @param {number} opacity
   */


  applyBgOpacity(opacity) {
    this.bgOpacity = Math.max(opacity, 0);

    if (this.bg) {
      this.bg.style.opacity = String(this.bgOpacity * this.options.bgOpacity);
    }
  }
  /**
   * Whether mouse is detected
   */


  mouseDetected() {
    if (!this.hasMouse) {
      var _this$element2;

      this.hasMouse = true;
      (_this$element2 = this.element) === null || _this$element2 === void 0 || _this$element2.classList.add('pswp--has_mouse');
    }
  }
  /**
   * Page resize event handler
   *
   * @private
   */


  _handlePageResize() {
    this.updateSize(); // In iOS webview, if element size depends on document size,
    // it'll be measured incorrectly in resize event
    //
    // https://bugs.webkit.org/show_bug.cgi?id=170595
    // https://hackernoon.com/onresize-event-broken-in-mobile-safari-d8469027bf4d

    if (/iPhone|iPad|iPod/i.test(window.navigator.userAgent)) {
      setTimeout(() => {
        this.updateSize();
      }, 500);
    }
  }
  /**
   * Page scroll offset is used
   * to get correct coordinates
   * relative to PhotoSwipe viewport.
   *
   * @private
   */


  _updatePageScrollOffset() {
    this.setScrollOffset(0, window.pageYOffset);
  }
  /**
   * @param {number} x
   * @param {number} y
   */


  setScrollOffset(x, y) {
    this.offset.x = x;
    this.offset.y = y;
    this.dispatch('updateScrollOffset');
  }
  /**
   * Create main HTML structure of PhotoSwipe,
   * and add it to DOM
   *
   * @private
   */


  _createMainStructure() {
    // root DOM element of PhotoSwipe (.pswp)
    this.element = createElement('pswp', 'div');
    this.element.setAttribute('tabindex', '-1');
    this.element.setAttribute('role', 'dialog'); // template is legacy prop

    this.template = this.element; // Background is added as a separate element,
    // as animating opacity is faster than animating rgba()

    this.bg = createElement('pswp__bg', 'div', this.element);
    this.scrollWrap = createElement('pswp__scroll-wrap', 'section', this.element);
    this.container = createElement('pswp__container', 'div', this.scrollWrap); // aria pattern: carousel

    this.scrollWrap.setAttribute('aria-roledescription', 'carousel');
    this.container.setAttribute('aria-live', 'off');
    this.container.setAttribute('id', 'pswp__items');
    this.mainScroll.appendHolders();
    this.ui = new UI(this);
    this.ui.init(); // append to DOM

    (this.options.appendToEl || document.body).appendChild(this.element);
  }
  /**
   * Get position and dimensions of small thumbnail
   *   {x:,y:,w:}
   *
   * Height is optional (calculated based on the large image)
   *
   * @returns {Bounds | undefined}
   */


  getThumbBounds() {
    return getThumbBounds(this.currIndex, this.currSlide ? this.currSlide.data : this._initialItemData, this);
  }
  /**
   * If the PhotoSwipe can have continuous loop
   * @returns Boolean
   */


  canLoop() {
    return this.options.loop && this.getNumItems() > 2;
  }
  /**
   * @private
   * @param {PhotoSwipeOptions} options
   * @returns {PreparedPhotoSwipeOptions}
   */


  _prepareOptions(options) {
    if (window.matchMedia('(prefers-reduced-motion), (update: slow)').matches) {
      options.showHideAnimationType = 'none';
      options.zoomAnimationDuration = 0;
    }
    /** @type {PreparedPhotoSwipeOptions} */


    return { ...defaultOptions,
      ...options
    };
  }

}

export { PhotoSwipe as default };
//# sourceMappingURL=photoswipe.esm.js.map


=== END OF FILE ===



--- FILE: media/photoswipe/photoswipe.esm.min.js ---

/*!
  * PhotoSwipe 5.4.4 - https://photoswipe.com
  * (c) 2024 Dmytro Semenov
  */
function t(t,i,s){const h=document.createElement(i);return t&&(h.className=t),s&&s.appendChild(h),h}function i(t,i){return t.x=i.x,t.y=i.y,void 0!==i.id&&(t.id=i.id),t}function s(t){t.x=Math.round(t.x),t.y=Math.round(t.y)}function h(t,i){const s=Math.abs(t.x-i.x),h=Math.abs(t.y-i.y);return Math.sqrt(s*s+h*h)}function e(t,i){return t.x===i.x&&t.y===i.y}function n(t,i,s){return Math.min(Math.max(t,i),s)}function o(t,i,s){let h=`translate3d(${t}px,${i||0}px,0)`;return void 0!==s&&(h+=` scale3d(${s},${s},1)`),h}function r(t,i,s,h){t.style.transform=o(i,s,h)}function a(t,i,s,h){t.style.transition=i?`${i} ${s}ms ${h||"cubic-bezier(.4,0,.22,1)"}`:"none"}function l(t,i,s){t.style.width="number"==typeof i?`${i}px`:i,t.style.height="number"==typeof s?`${s}px`:s}const c="idle",d="loading",u="loaded",p="error";function m(){return!(!navigator.vendor||!navigator.vendor.match(/apple/i))}let v=!1;try{window.addEventListener("test",null,Object.defineProperty({},"passive",{get:()=>{v=!0}}))}catch(t){}class f{constructor(){this.t=[]}add(t,i,s,h){this.i(t,i,s,h)}remove(t,i,s,h){this.i(t,i,s,h,!0)}removeAll(){this.t.forEach((t=>{this.i(t.target,t.type,t.listener,t.passive,!0,!0)})),this.t=[]}i(t,i,s,h,e,n){if(!t)return;const o=e?"removeEventListener":"addEventListener";i.split(" ").forEach((i=>{if(i){n||(e?this.t=this.t.filter((h=>h.type!==i||h.listener!==s||h.target!==t)):this.t.push({target:t,type:i,listener:s,passive:h}));const r=!!v&&{passive:h||!1};t[o](i,s,r)}}))}}function w(t,i){if(t.getViewportSizeFn){const s=t.getViewportSizeFn(t,i);if(s)return s}return{x:document.documentElement.clientWidth,y:window.innerHeight}}function g(t,i,s,h,e){let n=0;if(i.paddingFn)n=i.paddingFn(s,h,e)[t];else if(i.padding)n=i.padding[t];else{const s="padding"+t[0].toUpperCase()+t.slice(1);i[s]&&(n=i[s])}return Number(n)||0}function y(t,i,s,h){return{x:i.x-g("left",t,i,s,h)-g("right",t,i,s,h),y:i.y-g("top",t,i,s,h)-g("bottom",t,i,s,h)}}class _{constructor(t){this.slide=t,this.currZoomLevel=1,this.center={x:0,y:0},this.max={x:0,y:0},this.min={x:0,y:0}}update(t){this.currZoomLevel=t,this.slide.width?(this.o("x"),this.o("y"),this.slide.pswp.dispatch("calcBounds",{slide:this.slide})):this.reset()}o(t){const{pswp:i}=this.slide,s=this.slide["x"===t?"width":"height"]*this.currZoomLevel,h=g("x"===t?"left":"top",i.options,i.viewportSize,this.slide.data,this.slide.index),e=this.slide.panAreaSize[t];this.center[t]=Math.round((e-s)/2)+h,this.max[t]=s>e?Math.round(e-s)+h:this.center[t],this.min[t]=s>e?h:this.center[t]}reset(){this.center.x=0,this.center.y=0,this.max.x=0,this.max.y=0,this.min.x=0,this.min.y=0}correctPan(t,i){return n(i,this.max[t],this.min[t])}}class x{constructor(t,i,s,h){this.pswp=h,this.options=t,this.itemData=i,this.index=s,this.panAreaSize=null,this.elementSize=null,this.fit=1,this.fill=1,this.vFill=1,this.initial=1,this.secondary=1,this.max=1,this.min=1}update(t,i,s){const h={x:t,y:i};this.elementSize=h,this.panAreaSize=s;const e=s.x/h.x,n=s.y/h.y;this.fit=Math.min(1,e<n?e:n),this.fill=Math.min(1,e>n?e:n),this.vFill=Math.min(1,n),this.initial=this.l(),this.secondary=this.u(),this.max=Math.max(this.initial,this.secondary,this.p()),this.min=Math.min(this.fit,this.initial,this.secondary),this.pswp&&this.pswp.dispatch("zoomLevelsUpdate",{zoomLevels:this,slideData:this.itemData})}m(t){const i=t+"ZoomLevel",s=this.options[i];if(s)return"function"==typeof s?s(this):"fill"===s?this.fill:"fit"===s?this.fit:Number(s)}u(){let t=this.m("secondary");return t||(t=Math.min(1,3*this.fit),this.elementSize&&t*this.elementSize.x>4e3&&(t=4e3/this.elementSize.x),t)}l(){return this.m("initial")||this.fit}p(){return this.m("max")||Math.max(1,4*this.fit)}}class b{constructor(i,s,h){this.data=i,this.index=s,this.pswp=h,this.isActive=s===h.currIndex,this.currentResolution=0,this.panAreaSize={x:0,y:0},this.pan={x:0,y:0},this.isFirstSlide=this.isActive&&!h.opener.isOpen,this.zoomLevels=new x(h.options,i,s,h),this.pswp.dispatch("gettingData",{slide:this,data:this.data,index:s}),this.content=this.pswp.contentLoader.getContentBySlide(this),this.container=t("pswp__zoom-wrap","div"),this.holderElement=null,this.currZoomLevel=1,this.width=this.content.width,this.height=this.content.height,this.heavyAppended=!1,this.bounds=new _(this),this.prevDisplayedWidth=-1,this.prevDisplayedHeight=-1,this.pswp.dispatch("slideInit",{slide:this})}setIsActive(t){t&&!this.isActive?this.activate():!t&&this.isActive&&this.deactivate()}append(t){this.holderElement=t,this.container.style.transformOrigin="0 0",this.data&&(this.calculateSize(),this.load(),this.updateContentSize(),this.appendHeavy(),this.holderElement.appendChild(this.container),this.zoomAndPanToInitial(),this.pswp.dispatch("firstZoomPan",{slide:this}),this.applyCurrentZoomPan(),this.pswp.dispatch("afterSetContent",{slide:this}),this.isActive&&this.activate())}load(){this.content.load(!1),this.pswp.dispatch("slideLoad",{slide:this})}appendHeavy(){const{pswp:t}=this;!this.heavyAppended&&t.opener.isOpen&&!t.mainScroll.isShifted()&&(this.isActive,1)&&(this.pswp.dispatch("appendHeavy",{slide:this}).defaultPrevented||(this.heavyAppended=!0,this.content.append(),this.pswp.dispatch("appendHeavyContent",{slide:this})))}activate(){this.isActive=!0,this.appendHeavy(),this.content.activate(),this.pswp.dispatch("slideActivate",{slide:this})}deactivate(){this.isActive=!1,this.content.deactivate(),this.currZoomLevel!==this.zoomLevels.initial&&this.calculateSize(),this.currentResolution=0,this.zoomAndPanToInitial(),this.applyCurrentZoomPan(),this.updateContentSize(),this.pswp.dispatch("slideDeactivate",{slide:this})}destroy(){this.content.hasSlide=!1,this.content.remove(),this.container.remove(),this.pswp.dispatch("slideDestroy",{slide:this})}resize(){this.currZoomLevel!==this.zoomLevels.initial&&this.isActive?(this.calculateSize(),this.bounds.update(this.currZoomLevel),this.panTo(this.pan.x,this.pan.y)):(this.calculateSize(),this.currentResolution=0,this.zoomAndPanToInitial(),this.applyCurrentZoomPan(),this.updateContentSize())}updateContentSize(t){const i=this.currentResolution||this.zoomLevels.initial;if(!i)return;const s=Math.round(this.width*i)||this.pswp.viewportSize.x,h=Math.round(this.height*i)||this.pswp.viewportSize.y;(this.sizeChanged(s,h)||t)&&this.content.setDisplayedSize(s,h)}sizeChanged(t,i){return(t!==this.prevDisplayedWidth||i!==this.prevDisplayedHeight)&&(this.prevDisplayedWidth=t,this.prevDisplayedHeight=i,!0)}getPlaceholderElement(){var t;return null===(t=this.content.placeholder)||void 0===t?void 0:t.element}zoomTo(t,i,h,e){const{pswp:o}=this;if(!this.isZoomable()||o.mainScroll.isShifted())return;o.dispatch("beforeZoomTo",{destZoomLevel:t,centerPoint:i,transitionDuration:h}),o.animations.stopAllPan();const r=this.currZoomLevel;e||(t=n(t,this.zoomLevels.min,this.zoomLevels.max)),this.setZoomLevel(t),this.pan.x=this.calculateZoomToPanOffset("x",i,r),this.pan.y=this.calculateZoomToPanOffset("y",i,r),s(this.pan);const a=()=>{this.v(t),this.applyCurrentZoomPan()};h?o.animations.startTransition({isPan:!0,name:"zoomTo",target:this.container,transform:this.getCurrentTransform(),onComplete:a,duration:h,easing:o.options.easing}):a()}toggleZoom(t){this.zoomTo(this.currZoomLevel===this.zoomLevels.initial?this.zoomLevels.secondary:this.zoomLevels.initial,t,this.pswp.options.zoomAnimationDuration)}setZoomLevel(t){this.currZoomLevel=t,this.bounds.update(this.currZoomLevel)}calculateZoomToPanOffset(t,i,s){if(0===this.bounds.max[t]-this.bounds.min[t])return this.bounds.center[t];i||(i=this.pswp.getViewportCenterPoint()),s||(s=this.zoomLevels.initial);const h=this.currZoomLevel/s;return this.bounds.correctPan(t,(this.pan[t]-i[t])*h+i[t])}panTo(t,i){this.pan.x=this.bounds.correctPan("x",t),this.pan.y=this.bounds.correctPan("y",i),this.applyCurrentZoomPan()}isPannable(){return Boolean(this.width)&&this.currZoomLevel>this.zoomLevels.fit}isZoomable(){return Boolean(this.width)&&this.content.isZoomable()}applyCurrentZoomPan(){this.g(this.pan.x,this.pan.y,this.currZoomLevel),this===this.pswp.currSlide&&this.pswp.dispatch("zoomPanUpdate",{slide:this})}zoomAndPanToInitial(){this.currZoomLevel=this.zoomLevels.initial,this.bounds.update(this.currZoomLevel),i(this.pan,this.bounds.center),this.pswp.dispatch("initialZoomPan",{slide:this})}g(t,i,s){s/=this.currentResolution||this.zoomLevels.initial,r(this.container,t,i,s)}calculateSize(){const{pswp:t}=this;i(this.panAreaSize,y(t.options,t.viewportSize,this.data,this.index)),this.zoomLevels.update(this.width,this.height,this.panAreaSize),t.dispatch("calcSlideSize",{slide:this})}getCurrentTransform(){const t=this.currZoomLevel/(this.currentResolution||this.zoomLevels.initial);return o(this.pan.x,this.pan.y,t)}v(t){t!==this.currentResolution&&(this.currentResolution=t,this.updateContentSize(),this.pswp.dispatch("resolutionChanged"))}}class S{constructor(t){this.gestures=t,this.pswp=t.pswp,this.startPan={x:0,y:0}}start(){this.pswp.currSlide&&i(this.startPan,this.pswp.currSlide.pan),this.pswp.animations.stopAll()}change(){const{p1:t,prevP1:i,dragAxis:h}=this.gestures,{currSlide:e}=this.pswp;if("y"===h&&this.pswp.options.closeOnVerticalDrag&&e&&e.currZoomLevel<=e.zoomLevels.fit&&!this.gestures.isMultitouch){const s=e.pan.y+(t.y-i.y);if(!this.pswp.dispatch("verticalDrag",{panY:s}).defaultPrevented){this._("y",s,.6);const t=1-Math.abs(this.S(e.pan.y));this.pswp.applyBgOpacity(t),e.applyCurrentZoomPan()}}else{this.M("x")||(this.M("y"),e&&(s(e.pan),e.applyCurrentZoomPan()))}}end(){const{velocity:t}=this.gestures,{mainScroll:i,currSlide:s}=this.pswp;let h=0;if(this.pswp.animations.stopAll(),i.isShifted()){const s=(i.x-i.getCurrSlideX())/this.pswp.viewportSize.x;t.x<-.5&&s<0||t.x<.1&&s<-.5?(h=1,t.x=Math.min(t.x,0)):(t.x>.5&&s>0||t.x>-.1&&s>.5)&&(h=-1,t.x=Math.max(t.x,0)),i.moveIndexBy(h,!0,t.x)}s&&s.currZoomLevel>s.zoomLevels.max||this.gestures.isMultitouch?this.gestures.zoomLevels.correctZoomPan(!0):(this.P("x"),this.P("y"))}P(t){const{velocity:i}=this.gestures,{currSlide:s}=this.pswp;if(!s)return;const{pan:h,bounds:e}=s,o=h[t],r=this.pswp.bgOpacity<1&&"y"===t,a=o+function(t,i){return t*i/(1-i)}(i[t],.995);if(r){const t=this.S(o),i=this.S(a);if(t<0&&i<-.4||t>0&&i>.4)return void this.pswp.close()}const l=e.correctPan(t,a);if(o===l)return;const c=l===a?1:.82,d=this.pswp.bgOpacity,u=l-o;this.pswp.animations.startSpring({name:"panGesture"+t,isPan:!0,start:o,end:l,velocity:i[t],dampingRatio:c,onUpdate:i=>{if(r&&this.pswp.bgOpacity<1){const t=1-(l-i)/u;this.pswp.applyBgOpacity(n(d+(1-d)*t,0,1))}h[t]=Math.floor(i),s.applyCurrentZoomPan()}})}M(t){const{p1:i,dragAxis:s,prevP1:h,isMultitouch:e}=this.gestures,{currSlide:n,mainScroll:o}=this.pswp,r=i[t]-h[t],a=o.x+r;if(!r||!n)return!1;if("x"===t&&!n.isPannable()&&!e)return o.moveTo(a,!0),!0;const{bounds:l}=n,c=n.pan[t]+r;if(this.pswp.options.allowPanToNext&&"x"===s&&"x"===t&&!e){const i=o.getCurrSlideX(),s=o.x-i,h=r>0,e=!h;if(c>l.min[t]&&h){if(l.min[t]<=this.startPan[t])return o.moveTo(a,!0),!0;this._(t,c)}else if(c<l.max[t]&&e){if(this.startPan[t]<=l.max[t])return o.moveTo(a,!0),!0;this._(t,c)}else if(0!==s){if(s>0)return o.moveTo(Math.max(a,i),!0),!0;if(s<0)return o.moveTo(Math.min(a,i),!0),!0}else this._(t,c)}else"y"===t&&(o.isShifted()||l.min.y===l.max.y)||this._(t,c);return!1}S(t){var i,s;return(t-(null!==(i=null===(s=this.pswp.currSlide)||void 0===s?void 0:s.bounds.center.y)&&void 0!==i?i:0))/(this.pswp.viewportSize.y/3)}_(t,i,s){const{currSlide:h}=this.pswp;if(!h)return;const{pan:e,bounds:n}=h;if(n.correctPan(t,i)!==i||s){const h=Math.round(i-e[t]);e[t]+=h*(s||.35)}else e[t]=i}}function z(t,i,s){return t.x=(i.x+s.x)/2,t.y=(i.y+s.y)/2,t}class M{constructor(t){this.gestures=t,this.C={x:0,y:0},this.T={x:0,y:0},this.A={x:0,y:0},this.D=!1,this.I=1}start(){const{currSlide:t}=this.gestures.pswp;t&&(this.I=t.currZoomLevel,i(this.C,t.pan)),this.gestures.pswp.animations.stopAllPan(),this.D=!1}change(){const{p1:t,startP1:i,p2:s,startP2:e,pswp:n}=this.gestures,{currSlide:o}=n;if(!o)return;const r=o.zoomLevels.min,a=o.zoomLevels.max;if(!o.isZoomable()||n.mainScroll.isShifted())return;z(this.T,i,e),z(this.A,t,s);let l=1/h(i,e)*h(t,s)*this.I;if(l>o.zoomLevels.initial+o.zoomLevels.initial/15&&(this.D=!0),l<r)if(n.options.pinchToClose&&!this.D&&this.I<=o.zoomLevels.initial){const t=1-(r-l)/(r/1.2);n.dispatch("pinchClose",{bgOpacity:t}).defaultPrevented||n.applyBgOpacity(t)}else l=r-.15*(r-l);else l>a&&(l=a+.05*(l-a));o.pan.x=this.L("x",l),o.pan.y=this.L("y",l),o.setZoomLevel(l),o.applyCurrentZoomPan()}end(){const{pswp:t}=this.gestures,{currSlide:i}=t;(!i||i.currZoomLevel<i.zoomLevels.initial)&&!this.D&&t.options.pinchToClose?t.close():this.correctZoomPan()}L(t,i){const s=i/this.I;return this.A[t]-(this.T[t]-this.C[t])*s}correctZoomPan(t){const{pswp:s}=this.gestures,{currSlide:h}=s;if(null==h||!h.isZoomable())return;0===this.A.x&&(t=!0);const o=h.currZoomLevel;let r,a=!0;o<h.zoomLevels.initial?r=h.zoomLevels.initial:o>h.zoomLevels.max?r=h.zoomLevels.max:(a=!1,r=o);const l=s.bgOpacity,c=s.bgOpacity<1,d=i({x:0,y:0},h.pan);let u=i({x:0,y:0},d);t&&(this.A.x=0,this.A.y=0,this.T.x=0,this.T.y=0,this.I=o,i(this.C,d)),a&&(u={x:this.L("x",r),y:this.L("y",r)}),h.setZoomLevel(r),u={x:h.bounds.correctPan("x",u.x),y:h.bounds.correctPan("y",u.y)},h.setZoomLevel(o);const p=!e(u,d);if(!p&&!a&&!c)return h.v(r),void h.applyCurrentZoomPan();s.animations.stopAllPan(),s.animations.startSpring({isPan:!0,start:0,end:1e3,velocity:0,dampingRatio:1,naturalFrequency:40,onUpdate:t=>{if(t/=1e3,p||a){if(p&&(h.pan.x=d.x+(u.x-d.x)*t,h.pan.y=d.y+(u.y-d.y)*t),a){const i=o+(r-o)*t;h.setZoomLevel(i)}h.applyCurrentZoomPan()}c&&s.bgOpacity<1&&s.applyBgOpacity(n(l+(1-l)*t,0,1))},onComplete:()=>{h.v(r),h.applyCurrentZoomPan()}})}}function P(t){return!!t.target.closest(".pswp__container")}class C{constructor(t){this.gestures=t}click(t,i){const s=i.target.classList,h=s.contains("pswp__img"),e=s.contains("pswp__item")||s.contains("pswp__zoom-wrap");h?this.k("imageClick",t,i):e&&this.k("bgClick",t,i)}tap(t,i){P(i)&&this.k("tap",t,i)}doubleTap(t,i){P(i)&&this.k("doubleTap",t,i)}k(t,i,s){var h;const{pswp:e}=this.gestures,{currSlide:n}=e,o=t+"Action",r=e.options[o];if(!e.dispatch(o,{point:i,originalEvent:s}).defaultPrevented)if("function"!=typeof r)switch(r){case"close":case"next":e[r]();break;case"zoom":null==n||n.toggleZoom(i);break;case"zoom-or-close":null!=n&&n.isZoomable()&&n.zoomLevels.secondary!==n.zoomLevels.initial?n.toggleZoom(i):e.options.clickToCloseNonZoomable&&e.close();break;case"toggle-controls":null===(h=this.gestures.pswp.element)||void 0===h||h.classList.toggle("pswp--ui-visible")}else r.call(e,i,s)}}class T{constructor(t){this.pswp=t,this.dragAxis=null,this.p1={x:0,y:0},this.p2={x:0,y:0},this.prevP1={x:0,y:0},this.prevP2={x:0,y:0},this.startP1={x:0,y:0},this.startP2={x:0,y:0},this.velocity={x:0,y:0},this.Z={x:0,y:0},this.B={x:0,y:0},this.F=0,this.O=[],this.R="ontouchstart"in window,this.N=!!window.PointerEvent,this.supportsTouch=this.R||this.N&&navigator.maxTouchPoints>1,this.F=0,this.U=0,this.V=!1,this.isMultitouch=!1,this.isDragging=!1,this.isZooming=!1,this.raf=null,this.G=null,this.supportsTouch||(t.options.allowPanToNext=!1),this.drag=new S(this),this.zoomLevels=new M(this),this.tapHandler=new C(this),t.on("bindEvents",(()=>{t.events.add(t.scrollWrap,"click",this.$.bind(this)),this.N?this.q("pointer","down","up","cancel"):this.R?(this.q("touch","start","end","cancel"),t.scrollWrap&&(t.scrollWrap.ontouchmove=()=>{},t.scrollWrap.ontouchend=()=>{})):this.q("mouse","down","up")}))}q(t,i,s,h){const{pswp:e}=this,{events:n}=e,o=h?t+h:"";n.add(e.scrollWrap,t+i,this.onPointerDown.bind(this)),n.add(window,t+"move",this.onPointerMove.bind(this)),n.add(window,t+s,this.onPointerUp.bind(this)),o&&n.add(e.scrollWrap,o,this.onPointerUp.bind(this))}onPointerDown(t){const s="mousedown"===t.type||"mouse"===t.pointerType;if(s&&t.button>0)return;const{pswp:h}=this;h.opener.isOpen?h.dispatch("pointerDown",{originalEvent:t}).defaultPrevented||(s&&(h.mouseDetected(),this.H(t,"down")),h.animations.stopAll(),this.K(t,"down"),1===this.F&&(this.dragAxis=null,i(this.startP1,this.p1)),this.F>1?(this.W(),this.isMultitouch=!0):this.isMultitouch=!1):t.preventDefault()}onPointerMove(t){this.H(t,"move"),this.F&&(this.K(t,"move"),this.pswp.dispatch("pointerMove",{originalEvent:t}).defaultPrevented||(1!==this.F||this.isDragging?this.F>1&&!this.isZooming&&(this.j(),this.isZooming=!0,this.X(),this.zoomLevels.start(),this.Y(),this.J()):(this.dragAxis||this.tt(),this.dragAxis&&!this.isDragging&&(this.isZooming&&(this.isZooming=!1,this.zoomLevels.end()),this.isDragging=!0,this.W(),this.X(),this.U=Date.now(),this.V=!1,i(this.B,this.p1),this.velocity.x=0,this.velocity.y=0,this.drag.start(),this.Y(),this.J()))))}j(){this.isDragging&&(this.isDragging=!1,this.V||this.it(!0),this.drag.end(),this.dragAxis=null)}onPointerUp(t){this.F&&(this.K(t,"up"),this.pswp.dispatch("pointerUp",{originalEvent:t}).defaultPrevented||(0===this.F&&(this.Y(),this.isDragging?this.j():this.isZooming||this.isMultitouch||this.st(t)),this.F<2&&this.isZooming&&(this.isZooming=!1,this.zoomLevels.end(),1===this.F&&(this.dragAxis=null,this.X()))))}J(){(this.isDragging||this.isZooming)&&(this.it(),this.isDragging?e(this.p1,this.prevP1)||this.drag.change():e(this.p1,this.prevP1)&&e(this.p2,this.prevP2)||this.zoomLevels.change(),this.ht(),this.raf=requestAnimationFrame(this.J.bind(this)))}it(t){const s=Date.now(),h=s-this.U;h<50&&!t||(this.velocity.x=this.et("x",h),this.velocity.y=this.et("y",h),this.U=s,i(this.B,this.p1),this.V=!0)}st(t){const{mainScroll:s}=this.pswp;if(s.isShifted())return void s.moveIndexBy(0,!0);if(t.type.indexOf("cancel")>0)return;if("mouseup"===t.type||"mouse"===t.pointerType)return void this.tapHandler.click(this.startP1,t);const e=this.pswp.options.doubleTapAction?300:0;this.G?(this.W(),h(this.Z,this.startP1)<25&&this.tapHandler.doubleTap(this.startP1,t)):(i(this.Z,this.startP1),this.G=setTimeout((()=>{this.tapHandler.tap(this.startP1,t),this.W()}),e))}W(){this.G&&(clearTimeout(this.G),this.G=null)}et(t,i){const s=this.p1[t]-this.B[t];return Math.abs(s)>1&&i>5?s/i:0}Y(){this.raf&&(cancelAnimationFrame(this.raf),this.raf=null)}H(t,i){this.pswp.applyFilters("preventPointerEvent",!0,t,i)&&t.preventDefault()}K(t,s){if(this.N){const h=t,e=this.O.findIndex((t=>t.id===h.pointerId));"up"===s&&e>-1?this.O.splice(e,1):"down"===s&&-1===e?this.O.push(this.nt(h,{x:0,y:0})):e>-1&&this.nt(h,this.O[e]),this.F=this.O.length,this.F>0&&i(this.p1,this.O[0]),this.F>1&&i(this.p2,this.O[1])}else{const i=t;this.F=0,i.type.indexOf("touch")>-1?i.touches&&i.touches.length>0&&(this.nt(i.touches[0],this.p1),this.F++,i.touches.length>1&&(this.nt(i.touches[1],this.p2),this.F++)):(this.nt(t,this.p1),"up"===s?this.F=0:this.F++)}}ht(){i(this.prevP1,this.p1),i(this.prevP2,this.p2)}X(){i(this.startP1,this.p1),i(this.startP2,this.p2),this.ht()}tt(){if(this.pswp.mainScroll.isShifted())this.dragAxis="x";else{const t=Math.abs(this.p1.x-this.startP1.x)-Math.abs(this.p1.y-this.startP1.y);if(0!==t){const i=t>0?"x":"y";Math.abs(this.p1[i]-this.startP1[i])>=10&&(this.dragAxis=i)}}}nt(t,i){return i.x=t.pageX-this.pswp.offset.x,i.y=t.pageY-this.pswp.offset.y,"pointerId"in t?i.id=t.pointerId:void 0!==t.identifier&&(i.id=t.identifier),i}$(t){this.pswp.mainScroll.isShifted()&&(t.preventDefault(),t.stopPropagation())}}class A{constructor(t){this.pswp=t,this.x=0,this.slideWidth=0,this.ot=0,this.rt=0,this.lt=-1,this.itemHolders=[]}resize(t){const{pswp:i}=this,s=Math.round(i.viewportSize.x+i.viewportSize.x*i.options.spacing),h=s!==this.slideWidth;h&&(this.slideWidth=s,this.moveTo(this.getCurrSlideX())),this.itemHolders.forEach(((i,s)=>{h&&r(i.el,(s+this.lt)*this.slideWidth),t&&i.slide&&i.slide.resize()}))}resetPosition(){this.ot=0,this.rt=0,this.slideWidth=0,this.lt=-1}appendHolders(){this.itemHolders=[];for(let i=0;i<3;i++){const s=t("pswp__item","div",this.pswp.container);s.setAttribute("role","group"),s.setAttribute("aria-roledescription","slide"),s.setAttribute("aria-hidden","true"),s.style.display=1===i?"block":"none",this.itemHolders.push({el:s})}}canBeSwiped(){return this.pswp.getNumItems()>1}moveIndexBy(t,i,s){const{pswp:h}=this;let e=h.potentialIndex+t;const n=h.getNumItems();if(h.canLoop()){e=h.getLoopedIndex(e);const i=(t+n)%n;t=i<=n/2?i:i-n}else e<0?e=0:e>=n&&(e=n-1),t=e-h.potentialIndex;h.potentialIndex=e,this.ot-=t,h.animations.stopMainScroll();const o=this.getCurrSlideX();if(i){h.animations.startSpring({isMainScroll:!0,start:this.x,end:o,velocity:s||0,naturalFrequency:30,dampingRatio:1,onUpdate:t=>{this.moveTo(t)},onComplete:()=>{this.updateCurrItem(),h.appendHeavy()}});let t=h.potentialIndex-h.currIndex;if(h.canLoop()){const i=(t+n)%n;t=i<=n/2?i:i-n}Math.abs(t)>1&&this.updateCurrItem()}else this.moveTo(o),this.updateCurrItem();return Boolean(t)}getCurrSlideX(){return this.slideWidth*this.ot}isShifted(){return this.x!==this.getCurrSlideX()}updateCurrItem(){var t;const{pswp:i}=this,s=this.rt-this.ot;if(!s)return;this.rt=this.ot,i.currIndex=i.potentialIndex;let h,e=Math.abs(s);e>=3&&(this.lt+=s+(s>0?-3:3),e=3,this.itemHolders.forEach((t=>{var i;null===(i=t.slide)||void 0===i||i.destroy(),t.slide=void 0})));for(let t=0;t<e;t++)s>0?(h=this.itemHolders.shift(),h&&(this.itemHolders[2]=h,this.lt++,r(h.el,(this.lt+2)*this.slideWidth),i.setContent(h,i.currIndex-e+t+2))):(h=this.itemHolders.pop(),h&&(this.itemHolders.unshift(h),this.lt--,r(h.el,this.lt*this.slideWidth),i.setContent(h,i.currIndex+e-t-2)));Math.abs(this.lt)>50&&!this.isShifted()&&(this.resetPosition(),this.resize()),i.animations.stopAllPan(),this.itemHolders.forEach(((t,i)=>{t.slide&&t.slide.setIsActive(1===i)})),i.currSlide=null===(t=this.itemHolders[1])||void 0===t?void 0:t.slide,i.contentLoader.updateLazy(s),i.currSlide&&i.currSlide.applyCurrentZoomPan(),i.dispatch("change")}moveTo(t,i){if(!this.pswp.canLoop()&&i){let i=(this.slideWidth*this.ot-t)/this.slideWidth;i+=this.pswp.currIndex;const s=Math.round(t-this.x);(i<0&&s>0||i>=this.pswp.getNumItems()-1&&s<0)&&(t=this.x+.35*s)}this.x=t,this.pswp.container&&r(this.pswp.container,t),this.pswp.dispatch("moveMainScroll",{x:t,dragging:null!=i&&i})}}const D={Escape:27,z:90,ArrowLeft:37,ArrowUp:38,ArrowRight:39,ArrowDown:40,Tab:9},I=(t,i)=>i?t:D[t];class E{constructor(t){this.pswp=t,this.ct=!1,t.on("bindEvents",(()=>{t.options.trapFocus&&(t.options.initialPointerPos||this.dt(),t.events.add(document,"focusin",this.ut.bind(this))),t.events.add(document,"keydown",this.vt.bind(this))}));const i=document.activeElement;t.on("destroy",(()=>{t.options.returnFocus&&i&&this.ct&&i.focus()}))}dt(){!this.ct&&this.pswp.element&&(this.pswp.element.focus(),this.ct=!0)}vt(t){const{pswp:i}=this;if(i.dispatch("keydown",{originalEvent:t}).defaultPrevented)return;if(function(t){return"button"in t&&1===t.button||t.ctrlKey||t.metaKey||t.altKey||t.shiftKey}(t))return;let s,h,e=!1;const n="key"in t;switch(n?t.key:t.keyCode){case I("Escape",n):i.options.escKey&&(s="close");break;case I("z",n):s="toggleZoom";break;case I("ArrowLeft",n):h="x";break;case I("ArrowUp",n):h="y";break;case I("ArrowRight",n):h="x",e=!0;break;case I("ArrowDown",n):e=!0,h="y";break;case I("Tab",n):this.dt()}if(h){t.preventDefault();const{currSlide:n}=i;i.options.arrowKeys&&"x"===h&&i.getNumItems()>1?s=e?"next":"prev":n&&n.currZoomLevel>n.zoomLevels.fit&&(n.pan[h]+=e?-80:80,n.panTo(n.pan.x,n.pan.y))}s&&(t.preventDefault(),i[s]())}ut(t){const{template:i}=this.pswp;i&&document!==t.target&&i!==t.target&&!i.contains(t.target)&&i.focus()}}const L="cubic-bezier(.4,0,.22,1)";class k{constructor(t){var i;this.props=t;const{target:s,onComplete:h,transform:e,onFinish:n=(()=>{}),duration:o=333,easing:r=L}=t;this.onFinish=n;const l=e?"transform":"opacity",c=null!==(i=t[l])&&void 0!==i?i:"";this.ft=s,this.wt=h,this.gt=!1,this.yt=this.yt.bind(this),this._t=setTimeout((()=>{a(s,l,o,r),this._t=setTimeout((()=>{s.addEventListener("transitionend",this.yt,!1),s.addEventListener("transitioncancel",this.yt,!1),this._t=setTimeout((()=>{this.xt()}),o+500),s.style[l]=c}),30)}),0)}yt(t){t.target===this.ft&&this.xt()}xt(){this.gt||(this.gt=!0,this.onFinish(),this.wt&&this.wt())}destroy(){this._t&&clearTimeout(this._t),a(this.ft),this.ft.removeEventListener("transitionend",this.yt,!1),this.ft.removeEventListener("transitioncancel",this.yt,!1),this.gt||this.xt()}}class Z{constructor(t,i,s){this.velocity=1e3*t,this.bt=i||.75,this.St=s||12,this.zt=this.St,this.bt<1&&(this.zt*=Math.sqrt(1-this.bt*this.bt))}easeFrame(t,i){let s,h=0;i/=1e3;const e=Math.E**(-this.bt*this.St*i);if(1===this.bt)s=this.velocity+this.St*t,h=(t+s*i)*e,this.velocity=h*-this.St+s*e;else if(this.bt<1){s=1/this.zt*(this.bt*this.St*t+this.velocity);const n=Math.cos(this.zt*i),o=Math.sin(this.zt*i);h=e*(t*n+s*o),this.velocity=h*-this.St*this.bt+e*(-this.zt*t*o+this.zt*s*n)}return h}}class B{constructor(t){this.props=t,this.Mt=0;const{start:i,end:s,velocity:h,onUpdate:e,onComplete:n,onFinish:o=(()=>{}),dampingRatio:r,naturalFrequency:a}=t;this.onFinish=o;const l=new Z(h,r,a);let c=Date.now(),d=i-s;const u=()=>{this.Mt&&(d=l.easeFrame(d,Date.now()-c),Math.abs(d)<1&&Math.abs(l.velocity)<50?(e(s),n&&n(),this.onFinish()):(c=Date.now(),e(d+s),this.Mt=requestAnimationFrame(u)))};this.Mt=requestAnimationFrame(u)}destroy(){this.Mt>=0&&cancelAnimationFrame(this.Mt),this.Mt=0}}class F{constructor(){this.activeAnimations=[]}startSpring(t){this.Pt(t,!0)}startTransition(t){this.Pt(t)}Pt(t,i){const s=i?new B(t):new k(t);return this.activeAnimations.push(s),s.onFinish=()=>this.stop(s),s}stop(t){t.destroy();const i=this.activeAnimations.indexOf(t);i>-1&&this.activeAnimations.splice(i,1)}stopAll(){this.activeAnimations.forEach((t=>{t.destroy()})),this.activeAnimations=[]}stopAllPan(){this.activeAnimations=this.activeAnimations.filter((t=>!t.props.isPan||(t.destroy(),!1)))}stopMainScroll(){this.activeAnimations=this.activeAnimations.filter((t=>!t.props.isMainScroll||(t.destroy(),!1)))}isPanRunning(){return this.activeAnimations.some((t=>t.props.isPan))}}class O{constructor(t){this.pswp=t,t.events.add(t.element,"wheel",this.Ct.bind(this))}Ct(t){t.preventDefault();const{currSlide:i}=this.pswp;let{deltaX:s,deltaY:h}=t;if(i&&!this.pswp.dispatch("wheel",{originalEvent:t}).defaultPrevented)if(t.ctrlKey||this.pswp.options.wheelToZoom){if(i.isZoomable()){let s=-h;1===t.deltaMode?s*=.05:s*=t.deltaMode?1:.002,s=2**s;const e=i.currZoomLevel*s;i.zoomTo(e,{x:t.clientX,y:t.clientY})}}else i.isPannable()&&(1===t.deltaMode&&(s*=18,h*=18),i.panTo(i.pan.x-s,i.pan.y-h))}}class R{constructor(i,s){var h;const e=s.name||s.className;let n=s.html;if(!1===i.options[e])return;"string"==typeof i.options[e+"SVG"]&&(n=i.options[e+"SVG"]),i.dispatch("uiElementCreate",{data:s});let o="";s.isButton?(o+="pswp__button ",o+=s.className||`pswp__button--${s.name}`):o+=s.className||`pswp__${s.name}`;let r=s.isButton?s.tagName||"button":s.tagName||"div";r=r.toLowerCase();const a=t(o,r);if(s.isButton){"button"===r&&(a.type="button");let{title:t}=s;const{ariaLabel:h}=s;"string"==typeof i.options[e+"Title"]&&(t=i.options[e+"Title"]),t&&(a.title=t);const n=h||t;n&&a.setAttribute("aria-label",n)}a.innerHTML=function(t){if("string"==typeof t)return t;if(!t||!t.isCustomSVG)return"";const i=t;let s='<svg aria-hidden="true" class="pswp__icn" viewBox="0 0 %d %d" width="%d" height="%d">';return s=s.split("%d").join(i.size||32),i.outlineID&&(s+='<use class="pswp__icn-shadow" xlink:href="#'+i.outlineID+'"/>'),s+=i.inner,s+="</svg>",s}(n),s.onInit&&s.onInit(a,i),s.onClick&&(a.onclick=t=>{"string"==typeof s.onClick?i[s.onClick]():"function"==typeof s.onClick&&s.onClick(t,a,i)});const l=s.appendTo||"bar";let c=i.element;"bar"===l?(i.topBar||(i.topBar=t("pswp__top-bar pswp__hide-on-close","div",i.scrollWrap)),c=i.topBar):(a.classList.add("pswp__hide-on-close"),"wrapper"===l&&(c=i.scrollWrap)),null===(h=c)||void 0===h||h.appendChild(i.applyFilters("uiElement",a,s))}}function N(t,i,s){t.classList.add("pswp__button--arrow"),t.setAttribute("aria-controls","pswp__items"),i.on("change",(()=>{i.options.loop||(t.disabled=s?!(i.currIndex<i.getNumItems()-1):!(i.currIndex>0))}))}const U={name:"arrowPrev",className:"pswp__button--arrow--prev",title:"Previous",order:10,isButton:!0,appendTo:"wrapper",html:{isCustomSVG:!0,size:60,inner:'<path d="M29 43l-3 3-16-16 16-16 3 3-13 13 13 13z" id="pswp__icn-arrow"/>',outlineID:"pswp__icn-arrow"},onClick:"prev",onInit:N},V={name:"arrowNext",className:"pswp__button--arrow--next",title:"Next",order:11,isButton:!0,appendTo:"wrapper",html:{isCustomSVG:!0,size:60,inner:'<use xlink:href="#pswp__icn-arrow"/>',outlineID:"pswp__icn-arrow"},onClick:"next",onInit:(t,i)=>{N(t,i,!0)}},G={name:"close",title:"Close",order:20,isButton:!0,html:{isCustomSVG:!0,inner:'<path d="M24 10l-2-2-6 6-6-6-2 2 6 6-6 6 2 2 6-6 6 6 2-2-6-6z" id="pswp__icn-close"/>',outlineID:"pswp__icn-close"},onClick:"close"},$={name:"zoom",title:"Zoom",order:10,isButton:!0,html:{isCustomSVG:!0,inner:'<path d="M17.426 19.926a6 6 0 1 1 1.5-1.5L23 22.5 21.5 24l-4.074-4.074z" id="pswp__icn-zoom"/><path fill="currentColor" class="pswp__zoom-icn-bar-h" d="M11 16v-2h6v2z"/><path fill="currentColor" class="pswp__zoom-icn-bar-v" d="M13 12h2v6h-2z"/>',outlineID:"pswp__icn-zoom"},onClick:"toggleZoom"},q={name:"preloader",appendTo:"bar",order:7,html:{isCustomSVG:!0,inner:'<path fill-rule="evenodd" clip-rule="evenodd" d="M21.2 16a5.2 5.2 0 1 1-5.2-5.2V8a8 8 0 1 0 8 8h-2.8Z" id="pswp__icn-loading"/>',outlineID:"pswp__icn-loading"},onInit:(t,i)=>{let s,h=null;const e=i=>{var h,e;s!==i&&(s=i,h="active",e=i,t.classList.toggle("pswp__preloader--"+h,e))},n=()=>{var t;if(null===(t=i.currSlide)||void 0===t||!t.content.isLoading())return e(!1),void(h&&(clearTimeout(h),h=null));h||(h=setTimeout((()=>{var t;e(Boolean(null===(t=i.currSlide)||void 0===t?void 0:t.content.isLoading())),h=null}),i.options.preloaderDelay))};i.on("change",n),i.on("loadComplete",(t=>{i.currSlide===t.slide&&n()})),i.ui&&(i.ui.updatePreloaderVisibility=n)}},H={name:"counter",order:5,onInit:(t,i)=>{i.on("change",(()=>{t.innerText=i.currIndex+1+i.options.indexIndicatorSep+i.getNumItems()}))}};function K(t,i){t.classList.toggle("pswp--zoomed-in",i)}class W{constructor(t){this.pswp=t,this.isRegistered=!1,this.uiElementsData=[],this.items=[],this.updatePreloaderVisibility=()=>{},this.Tt=void 0}init(){const{pswp:t}=this;this.isRegistered=!1,this.uiElementsData=[G,U,V,$,q,H],t.dispatch("uiRegister"),this.uiElementsData.sort(((t,i)=>(t.order||0)-(i.order||0))),this.items=[],this.isRegistered=!0,this.uiElementsData.forEach((t=>{this.registerElement(t)})),t.on("change",(()=>{var i;null===(i=t.element)||void 0===i||i.classList.toggle("pswp--one-slide",1===t.getNumItems())})),t.on("zoomPanUpdate",(()=>this.At()))}registerElement(t){this.isRegistered?this.items.push(new R(this.pswp,t)):this.uiElementsData.push(t)}At(){const{template:t,currSlide:i,options:s}=this.pswp;if(this.pswp.opener.isClosing||!t||!i)return;let{currZoomLevel:h}=i;if(this.pswp.opener.isOpen||(h=i.zoomLevels.initial),h===this.Tt)return;this.Tt=h;const e=i.zoomLevels.initial-i.zoomLevels.secondary;if(Math.abs(e)<.01||!i.isZoomable())return K(t,!1),void t.classList.remove("pswp--zoom-allowed");t.classList.add("pswp--zoom-allowed");K(t,(h===i.zoomLevels.initial?i.zoomLevels.secondary:i.zoomLevels.initial)<=h),"zoom"!==s.imageClickAction&&"zoom-or-close"!==s.imageClickAction||t.classList.add("pswp--click-to-zoom")}}class j{constructor(t,i){this.type=t,this.defaultPrevented=!1,i&&Object.assign(this,i)}preventDefault(){this.defaultPrevented=!0}}class X{constructor(i,s){if(this.element=t("pswp__img pswp__img--placeholder",i?"img":"div",s),i){const t=this.element;t.decoding="async",t.alt="",t.src=i,t.setAttribute("role","presentation")}this.element.setAttribute("aria-hidden","true")}setDisplayedSize(t,i){this.element&&("IMG"===this.element.tagName?(l(this.element,250,"auto"),this.element.style.transformOrigin="0 0",this.element.style.transform=o(0,0,t/250)):l(this.element,t,i))}destroy(){var t;null!==(t=this.element)&&void 0!==t&&t.parentNode&&this.element.remove(),this.element=null}}class Y{constructor(t,i,s){this.instance=i,this.data=t,this.index=s,this.element=void 0,this.placeholder=void 0,this.slide=void 0,this.displayedImageWidth=0,this.displayedImageHeight=0,this.width=Number(this.data.w)||Number(this.data.width)||0,this.height=Number(this.data.h)||Number(this.data.height)||0,this.isAttached=!1,this.hasSlide=!1,this.isDecoding=!1,this.state=c,this.data.type?this.type=this.data.type:this.data.src?this.type="image":this.type="html",this.instance.dispatch("contentInit",{content:this})}removePlaceholder(){this.placeholder&&!this.keepPlaceholder()&&setTimeout((()=>{this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0)}),1e3)}load(i,s){if(this.slide&&this.usePlaceholder())if(this.placeholder){const t=this.placeholder.element;t&&!t.parentElement&&this.slide.container.prepend(t)}else{const t=this.instance.applyFilters("placeholderSrc",!(!this.data.msrc||!this.slide.isFirstSlide)&&this.data.msrc,this);this.placeholder=new X(t,this.slide.container)}this.element&&!s||this.instance.dispatch("contentLoad",{content:this,isLazy:i}).defaultPrevented||(this.isImageContent()?(this.element=t("pswp__img","img"),this.displayedImageWidth&&this.loadImage(i)):(this.element=t("pswp__content","div"),this.element.innerHTML=this.data.html||""),s&&this.slide&&this.slide.updateContentSize(!0))}loadImage(t){var i,s;if(!this.isImageContent()||!this.element||this.instance.dispatch("contentLoadImage",{content:this,isLazy:t}).defaultPrevented)return;const h=this.element;this.updateSrcsetSizes(),this.data.srcset&&(h.srcset=this.data.srcset),h.src=null!==(i=this.data.src)&&void 0!==i?i:"",h.alt=null!==(s=this.data.alt)&&void 0!==s?s:"",this.state=d,h.complete?this.onLoaded():(h.onload=()=>{this.onLoaded()},h.onerror=()=>{this.onError()})}setSlide(t){this.slide=t,this.hasSlide=!0,this.instance=t.pswp}onLoaded(){this.state=u,this.slide&&this.element&&(this.instance.dispatch("loadComplete",{slide:this.slide,content:this}),this.slide.isActive&&this.slide.heavyAppended&&!this.element.parentNode&&(this.append(),this.slide.updateContentSize(!0)),this.state!==u&&this.state!==p||this.removePlaceholder())}onError(){this.state=p,this.slide&&(this.displayError(),this.instance.dispatch("loadComplete",{slide:this.slide,isError:!0,content:this}),this.instance.dispatch("loadError",{slide:this.slide,content:this}))}isLoading(){return this.instance.applyFilters("isContentLoading",this.state===d,this)}isError(){return this.state===p}isImageContent(){return"image"===this.type}setDisplayedSize(t,i){if(this.element&&(this.placeholder&&this.placeholder.setDisplayedSize(t,i),!this.instance.dispatch("contentResize",{content:this,width:t,height:i}).defaultPrevented&&(l(this.element,t,i),this.isImageContent()&&!this.isError()))){const s=!this.displayedImageWidth&&t;this.displayedImageWidth=t,this.displayedImageHeight=i,s?this.loadImage(!1):this.updateSrcsetSizes(),this.slide&&this.instance.dispatch("imageSizeChange",{slide:this.slide,width:t,height:i,content:this})}}isZoomable(){return this.instance.applyFilters("isContentZoomable",this.isImageContent()&&this.state!==p,this)}updateSrcsetSizes(){if(!this.isImageContent()||!this.element||!this.data.srcset)return;const t=this.element,i=this.instance.applyFilters("srcsetSizesWidth",this.displayedImageWidth,this);(!t.dataset.largestUsedSize||i>parseInt(t.dataset.largestUsedSize,10))&&(t.sizes=i+"px",t.dataset.largestUsedSize=String(i))}usePlaceholder(){return this.instance.applyFilters("useContentPlaceholder",this.isImageContent(),this)}lazyLoad(){this.instance.dispatch("contentLazyLoad",{content:this}).defaultPrevented||this.load(!0)}keepPlaceholder(){return this.instance.applyFilters("isKeepingPlaceholder",this.isLoading(),this)}destroy(){this.hasSlide=!1,this.slide=void 0,this.instance.dispatch("contentDestroy",{content:this}).defaultPrevented||(this.remove(),this.placeholder&&(this.placeholder.destroy(),this.placeholder=void 0),this.isImageContent()&&this.element&&(this.element.onload=null,this.element.onerror=null,this.element=void 0))}displayError(){if(this.slide){var i,s;let h=t("pswp__error-msg","div");h.innerText=null!==(i=null===(s=this.instance.options)||void 0===s?void 0:s.errorMsg)&&void 0!==i?i:"",h=this.instance.applyFilters("contentErrorElement",h,this),this.element=t("pswp__content pswp__error-msg-container","div"),this.element.appendChild(h),this.slide.container.innerText="",this.slide.container.appendChild(this.element),this.slide.updateContentSize(!0),this.removePlaceholder()}}append(){if(this.isAttached||!this.element)return;if(this.isAttached=!0,this.state===p)return void this.displayError();if(this.instance.dispatch("contentAppend",{content:this}).defaultPrevented)return;const t="decode"in this.element;this.isImageContent()?t&&this.slide&&(!this.slide.isActive||m())?(this.isDecoding=!0,this.element.decode().catch((()=>{})).finally((()=>{this.isDecoding=!1,this.appendImage()}))):this.appendImage():this.slide&&!this.element.parentNode&&this.slide.container.appendChild(this.element)}activate(){!this.instance.dispatch("contentActivate",{content:this}).defaultPrevented&&this.slide&&(this.isImageContent()&&this.isDecoding&&!m()?this.appendImage():this.isError()&&this.load(!1,!0),this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","false"))}deactivate(){this.instance.dispatch("contentDeactivate",{content:this}),this.slide&&this.slide.holderElement&&this.slide.holderElement.setAttribute("aria-hidden","true")}remove(){this.isAttached=!1,this.instance.dispatch("contentRemove",{content:this}).defaultPrevented||(this.element&&this.element.parentNode&&this.element.remove(),this.placeholder&&this.placeholder.element&&this.placeholder.element.remove())}appendImage(){this.isAttached&&(this.instance.dispatch("contentAppendImage",{content:this}).defaultPrevented||(this.slide&&this.element&&!this.element.parentNode&&this.slide.container.appendChild(this.element),this.state!==u&&this.state!==p||this.removePlaceholder()))}}function J(t,i,s){const h=i.createContentFromData(t,s);let e;const{options:n}=i;if(n){let o;e=new x(n,t,-1),o=i.pswp?i.pswp.viewportSize:w(n,i);const r=y(n,o,t,s);e.update(h.width,h.height,r)}return h.lazyLoad(),e&&h.setDisplayedSize(Math.ceil(h.width*e.initial),Math.ceil(h.height*e.initial)),h}class Q{constructor(t){this.pswp=t,this.limit=Math.max(t.options.preload[0]+t.options.preload[1]+1,5),this.Dt=[]}updateLazy(t){const{pswp:i}=this;if(i.dispatch("lazyLoad").defaultPrevented)return;const{preload:s}=i.options,h=void 0===t||t>=0;let e;for(e=0;e<=s[1];e++)this.loadSlideByIndex(i.currIndex+(h?e:-e));for(e=1;e<=s[0];e++)this.loadSlideByIndex(i.currIndex+(h?-e:e))}loadSlideByIndex(t){const i=this.pswp.getLoopedIndex(t);let s=this.getContentByIndex(i);s||(s=function(t,i){const s=i.getItemData(t);if(!i.dispatch("lazyLoadSlide",{index:t,itemData:s}).defaultPrevented)return J(s,i,t)}(i,this.pswp),s&&this.addToCache(s))}getContentBySlide(t){let i=this.getContentByIndex(t.index);return i||(i=this.pswp.createContentFromData(t.data,t.index),this.addToCache(i)),i.setSlide(t),i}addToCache(t){if(this.removeByIndex(t.index),this.Dt.push(t),this.Dt.length>this.limit){const t=this.Dt.findIndex((t=>!t.isAttached&&!t.hasSlide));if(-1!==t){this.Dt.splice(t,1)[0].destroy()}}}removeByIndex(t){const i=this.Dt.findIndex((i=>i.index===t));-1!==i&&this.Dt.splice(i,1)}getContentByIndex(t){return this.Dt.find((i=>i.index===t))}destroy(){this.Dt.forEach((t=>t.destroy())),this.Dt=[]}}class tt{constructor(t){this.pswp=t,this.isClosed=!0,this.isOpen=!1,this.isClosing=!1,this.isOpening=!1,this.It=void 0,this.Et=!1,this.Lt=!1,this.kt=!1,this.Zt=!1,this.Bt=void 0,this.Ft=void 0,this.Ot=void 0,this.Rt=void 0,this.Nt=void 0,this.Ut=this.Ut.bind(this),t.on("firstZoomPan",this.Ut)}open(){this.Ut(),this.Pt()}close(){if(this.isClosed||this.isClosing||this.isOpening)return;const t=this.pswp.currSlide;this.isOpen=!1,this.isOpening=!1,this.isClosing=!0,this.It=this.pswp.options.hideAnimationDuration,t&&t.currZoomLevel*t.width>=this.pswp.options.maxWidthToAnimate&&(this.It=0),this.Vt(),setTimeout((()=>{this.Pt()}),this.Lt?30:0)}Ut(){if(this.pswp.off("firstZoomPan",this.Ut),!this.isOpening){const t=this.pswp.currSlide;this.isOpening=!0,this.isClosing=!1,this.It=this.pswp.options.showAnimationDuration,t&&t.zoomLevels.initial*t.width>=this.pswp.options.maxWidthToAnimate&&(this.It=0),this.Vt()}}Vt(){const{pswp:t}=this,i=this.pswp.currSlide,{options:s}=t;var h,e;("fade"===s.showHideAnimationType?(s.showHideOpacity=!0,this.Nt=void 0):"none"===s.showHideAnimationType?(s.showHideOpacity=!1,this.It=0,this.Nt=void 0):this.isOpening&&t.Gt?this.Nt=t.Gt:this.Nt=this.pswp.getThumbBounds(),this.Bt=null==i?void 0:i.getPlaceholderElement(),t.animations.stopAll(),this.Et=Boolean(this.It&&this.It>50),this.$t=Boolean(this.Nt)&&(null==i?void 0:i.content.usePlaceholder())&&(!this.isClosing||!t.mainScroll.isShifted()),this.$t)?this.kt=null!==(h=s.showHideOpacity)&&void 0!==h&&h:(this.kt=!0,this.isOpening&&i&&(i.zoomAndPanToInitial(),i.applyCurrentZoomPan()));if(this.Zt=!this.kt&&this.pswp.options.bgOpacity>.003,this.Ft=this.kt?t.element:t.bg,!this.Et)return this.It=0,this.$t=!1,this.Zt=!1,this.kt=!0,void(this.isOpening&&(t.element&&(t.element.style.opacity=String(.003)),t.applyBgOpacity(1)));this.$t&&this.Nt&&this.Nt.innerRect?(this.Lt=!0,this.Ot=this.pswp.container,this.Rt=null===(e=this.pswp.currSlide)||void 0===e?void 0:e.holderElement,t.container&&(t.container.style.overflow="hidden",t.container.style.width=t.viewportSize.x+"px")):this.Lt=!1;this.isOpening?(this.kt?(t.element&&(t.element.style.opacity=String(.003)),t.applyBgOpacity(1)):(this.Zt&&t.bg&&(t.bg.style.opacity=String(.003)),t.element&&(t.element.style.opacity="1")),this.$t&&(this.qt(),this.Bt&&(this.Bt.style.willChange="transform",this.Bt.style.opacity=String(.003)))):this.isClosing&&(t.mainScroll.itemHolders[0]&&(t.mainScroll.itemHolders[0].el.style.display="none"),t.mainScroll.itemHolders[2]&&(t.mainScroll.itemHolders[2].el.style.display="none"),this.Lt&&0!==t.mainScroll.x&&(t.mainScroll.resetPosition(),t.mainScroll.resize()))}Pt(){this.isOpening&&this.Et&&this.Bt&&"IMG"===this.Bt.tagName?new Promise((t=>{let i=!1,s=!0;var h;(h=this.Bt,"decode"in h?h.decode().catch((()=>{})):h.complete?Promise.resolve(h):new Promise(((t,i)=>{h.onload=()=>t(h),h.onerror=i}))).finally((()=>{i=!0,s||t(!0)})),setTimeout((()=>{s=!1,i&&t(!0)}),50),setTimeout(t,250)})).finally((()=>this.Ht())):this.Ht()}Ht(){var t,i;null===(t=this.pswp.element)||void 0===t||t.style.setProperty("--pswp-transition-duration",this.It+"ms"),this.pswp.dispatch(this.isOpening?"openingAnimationStart":"closingAnimationStart"),this.pswp.dispatch("initialZoom"+(this.isOpening?"In":"Out")),null===(i=this.pswp.element)||void 0===i||i.classList.toggle("pswp--ui-visible",this.isOpening),this.isOpening?(this.Bt&&(this.Bt.style.opacity="1"),this.Kt()):this.isClosing&&this.Wt(),this.Et||this.jt()}jt(){const{pswp:t}=this;if(this.isOpen=this.isOpening,this.isClosed=this.isClosing,this.isOpening=!1,this.isClosing=!1,t.dispatch(this.isOpen?"openingAnimationEnd":"closingAnimationEnd"),t.dispatch("initialZoom"+(this.isOpen?"InEnd":"OutEnd")),this.isClosed)t.destroy();else if(this.isOpen){var i;this.$t&&t.container&&(t.container.style.overflow="visible",t.container.style.width="100%"),null===(i=t.currSlide)||void 0===i||i.applyCurrentZoomPan()}}Kt(){const{pswp:t}=this;this.$t&&(this.Lt&&this.Ot&&this.Rt&&(this.Xt(this.Ot,"transform","translate3d(0,0,0)"),this.Xt(this.Rt,"transform","none")),t.currSlide&&(t.currSlide.zoomAndPanToInitial(),this.Xt(t.currSlide.container,"transform",t.currSlide.getCurrentTransform()))),this.Zt&&t.bg&&this.Xt(t.bg,"opacity",String(t.options.bgOpacity)),this.kt&&t.element&&this.Xt(t.element,"opacity","1")}Wt(){const{pswp:t}=this;this.$t&&this.qt(!0),this.Zt&&t.bgOpacity>.01&&t.bg&&this.Xt(t.bg,"opacity","0"),this.kt&&t.element&&this.Xt(t.element,"opacity","0")}qt(t){if(!this.Nt)return;const{pswp:s}=this,{innerRect:h}=this.Nt,{currSlide:e,viewportSize:n}=s;if(this.Lt&&h&&this.Ot&&this.Rt){const i=-n.x+(this.Nt.x-h.x)+h.w,s=-n.y+(this.Nt.y-h.y)+h.h,e=n.x-h.w,a=n.y-h.h;t?(this.Xt(this.Ot,"transform",o(i,s)),this.Xt(this.Rt,"transform",o(e,a))):(r(this.Ot,i,s),r(this.Rt,e,a))}e&&(i(e.pan,h||this.Nt),e.currZoomLevel=this.Nt.w/e.width,t?this.Xt(e.container,"transform",e.getCurrentTransform()):e.applyCurrentZoomPan())}Xt(t,i,s){if(!this.It)return void(t.style[i]=s);const{animations:h}=this.pswp,e={duration:this.It,easing:this.pswp.options.easing,onComplete:()=>{h.activeAnimations.length||this.jt()},target:t};e[i]=s,h.startTransition(e)}}const it={allowPanToNext:!0,spacing:.1,loop:!0,pinchToClose:!0,closeOnVerticalDrag:!0,hideAnimationDuration:333,showAnimationDuration:333,zoomAnimationDuration:333,escKey:!0,arrowKeys:!0,trapFocus:!0,returnFocus:!0,maxWidthToAnimate:4e3,clickToCloseNonZoomable:!0,imageClickAction:"zoom-or-close",bgClickAction:"close",tapAction:"toggle-controls",doubleTapAction:"zoom",indexIndicatorSep:" / ",preloaderDelay:2e3,bgOpacity:.8,index:0,errorMsg:"The image cannot be loaded",preload:[1,2],easing:"cubic-bezier(.4,0,.22,1)"};class st extends class extends class{constructor(){this.Yt={},this.Jt={},this.pswp=void 0,this.options=void 0}addFilter(t,i,s=100){var h,e,n;this.Jt[t]||(this.Jt[t]=[]),null===(h=this.Jt[t])||void 0===h||h.push({fn:i,priority:s}),null===(e=this.Jt[t])||void 0===e||e.sort(((t,i)=>t.priority-i.priority)),null===(n=this.pswp)||void 0===n||n.addFilter(t,i,s)}removeFilter(t,i){this.Jt[t]&&(this.Jt[t]=this.Jt[t].filter((t=>t.fn!==i))),this.pswp&&this.pswp.removeFilter(t,i)}applyFilters(t,...i){var s;return null===(s=this.Jt[t])||void 0===s||s.forEach((t=>{i[0]=t.fn.apply(this,i)})),i[0]}on(t,i){var s,h;this.Yt[t]||(this.Yt[t]=[]),null===(s=this.Yt[t])||void 0===s||s.push(i),null===(h=this.pswp)||void 0===h||h.on(t,i)}off(t,i){var s;this.Yt[t]&&(this.Yt[t]=this.Yt[t].filter((t=>i!==t))),null===(s=this.pswp)||void 0===s||s.off(t,i)}dispatch(t,i){var s;if(this.pswp)return this.pswp.dispatch(t,i);const h=new j(t,i);return null===(s=this.Yt[t])||void 0===s||s.forEach((t=>{t.call(this,h)})),h}}{getNumItems(){var t;let i=0;const s=null===(t=this.options)||void 0===t?void 0:t.dataSource;s&&"length"in s?i=s.length:s&&"gallery"in s&&(s.items||(s.items=this.Qt(s.gallery)),s.items&&(i=s.items.length));const h=this.dispatch("numItems",{dataSource:s,numItems:i});return this.applyFilters("numItems",h.numItems,s)}createContentFromData(t,i){return new Y(t,this,i)}getItemData(t){var i;const s=null===(i=this.options)||void 0===i?void 0:i.dataSource;let h={};Array.isArray(s)?h=s[t]:s&&"gallery"in s&&(s.items||(s.items=this.Qt(s.gallery)),h=s.items[t]);let e=h;e instanceof Element&&(e=this.ti(e));const n=this.dispatch("itemData",{itemData:e||{},index:t});return this.applyFilters("itemData",n.itemData,t)}Qt(t){var i,s;return null!==(i=this.options)&&void 0!==i&&i.children||null!==(s=this.options)&&void 0!==s&&s.childSelector?function(t,i,s=document){let h=[];if(t instanceof Element)h=[t];else if(t instanceof NodeList||Array.isArray(t))h=Array.from(t);else{const e="string"==typeof t?t:i;e&&(h=Array.from(s.querySelectorAll(e)))}return h}(this.options.children,this.options.childSelector,t)||[]:[t]}ti(t){const i={element:t},s="A"===t.tagName?t:t.querySelector("a");if(s){i.src=s.dataset.pswpSrc||s.href,s.dataset.pswpSrcset&&(i.srcset=s.dataset.pswpSrcset),i.width=s.dataset.pswpWidth?parseInt(s.dataset.pswpWidth,10):0,i.height=s.dataset.pswpHeight?parseInt(s.dataset.pswpHeight,10):0,i.w=i.width,i.h=i.height,s.dataset.pswpType&&(i.type=s.dataset.pswpType);const e=t.querySelector("img");var h;if(e)i.msrc=e.currentSrc||e.src,i.alt=null!==(h=e.getAttribute("alt"))&&void 0!==h?h:"";(s.dataset.pswpCropped||s.dataset.cropped)&&(i.thumbCropped=!0)}return this.applyFilters("domItemData",i,t,s)}lazyLoadData(t,i){return J(t,this,i)}}{constructor(t){super(),this.options=this.ii(t||{}),this.offset={x:0,y:0},this.si={x:0,y:0},this.viewportSize={x:0,y:0},this.bgOpacity=1,this.currIndex=0,this.potentialIndex=0,this.isOpen=!1,this.isDestroying=!1,this.hasMouse=!1,this.hi={},this.Gt=void 0,this.topBar=void 0,this.element=void 0,this.template=void 0,this.container=void 0,this.scrollWrap=void 0,this.currSlide=void 0,this.events=new f,this.animations=new F,this.mainScroll=new A(this),this.gestures=new T(this),this.opener=new tt(this),this.keyboard=new E(this),this.contentLoader=new Q(this)}init(){if(this.isOpen||this.isDestroying)return!1;this.isOpen=!0,this.dispatch("init"),this.dispatch("beforeOpen"),this.ei();let t="pswp--open";return this.gestures.supportsTouch&&(t+=" pswp--touch"),this.options.mainClass&&(t+=" "+this.options.mainClass),this.element&&(this.element.className+=" "+t),this.currIndex=this.options.index||0,this.potentialIndex=this.currIndex,this.dispatch("firstUpdate"),this.scrollWheel=new O(this),(Number.isNaN(this.currIndex)||this.currIndex<0||this.currIndex>=this.getNumItems())&&(this.currIndex=0),this.gestures.supportsTouch||this.mouseDetected(),this.updateSize(),this.offset.y=window.pageYOffset,this.hi=this.getItemData(this.currIndex),this.dispatch("gettingData",{index:this.currIndex,data:this.hi,slide:void 0}),this.Gt=this.getThumbBounds(),this.dispatch("initialLayout"),this.on("openingAnimationEnd",(()=>{const{itemHolders:t}=this.mainScroll;t[0]&&(t[0].el.style.display="block",this.setContent(t[0],this.currIndex-1)),t[2]&&(t[2].el.style.display="block",this.setContent(t[2],this.currIndex+1)),this.appendHeavy(),this.contentLoader.updateLazy(),this.events.add(window,"resize",this.ni.bind(this)),this.events.add(window,"scroll",this.oi.bind(this)),this.dispatch("bindEvents")})),this.mainScroll.itemHolders[1]&&this.setContent(this.mainScroll.itemHolders[1],this.currIndex),this.dispatch("change"),this.opener.open(),this.dispatch("afterInit"),!0}getLoopedIndex(t){const i=this.getNumItems();return this.options.loop&&(t>i-1&&(t-=i),t<0&&(t+=i)),n(t,0,i-1)}appendHeavy(){this.mainScroll.itemHolders.forEach((t=>{var i;null===(i=t.slide)||void 0===i||i.appendHeavy()}))}goTo(t){this.mainScroll.moveIndexBy(this.getLoopedIndex(t)-this.potentialIndex)}next(){this.goTo(this.potentialIndex+1)}prev(){this.goTo(this.potentialIndex-1)}zoomTo(...t){var i;null===(i=this.currSlide)||void 0===i||i.zoomTo(...t)}toggleZoom(){var t;null===(t=this.currSlide)||void 0===t||t.toggleZoom()}close(){this.opener.isOpen&&!this.isDestroying&&(this.isDestroying=!0,this.dispatch("close"),this.events.removeAll(),this.opener.close())}destroy(){var t;if(!this.isDestroying)return this.options.showHideAnimationType="none",void this.close();this.dispatch("destroy"),this.Yt={},this.scrollWrap&&(this.scrollWrap.ontouchmove=null,this.scrollWrap.ontouchend=null),null===(t=this.element)||void 0===t||t.remove(),this.mainScroll.itemHolders.forEach((t=>{var i;null===(i=t.slide)||void 0===i||i.destroy()})),this.contentLoader.destroy(),this.events.removeAll()}refreshSlideContent(t){this.contentLoader.removeByIndex(t),this.mainScroll.itemHolders.forEach(((i,s)=>{var h,e;let n=(null!==(h=null===(e=this.currSlide)||void 0===e?void 0:e.index)&&void 0!==h?h:0)-1+s;var o;(this.canLoop()&&(n=this.getLoopedIndex(n)),n===t)&&(this.setContent(i,t,!0),1===s&&(this.currSlide=i.slide,null===(o=i.slide)||void 0===o||o.setIsActive(!0)))})),this.dispatch("change")}setContent(t,i,s){if(this.canLoop()&&(i=this.getLoopedIndex(i)),t.slide){if(t.slide.index===i&&!s)return;t.slide.destroy(),t.slide=void 0}if(!this.canLoop()&&(i<0||i>=this.getNumItems()))return;const h=this.getItemData(i);t.slide=new b(h,i,this),i===this.currIndex&&(this.currSlide=t.slide),t.slide.append(t.el)}getViewportCenterPoint(){return{x:this.viewportSize.x/2,y:this.viewportSize.y/2}}updateSize(t){if(this.isDestroying)return;const s=w(this.options,this);!t&&e(s,this.si)||(i(this.si,s),this.dispatch("beforeResize"),i(this.viewportSize,this.si),this.oi(),this.dispatch("viewportSize"),this.mainScroll.resize(this.opener.isOpen),!this.hasMouse&&window.matchMedia("(any-hover: hover)").matches&&this.mouseDetected(),this.dispatch("resize"))}applyBgOpacity(t){this.bgOpacity=Math.max(t,0),this.bg&&(this.bg.style.opacity=String(this.bgOpacity*this.options.bgOpacity))}mouseDetected(){var t;this.hasMouse||(this.hasMouse=!0,null===(t=this.element)||void 0===t||t.classList.add("pswp--has_mouse"))}ni(){this.updateSize(),/iPhone|iPad|iPod/i.test(window.navigator.userAgent)&&setTimeout((()=>{this.updateSize()}),500)}oi(){this.setScrollOffset(0,window.pageYOffset)}setScrollOffset(t,i){this.offset.x=t,this.offset.y=i,this.dispatch("updateScrollOffset")}ei(){this.element=t("pswp","div"),this.element.setAttribute("tabindex","-1"),this.element.setAttribute("role","dialog"),this.template=this.element,this.bg=t("pswp__bg","div",this.element),this.scrollWrap=t("pswp__scroll-wrap","section",this.element),this.container=t("pswp__container","div",this.scrollWrap),this.scrollWrap.setAttribute("aria-roledescription","carousel"),this.container.setAttribute("aria-live","off"),this.container.setAttribute("id","pswp__items"),this.mainScroll.appendHolders(),this.ui=new W(this),this.ui.init(),(this.options.appendToEl||document.body).appendChild(this.element)}getThumbBounds(){return function(t,i,s){const h=s.dispatch("thumbBounds",{index:t,itemData:i,instance:s});if(h.thumbBounds)return h.thumbBounds;const{element:e}=i;let n,o;if(e&&!1!==s.options.thumbSelector){const t=s.options.thumbSelector||"img";o=e.matches(t)?e:e.querySelector(t)}return o=s.applyFilters("thumbEl",o,i,t),o&&(n=i.thumbCropped?function(t,i,s){const h=t.getBoundingClientRect(),e=h.width/i,n=h.height/s,o=e>n?e:n,r=(h.width-i*o)/2,a=(h.height-s*o)/2,l={x:h.left+r,y:h.top+a,w:i*o};return l.innerRect={w:h.width,h:h.height,x:r,y:a},l}(o,i.width||i.w||0,i.height||i.h||0):function(t){const i=t.getBoundingClientRect();return{x:i.left,y:i.top,w:i.width}}(o)),s.applyFilters("thumbBounds",n,i,t)}(this.currIndex,this.currSlide?this.currSlide.data:this.hi,this)}canLoop(){return this.options.loop&&this.getNumItems()>2}ii(t){return window.matchMedia("(prefers-reduced-motion), (update: slow)").matches&&(t.showHideAnimationType="none",t.zoomAnimationDuration=0),{...it,...t}}}export{st as default};


=== END OF FILE ===



--- FILE: script.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Log\Log;

class com_wowgalleryInstallerScript
{
    /**
     * Called before install/update
     */
    public function preflight($type, $parent)
    {
        if ($type === 'install' || $type === 'update') {
            $this->ensureTables();
        }
    }

    /**
     * Called after install/update
     */
    public function postflight($type, $parent)
    {
        if ($type === 'install' || $type === 'update') {
            $this->createCacheDirectory();
        }
    }

    /**
     * Create the cache directory for generated thumbnails
     */
    private function createCacheDirectory()
    {
        $cachePath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/media/com_wowgallery/cache');

        if (!is_dir($cachePath)) {
            try {
                Folder::create($cachePath);
                Log::add('WowGallery: Cache-Verzeichnis erstellt: ' . $cachePath, Log::INFO);
            } catch (\Exception $e) {
                Log::add('WowGallery: Cache-Verzeichnis konnte nicht erstellt werden: ' . $e->getMessage(), Log::WARNING);
            }
        }

        // Create an index.html to prevent directory listing
        $indexFile = $cachePath . '/index.html';
        if (!is_file($indexFile)) {
            @file_put_contents($indexFile, '<!DOCTYPE html><title></title>');
        }
    }

    /**
     * Ensure all required tables exist
     */
    private function ensureTables()
    {
        $db = Factory::getApplication()->getContainer()->get('DatabaseDriver');

        // Albums table
        $query = "CREATE TABLE IF NOT EXISTS `#__wowgallery_albums` (
          `id` int unsigned NOT NULL AUTO_INCREMENT,
          `parent_id` int unsigned DEFAULT NULL,
          `title` varchar(255) NOT NULL,
          `sub_title` varchar(255) DEFAULT NULL,
          `alias` varchar(255) NOT NULL,
          `description` text,
          `folder_path` varchar(500) DEFAULT NULL,
          `cover_image` varchar(500) DEFAULT NULL,
          `cover_auto` tinyint NOT NULL DEFAULT 1,
          `param_layout` varchar(20) DEFAULT NULL,
          `param_image_format` varchar(10) DEFAULT NULL,
          `param_quality_jpg` tinyint unsigned DEFAULT NULL,
          `param_quality_webp` tinyint unsigned DEFAULT NULL,
          `param_columns` tinyint unsigned DEFAULT NULL,
          `param_row_height` tinyint unsigned DEFAULT NULL,
          `param_size` char(1) DEFAULT NULL,
          `param_lightbox` tinyint DEFAULT NULL,
          `param_lightbox_effect` varchar(20) DEFAULT NULL,
          `param_lightbox_duration` int DEFAULT NULL,
          `param_hover_effect` varchar(20) DEFAULT NULL,
          `param_captions` varchar(20) DEFAULT NULL,
          `param_color_bg` varchar(30) DEFAULT NULL,
          `param_color_text_below` varchar(30) DEFAULT NULL,
          `param_color_bg_overlay` varchar(30) DEFAULT NULL,
          `param_color_text_overlay` varchar(30) DEFAULT NULL,
          `param_download` tinyint DEFAULT NULL,
          `param_watermark` tinyint DEFAULT NULL,
          `watermark_image` varchar(500) DEFAULT NULL,
          `watermark_text` varchar(255) DEFAULT NULL,
          `watermark_opacity` tinyint unsigned DEFAULT NULL,
          `param_keyboard` tinyint DEFAULT NULL,
          `param_order` varchar(20) DEFAULT NULL,
          `param_pagination` varchar(20) DEFAULT NULL,
          `param_limit` int DEFAULT NULL,
          `param_step` int DEFAULT NULL,
          `param_social_share` tinyint DEFAULT NULL,
          `published` tinyint NOT NULL DEFAULT 1,
          `ordering` int NOT NULL DEFAULT 1,
          `image_count` int unsigned NOT NULL DEFAULT 0,
          `last_sync` datetime DEFAULT NULL,
          `created` datetime NOT NULL,
          `created_by` int unsigned NOT NULL DEFAULT 0,
          `modified` datetime DEFAULT NULL,
          `modified_by` int unsigned NOT NULL DEFAULT 0,
          PRIMARY KEY (`id`),
          UNIQUE KEY `idx_alias` (`alias`),
          KEY `idx_parent` (`parent_id`),
          CONSTRAINT `fk_wowgallery_albums_parent`
            FOREIGN KEY (`parent_id`) REFERENCES `#__wowgallery_albums` (`id`)
            ON UPDATE CASCADE ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        try {
            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {
            Log::add('WowGallery: Albums-Tabelle: ' . $e->getMessage(), Log::WARNING);
        }

        // Images table
        $query = "CREATE TABLE IF NOT EXISTS `#__wowgallery_images` (
          `id` int unsigned NOT NULL AUTO_INCREMENT,
          `album_id` int unsigned NOT NULL,
          `filename` varchar(500) NOT NULL,
          `title` varchar(255) DEFAULT NULL,
          `description` text,
          `width` smallint unsigned DEFAULT NULL,
          `height` smallint unsigned DEFAULT NULL,
          `filesize` int unsigned DEFAULT NULL,
          `source_hash` char(32) DEFAULT NULL,
          `sync_status` varchar(20) NOT NULL DEFAULT 'ok',
          `mime_type` varchar(50) DEFAULT NULL,
          `exif_date_taken` datetime DEFAULT NULL,
          `exif_camera` varchar(150) DEFAULT NULL,
          `exif_orientation` tinyint unsigned DEFAULT NULL,
          `published` tinyint NOT NULL DEFAULT 1,
          `ordering` int NOT NULL DEFAULT 0,
          `created` datetime NOT NULL,
          `modified` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `idx_album_filename` (`album_id`, `filename`(191)),
          KEY `idx_album_ordering` (`album_id`, `ordering`),
          KEY `idx_exif_date` (`exif_date_taken`),
          CONSTRAINT `fk_wowgallery_images_album`
            FOREIGN KEY (`album_id`) REFERENCES `#__wowgallery_albums` (`id`)
            ON UPDATE CASCADE ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        try {
            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {
            Log::add('WowGallery: Images-Tabelle: ' . $e->getMessage(), Log::WARNING);
        }

        // --- SCHEMATA-UPGRADE GUARDS (Phase 5) ---
        try {
            $columns = $db->getTableColumns('#__wowgallery_images');
            
            // 1. ADD source_hash if missing
            if (!isset($columns['source_hash'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` ADD COLUMN `source_hash` char(32) DEFAULT NULL AFTER `filename`");
                $db->execute();
            }
            
            // 2. DROP Legacy columns if they exist
            if (isset($columns['thumb_generated'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` DROP COLUMN `thumb_generated`");
                $db->execute();
            }
            if (isset($columns['thumbnail_path'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` DROP COLUMN `thumbnail_path`");
                $db->execute();
            }
        } catch (\Exception $e) {
            Log::add('WowGallery: Upgrade-Guards fehlgeschlagen: ' . $e->getMessage(), Log::WARNING);
        }
    }
}


=== END OF FILE ===



--- FILE: site/src/Controller/AlbumController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AlbumController extends BaseController
{
    public const SESSION_AUTH_KEY = 'wowgallery.album.%d.authorized';
    public const SESSION_ATTEMPTS_KEY = 'wowgallery.album.%d.attempts';

    public function checkPassword()
    {
        Session::checkToken() or die(\Joomla\CMS\Language\Text::_('JINVALID_TOKEN'));

        $app = Factory::getApplication();
        $input = $app->getInput();
        
        $id = $input->getInt('id', 0);
        $password = $input->getString('album_password', '');
        
        if (!$id) {
            $app->enqueueMessage('Invalid Album ID', 'error');
            $this->setRedirect(Route::_('index.php?Itemid=' . $input->getInt('Itemid')));
            return;
        }
        
        // Brute-force protection
        $session = $app->getSession();
        $attemptsKey = sprintf(self::SESSION_ATTEMPTS_KEY, $id);
        $attempts = (int) $session->get($attemptsKey, 0);
        
        if ($attempts >= 5) {
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_TOO_MANY_ATTEMPTS'), 'error');
            sleep(2); // small delay to mitigate automated brute force
            $this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&id=' . $id . '&Itemid=' . $input->getInt('Itemid'), false));
            return;
        }

        $model = $this->getModel('Album');
        $album = $model->getItem($id);

        if (!$album || empty($album->password)) {
            $app->enqueueMessage('Album not found or no password required', 'error');
            $this->setRedirect(Route::_('index.php?Itemid=' . $input->getInt('Itemid')));
            return;
        }

        if (password_verify($password, $album->password)) {
            $session->set(sprintf(self::SESSION_AUTH_KEY, $id), true);
            $session->set($attemptsKey, 0);
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_CORRECT'), 'success');
        } else {
            $session->set($attemptsKey, $attempts + 1);
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_INCORRECT'), 'error');
        }

        $this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&id=' . $id . '&Itemid=' . $input->getInt('Itemid'), false));
    }
}


=== END OF FILE ===



--- FILE: site/src/Controller/DisplayController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DisplayController extends BaseController
{
    protected $default_view = 'albums';

    public function display($cachable = false, $urlparams = [])
    {
        return parent::display($cachable, $urlparams);
    }
}


=== END OF FILE ===



--- FILE: site/src/Controller/ImageController.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\Filesystem\File;

class ImageController extends BaseController
{
    public function serve()
    {
        $app = Factory::getApplication();
        $input = $app->getInput();
        
        $albumId = $input->getInt('album_id', 0);
        $filename = $input->getString('f', '');
        $size = $input->getString('s', 'm');
        $format = $input->getString('ext', 'jpg');
        
        if (!$albumId || empty($filename)) {
            $app->setHeader('HTTP/1.0 404 Not Found', true);
            $app->close();
        }

        // Get album to check password
        $db = Factory::getContainer()->get('DatabaseDriver');
        $query = $db->getQuery(true)
            ->select($db->quoteName('password'))
            ->from($db->quoteName('#__wowgallery_albums'))
            ->where($db->quoteName('id') . ' = ' . $albumId);
        $db->setQuery($query);
        $password = $db->loadResult();

        if (!empty($password)) {
            $session = $app->getSession();
            $authKey = sprintf(\ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY, $albumId);
            $authorized = $session->get($authKey, false);
            if (!$authorized) {
                $app->setHeader('HTTP/1.0 403 Forbidden', true);
                $app->close();
            }
        }

        // Construct path using ThumbnailService to match generation logic
        $filePath = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCachePath($albumId, $filename, $size, $format);
        
        $cleanPath = \Joomla\CMS\Filesystem\Path::clean($filePath);

        if (!File::exists($cleanPath)) {
            $app->setHeader('HTTP/1.0 404 Not Found', true);
            $app->close();
        }

        // Stream the file with caching headers
        $mime = $this->getMimeType($format);
        
        // Cache headers (e.g. 30 days)
        $expires = 60 * 60 * 24 * 30;
        
        $app->setHeader('Content-Type', $mime, true);
        $app->setHeader('Cache-Control', 'public, max-age=' . $expires, true);
        $app->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + $expires) . ' GMT', true);
        $app->setHeader('Pragma', 'cache', true);
        
        $app->sendHeaders();

        readfile($cleanPath);
        $app->close();
    }
    
    private function getMimeType(string $ext): string
    {
        $ext = strtolower($ext);
        switch ($ext) {
            case 'jpg':
            case 'jpeg': return 'image/jpeg';
            case 'png': return 'image/png';
            case 'gif': return 'image/gif';
            case 'webp': return 'image/webp';
            case 'avif': return 'image/avif';
            default: return 'application/octet-stream';
        }
    }
}


=== END OF FILE ===



--- FILE: site/src/Model/AlbumModel.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

class AlbumModel extends ItemModel
{
    protected function populateState()
    {
        $app = Factory::getApplication();
        $params = $app->getParams();
        $this->setState('params', $params);

        // Get ID from URL or menu item parameter
        $id = $app->input->getInt('id', 0);
        if (!$id) {
            $id = $params->get('album_id', 0);
        }
        $this->setState('album.id', $id);
    }

    public function getItem($id = null)
    {
        if ($id === null) {
            $id = $this->getState('album.id');
        }
        if (!$id) {
            return null;
        }

        $user = Factory::getUser();
        $groups = $user->getAuthorisedViewLevels();

        $db = $this->getDatabase();
        $query = $db->createQuery()
            ->select('*')
            ->from($db->quoteName('#__wowgallery_albums'))
            ->where($db->quoteName('id') . ' = :id')
            ->where($db->quoteName('published') . ' = 1')
            ->whereIn($db->quoteName('access'), $groups)
            ->bind(':id', $id, ParameterType::INTEGER);

        $db->setQuery($query);
        return $db->loadObject();
    }

    public function getImages(object $album, object $settings, int $cursor = 0, int $limitOverride = 0): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('i.*')
            ->from($db->quoteName('#__wowgallery_images', 'i'));
            
        if (empty($album->folder_path) && !empty($album->smart_filter)) {
            $query->join('INNER', $db->quoteName('#__wowgallery_smart_album_images', 'sai') . ' ON i.id = sai.image_id')
                ->where($db->quoteName('sai.album_id') . ' = ' . (int) $album->id);
        } else {
            $query->where($db->quoteName('i.album_id') . ' = ' . (int) $album->id);
        }
            
        $query->where($db->quoteName('i.published') . ' = 1');

        if ($cursor > 0) {
            $query->where($db->quoteName('i.id') . ' > ' . (int) $cursor);
        }

        $order = $settings->order ?? 'ordering';
        switch ($order) {
            case 'filename':
                $query->order($db->quoteName('i.filename') . ' ASC');
                break;
            case 'date_taken':
                $query->order('COALESCE(' . $db->quoteName('i.exif_date_taken') . ', ' . $db->quoteName('i.created') . ') ASC');
                break;
            case 'created':
                $query->order($db->quoteName('i.created') . ' ASC');
                break;
            case 'title':
                $query->order($db->quoteName('i.title') . ' ASC');
                break;
            case 'random':
                // Will shuffle in PHP later or if cursor, just order by ID
                if ($cursor > 0) {
                    $query->order($db->quoteName('i.id') . ' ASC');
                }
                break;
            default:
                $query->order($db->quoteName('i.ordering') . ' ASC');
                break;
        }

        $limit = $limitOverride > 0 ? $limitOverride : (int) ($settings->limit ?? 0);
        $maxLimit = 1000;
        
        if ($limit > 0 && $limit < $maxLimit) {
            $db->setQuery($query, 0, $limit);
        } else {
            $db->setQuery($query, 0, $maxLimit);
        }

        $images = $db->loadObjectList() ?: [];

        if ($order === 'random' && $cursor == 0 && !empty($images)) {
            shuffle($images);
            if ($limit > 0 && $limit < $maxLimit) {
                $images = array_slice($images, 0, $limit);
            }
        }

        // Query 2: Fetch Derivatives
        if (!empty($images)) {
            $factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
            $isProtected = !empty($album->password);
            $images = $factory->createFromImages($images, $settings, $isProtected);
        }

        return $images;
    }
}


=== END OF FILE ===



--- FILE: site/src/Model/AlbumsModel.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

class AlbumsModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'ordering', 'a.ordering',
            ];
        }
        parent::__construct($config);
    }

    protected function populateState($ordering = null, $direction = null)
    {
        $app = Factory::getApplication();
        $params = $app->getParams();
        $this->setState('params', $params);

        // Filters from menu item
        $this->setState('filter.album_ids', $params->get('filter_album_ids', []));
        $this->setState('filter.parent_id', $params->get('filter_parent_id', ''));

        parent::populateState('a.ordering', 'asc');
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $user = Factory::getUser();
        $groups = $user->getAuthorisedViewLevels();

        $query = $db->createQuery()
            ->select('a.*')
            ->from($db->quoteName('#__wowgallery_albums', 'a'))
            ->where($db->quoteName('a.published') . ' = 1')
            ->whereIn($db->quoteName('a.access'), $groups);

        $albumIds = $this->getState('filter.album_ids');
        if (!empty($albumIds) && is_array($albumIds)) {
            $albumIds = array_map('intval', $albumIds);
            $query->whereIn($db->quoteName('a.id'), $albumIds);
        }

        $parentId = $this->getState('filter.parent_id');
        if ($parentId !== '' && $parentId !== null) {
            $query->where($db->quoteName('a.parent_id') . ' = :parentId')
                  ->bind(':parentId', $parentId, ParameterType::INTEGER);
        }

        // Subquery for image count (only published images)
        $subQuery = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_images'))
            ->where($db->quoteName('album_id') . ' = ' . $db->quoteName('a.id'))
            ->where($db->quoteName('published') . ' = 1');
            
        $query->select('(' . (string) $subQuery . ') AS image_count');

        $query->order($db->quoteName($this->getState('list.ordering', 'a.ordering')) . ' ' . $this->getState('list.direction', 'ASC'));

        return $query;
    }
}


=== END OF FILE ===



--- FILE: site/src/Repository/DerivativeRepository.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class DerivativeRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getApplication()->getContainer()->get(DatabaseInterface::class);
	}

	public function getDerivativesByImageId(int $imageId): array
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId);

		$this->db->setQuery($query);
		return $this->db->loadObjectList('variant_type') ?: [];
	}

	public function getReadyDerivativesByImageId(int $imageId): array
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('ready'));

		$this->db->setQuery($query);
		return $this->db->loadObjectList('variant_type') ?: [];
	}

	public function getDerivativesForImages(array $imageIds): array
	{
		if (empty($imageIds)) {
			return [];
		}

		$ids = array_map('intval', $imageIds);

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->whereIn($this->db->quoteName('image_id'), $ids);

		$this->db->setQuery($query);
		$rows = $this->db->loadObjectList();
		
		$result = [];
		foreach ($rows as $row) {
			if (!isset($result[$row->image_id])) {
				$result[$row->image_id] = [];
			}
			$result[$row->image_id][$row->variant_type] = $row;
		}

		return $result;
	}

	public function getReadyDerivativesForImages(array $imageIds): array
	{
		if (empty($imageIds)) {
			return [];
		}

		$ids = array_map('intval', $imageIds);

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->whereIn($this->db->quoteName('image_id'), $ids)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('ready'));

		$this->db->setQuery($query);
		$rows = $this->db->loadObjectList();
		
		$result = [];
		foreach ($rows as $row) {
			if (!isset($result[$row->image_id])) {
				$result[$row->image_id] = [];
			}
			$result[$row->image_id][$row->variant_type] = $row;
		}

		return $result;
	}

	public function saveDerivative(object $derivative): void
	{
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		if (empty($derivative->id)) {
			$derivative->created_at = $now;
			$derivative->updated_at = $now;
			if ($derivative->status === 'ready') {
				$derivative->generated_at = $now;
			}
			$this->db->insertObject('#__wowgallery_derivatives', $derivative, 'id');
		} else {
			$derivative->updated_at = $now;
			if ($derivative->status === 'ready' && empty($derivative->generated_at)) {
				$derivative->generated_at = $now;
			}
			$this->db->updateObject('#__wowgallery_derivatives', $derivative, 'id');
		}
	}

	public function markDerivativesStale(int $imageId, string $newHash): void
	{
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_derivatives'))
			->set($this->db->quoteName('status') . ' = ' . $this->db->quote('stale'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId)
			->where($this->db->quoteName('source_hash') . ' != ' . $this->db->quote($newHash));

		$this->db->setQuery($query)->execute();
	}
}


=== END OF FILE ===



--- FILE: site/src/Service/MediaDerivativeResolver.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository;
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;

class MediaDerivativeResolver
{
	private DerivativeRepository $repo;

	public function __construct(DerivativeRepository $repo)
	{
		$this->repo = $repo;
	}

	/**
	 * @param array $images Array of image objects from DB
	 * @param object $settings Global/Album settings
	 * @param bool $isProtected
	 * @return MediaViewModel[]
	 */
	public function resolveForImages(array $images, object $settings, bool $isProtected = false): array
	{
		if (empty($images)) {
			return [];
		}

		$imageIds = array_column($images, 'id');
		$derivativesMap = $this->repo->getReadyDerivativesForImages($imageIds);

		$viewModels = [];
		foreach ($images as $img) {
			$derivs = $derivativesMap[$img->id] ?? [];
			$viewModels[] = new MediaViewModel($img, $derivs, $settings, $isProtected);
		}

		return $viewModels;
	}

	public function resolveForImage(object $image, object $settings, bool $isProtected = false): MediaViewModel
	{
		$derivs = $this->repo->getReadyDerivativesByImageId((int) $image->id);
		return new MediaViewModel($image, $derivs, $settings, $isProtected);
	}
}


=== END OF FILE ===



--- FILE: site/src/Service/MediaViewModelFactory.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository;
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;

class MediaViewModelFactory
{
	private MediaDerivativeResolver $resolver;

	public function __construct(?MediaDerivativeResolver $resolver = null)
	{
		if ($resolver === null) {
			$db = Factory::getApplication()->getContainer()->get(DatabaseInterface::class);
			$repo = new DerivativeRepository($db);
			$this->resolver = new MediaDerivativeResolver($repo);
		} else {
			$this->resolver = $resolver;
		}
	}

	/**
	 * Create MediaViewModels for a list of images.
	 *
	 * @param array $images
	 * @param object $settings
	 * @param bool $isProtected
	 * @return MediaViewModel[]
	 */
	public function createFromImages(array $images, object $settings, bool $isProtected = false): array
	{
		return $this->resolver->resolveForImages($images, $settings, $isProtected);
	}

	/**
	 * Create MediaViewModel for a single image.
	 *
	 * @param object $image
	 * @param object $settings
	 * @param bool $isProtected
	 * @return MediaViewModel
	 */
	public function createFromImage(object $image, object $settings, bool $isProtected = false): MediaViewModel
	{
		return $this->resolver->resolveForImage($image, $settings, $isProtected);
	}
}


=== END OF FILE ===



--- FILE: site/src/Service/RenderService.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

 * Handles CSS/JS asset registration, template selection, and Schema.org JSON-LD
 * generation. Returns a complete HTML string ready for display.
 *
 * @since 1.0.0
 */
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;
class RenderService
{
    /**
     * Valid layout names mapped to their template files.
     *
     * @var array<string, string>
     * @since 1.0.0
     */
    private const LAYOUTS = [
        'grid'      => 'grid',
        'justified' => 'justified',
        'masonry'   => 'masonry',
        'slider'    => 'slider',
    ];

    /**
     * Maximum number of images to include in JSON-LD markup to prevent payload bloat.
     */
    private const JSON_LD_MAX_IMAGES = 50;

    /**
     * Render a gallery with the given images and settings.
     *
     * @param   MediaViewModel[] $images    Array of MediaViewModel objects.
     * @param   object       $settings  Resolved settings from SettingsResolver.
     * @param   object|null  $album     Album object (optional, used for metadata).
     *
     * @return  string  Complete HTML output for the gallery.
     *
     * @since   1.0.0
     */
    public static function render(array $images, object $settings, ?object $album = null, bool $onlyItems = false): string
    {
        if (empty($images)) {
            if ($onlyItems) return '';
            return '<div class="wowgallery wowgallery-empty">'
                . '<p>' . htmlspecialchars('Keine Bilder in dieser Galerie.', ENT_QUOTES, 'UTF-8') . '</p>'
                . '</div>';
        }

        // Register CSS and JS assets
        if (!$onlyItems) {
            self::registerAssets($settings);
        }

        // Select layout
        $layout = self::LAYOUTS[$settings->layout] ?? 'grid';

        // Generate unique gallery ID
        $galleryId = 'wowgallery-' . ($album->id ?? uniqid('g', true));

        // Random + Pagination ist architektur-bedingt inkonsistent
        if (($settings->order ?? '') === 'random' && ($settings->pagination ?? 'none') !== 'none') {
            $settings->pagination = 'none';
        }

        // If pagination is "none", use a hard limit to prevent OOM
        if (($settings->pagination ?? 'none') === 'none') {
            $settings->limit = 500; // Hard limit instead of 0
        }

        // Build inline styles from custom colors
        $styles = [];
        if (!empty($settings->color_bg)) {
            $styles[] = '--wowgallery-skeleton-base: ' . $settings->color_bg . ';';
        }
        if (!empty($settings->color_text_below)) {
            $styles[] = '--wowgallery-caption-below-color: ' . $settings->color_text_below . ';';
        }
        if (!empty($settings->color_bg_overlay)) {
            $styles[] = '--wowgallery-caption-bg: ' . $settings->color_bg_overlay . ';';
        }
        if (!empty($settings->color_text_overlay)) {
            $styles[] = '--wowgallery-caption-color: ' . $settings->color_text_overlay . ';';
        }

        // Append layout-specific CSS variables
        if ($layout === 'grid' || $layout === 'masonry') {
            $cols = max(1, (int) ($settings->columns ?? 3));
            $colsTablet = max(1, (int) ($settings->columns_tablet ?? 2));
            $colsMobile = max(1, (int) ($settings->columns_mobile ?? 1));
            
            $styles[] = '--wowgallery-columns: ' . $cols . ';';
            $styles[] = '--wowgallery-cols-tablet: ' . $colsTablet . ';';
            $styles[] = '--wowgallery-cols-mobile: ' . $colsMobile . ';';
        } elseif ($layout === 'justified') {
            $rowHeightMap   = [1 => 120, 2 => 180, 3 => 240, 4 => 320, 5 => 420];
            $rowHeightScale = (int) ($settings->row_height ?? 3);
            $rowHeight      = $rowHeightMap[$rowHeightScale] ?? 280;
            $styles[] = '--wowgallery-row-height: ' . $rowHeight . 'px;';
        }

        $inlineStyleAttr = empty($styles) ? '' : ' style="' . htmlspecialchars(implode(' ', $styles), ENT_QUOTES, 'UTF-8') . '"';

        $lastId = 0;
        if (!empty($images)) {
            $lastImg = end($images);
            $lastId = $lastImg->getId();
        }

        $supportsAvif = function_exists('imageavif') || (extension_loaded('imagick') && in_array('AVIF', \Imagick::queryFormats()));

        // Build template data
        $templateData = [
            'images'      => $images,
            'settings'    => $settings,
            'album'       => $album,
            'galleryId'   => $galleryId,
            'baseUrl'     => Uri::root(true),
            'inlineStyle' => $inlineStyleAttr,
            'onlyItems'   => $onlyItems,
            'cursor'      => $lastId,
            'supportsAvif'=> $supportsAvif,
        ];

        // Render the layout template
        $html = self::renderTemplate($layout, $templateData);

        // Append Schema.org JSON-LD
        if (!$onlyItems) {
            $html .= self::generateJsonLd($images, $album, $settings->image_format);
        }

        return $html;
    }

    /**
     * Register required CSS and JavaScript assets.
     *
     * @param   object  $settings  Resolved gallery settings.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private static function registerAssets(object $settings): void
    {
        try {
            $app = Factory::getApplication();
            $doc = $app->getDocument();

            if ($doc === null || $doc->getType() !== 'html') {
                return;
            }

            $wa = $doc->getWebAssetManager();

            // Register and use core gallery styles
            if (!$wa->assetExists('style', 'com_wowgallery.gallery')) {
                $wa->registerStyle(
                    'com_wowgallery.gallery',
                    'com_wowgallery/wowgallery.css',
                    ['version' => 'auto']
                );
            }

            $wa->useStyle('com_wowgallery.gallery');

            // Register and use core gallery script
            if (!$wa->assetExists('script', 'com_wowgallery.gallery')) {
                $wa->registerScript(
                    'com_wowgallery.gallery',
                    'com_wowgallery/wowgallery.js',
                    ['version' => 'auto'],
                    ['defer' => true]
                );
            }

            $wa->useScript('com_wowgallery.gallery');

            // If lightbox is enabled, register PhotoSwipe assets
            if (!empty($settings->lightbox)) {
                if (!$wa->assetExists('style', 'com_wowgallery.photoswipe')) {
                    $wa->registerStyle(
                        'com_wowgallery.photoswipe',
                        'com_wowgallery/photoswipe/photoswipe.css',
                        ['version' => 'auto']
                    );
                }

                $wa->useStyle('com_wowgallery.photoswipe');

                if (!$wa->assetExists('script', 'com_wowgallery.photoswipe')) {
                    $wa->registerScript(
                        'com_wowgallery.photoswipe',
                        'com_wowgallery/photoswipe/photoswipe-lightbox.esm.min.js',
                        ['version' => 'auto'],
                        ['type' => 'module']
                    );
                }

                $wa->useScript('com_wowgallery.photoswipe');
            }
        } catch (\Throwable $e) {
            \Joomla\CMS\Log\Log::add('WowGallery asset registration failed: ' . $e->getMessage(), \Joomla\CMS\Log\Log::WARNING, 'com_wowgallery');
        }
    }

    /**
     * Render a layout template file and return its output.
     *
     * @param   string  $layout  Layout name (grid, justified, masonry, slider).
     * @param   array   $data    Template data to extract into the template scope.
     *
     * @return  string  Rendered HTML.
     *
     * @since   1.0.0
     */
    private static function renderTemplate(string $layout, array $data): string
    {
        // Look for the template file
        $templatePath = JPATH_ROOT . '/components/com_wowgallery/tmpl/layouts/' . $layout . '.php';

        // Fallback: check the administrator side
        if (!is_file($templatePath)) {
            $templatePath = JPATH_ROOT . '/administrator/components/com_wowgallery/tmpl/layouts/' . $layout . '.php';
        }

        if (!is_file($templatePath)) {
            return '<div class="wowgallery wowgallery-error">'
                . '<p>Layout template not found: ' . htmlspecialchars($layout, ENT_QUOTES, 'UTF-8') . '</p>'
                . '</div>';
        }

        // Make $data available to the template (Joomla standard for JLayouts is $displayData, but we use $data)
        // Use a Closure to prevent variable leaking while allowing extract()
        return (static function(array $data, string $templatePath): string {
            extract($data, EXTR_SKIP);
            ob_start();
            try {
                include $templatePath;
            } catch (\Throwable $e) {
                ob_end_clean();
                return '<div class="wowgallery wowgallery-error">'
                    . '<p>Error rendering gallery layout.</p>'
                    . '</div>';
            }
            return ob_get_clean();
        })($data, $templatePath);
    }

    /**
     * Generate Schema.org JSON-LD markup for the image gallery.
     *
     * @param   array        $images  Array of image objects.
     * @param   object|null  $album   Album object.
     * @param   string       $format  Image format ('jpg' or 'webp').
     *
     * @return  string  HTML script tag with JSON-LD or empty string.
     *
     * @since   1.0.0
     */
    private static function generateJsonLd(array $images, ?object $album = null, string $format = 'jpg'): string
    {
        $baseUrl = rtrim(Uri::root(), '/') . '/';

        $items = array_slice($images, 0, self::JSON_LD_MAX_IMAGES);

        $imageObjects = array_map(function (MediaViewModel $img) use ($album, $format, $baseUrl): array {
            $url = $img->getPreviewUrl('l', $format);
            
            $obj = [
                '@type'       => 'ImageObject',
                'contentUrl'  => $url,
                'name'        => htmlspecialchars($img->getTitle(), ENT_QUOTES, 'UTF-8'),
            ];
            if ($img->getWidth() > 0 && $img->getHeight() > 0) {
                $obj['width']  = $img->getWidth();
                $obj['height'] = $img->getHeight();
            }
            // dateCreated omitted for now or extracted from DTO if added later
            return $obj;
        }, $items);

        $schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'ImageGallery',
            'name'            => htmlspecialchars($album->title ?? 'Bildergalerie', ENT_QUOTES, 'UTF-8'),
            'description'     => htmlspecialchars(strip_tags($album->description ?? ''), ENT_QUOTES, 'UTF-8'),
            'url'             => Uri::current(),
            'image'           => $imageObjects,
            'numberOfItems'   => count($imageObjects),
            'copyrightHolder' => [
                '@type' => 'Organization',
                'name'  => Factory::getApplication()->get('sitename', 'Website'),
            ],
        ];

        try {
            $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
            return "\n" . '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>' . "\n";
        } catch (\JsonException $e) {
            return '';
        }
    }



    /**
     * Build the HTML5 sizes attribute string based on layout.
     *
     * @param   string  $layout   Layout type (grid, masonry, justified, slider).
     * @param   int     $columns  Number of columns for desktop.
     *
     * @return  string  Sizes string.
     *
     * @since   1.0.2
     */
    public static function buildSizes(string $layout, int $columns): string
    {
        // Mobile First: always assume 100vw on small screens (up to 768px).
        // Then, progressively adjust based on the layout and columns.
        
        if ($layout === 'slider') {
            // Slider items typically take 30% width on desktop
            return '(max-width: 768px) 100vw, calc(30vw - 12px)';
        }

        if ($layout === 'justified') {
            // Justified layout height is fixed, width varies. Roughly 33vw on desktop.
            return '(max-width: 768px) 100vw, calc(33.33vw - 12px)';
        }

        // Grid & Masonry: divide viewport width by number of columns.
        // We use calc() to approximate the width on large screens accounting for gap
        $desktopVw = round(100 / max(1, $columns), 2);
        return '(max-width: 768px) 100vw, calc(' . $desktopVw . 'vw - 12px)';
    }

    /**
     * Render the unified HTML structure for a media item (picture or video).
     *
     * @param MediaViewModel $img          Image view model
     * @param object|null  $album        Album object
     * @param object       $settings     Settings object
     * @param bool         $supportsAvif Whether AVIF is supported
     * @param string       $sizesAttr    Pre-calculated sizes attribute
     * @param string       $baseUrl      Base URL for relative paths
     *
     * @return string
     */
    public static function renderMediaHtml(MediaViewModel $img, ?object $album, object $settings, bool $supportsAvif, string $sizesAttr, string $baseUrl): string
    {
        $altText = htmlspecialchars($img->getTitle(), ENT_QUOTES, 'UTF-8');
        $isVideo = $img->isVideo();

        $html = '';

        if ($isVideo) {
            $html .= '<video class="wg-media wg-video-player" src="' . htmlspecialchars($img->getOriginalUrl(), ENT_QUOTES, 'UTF-8') . '" loop muted playsinline preload="metadata"></video>';
            $html .= '<div class="wg-play-overlay"><svg viewBox="0 0 24 24" width="48" height="48"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></div>';
        } else {
            $html .= '<picture>';
            
            if ($supportsAvif) {
                $srcsetAvif = $img->getSrcset('xl', 'avif');
                if ($srcsetAvif) {
                    $html .= '<source type="image/avif" srcset="' . htmlspecialchars($srcsetAvif, ENT_QUOTES, 'UTF-8') . '" sizes="' . htmlspecialchars($sizesAttr, ENT_QUOTES, 'UTF-8') . '">';
                }
            }

            $srcsetWebp = $img->getSrcset('xl', 'webp');
            if ($srcsetWebp) {
                $html .= '<source type="image/webp" srcset="' . htmlspecialchars($srcsetWebp, ENT_QUOTES, 'UTF-8') . '" sizes="' . htmlspecialchars($sizesAttr, ENT_QUOTES, 'UTF-8') . '">';
            }

            $thumbUrl = $img->getPreviewUrl('xl', $settings->image_format ?? 'jpg');
            
            $html .= '<img class="wg-media" src="' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . $altText . '" loading="lazy" decoding="async" />';
            $html .= '</picture>';
        }

        return $html;
    }
}


=== END OF FILE ===



--- FILE: site/src/Service/SettingsResolver.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\Registry\Registry;

/**
 * Resolves cascading settings from Global → Album → Shortcode/Module levels.
 *
 * Each parameter can be overridden at a lower level. NULL or empty values in a
 * lower level fall through to the next higher level, ensuring sensible defaults
 * are always present.
 *
 * @since 1.0.0
 */
class SettingsResolver
{
    /**
     * Supported setting keys with their default values.
     *
     * @var array<string, mixed>
     * @since 1.0.0
     */
    private const DEFAULTS = [
        'layout'      => 'grid',
        'columns'     => 3,
        'columns_tablet' => 2,
        'columns_mobile' => 1,
        'size'        => 'm',
        'lightbox'    => 1,
        'captions'    => 'hover',
        'download'    => 0,
        'watermark'   => 0,
        'watermark_image' => '',
        'watermark_text'  => '',
        'watermark_opacity' => 0,
        'keyboard'    => 1,
        'order'       => 'ordering',
        'color_bg'         => '',
        'color_text_below' => '',
        'color_bg_overlay' => '',
        'color_text_overlay' => '',
        'limit'       => 0,
        'step'        => 12,
        'row_height'  => 3,
        'image_format'=> 'jpg',
        'lightbox_effect' => 'zoom',
        'lightbox_duration' => 333,
        'hover_effect' => 'zoom',
        'pagination'  => 'none',
        'social_share'=> 0,
        'quality_jpg' => 82,
        'quality_webp'=> 82,
        'quality_avif'=> 60,
    ];

    /**
     * Resolve settings by cascading Global → Album → Shortcode parameters.
     *
     * @param   object|null  $album           Album object (must have a 'params' property that is
     *                                        a JSON string or Registry object), or null.
     * @param   array        $shortcodeParams Key-value pairs from shortcode or module override.
     *
     * @return  object  Resolved settings object with all supported keys populated.
     *
     * @since   1.0.0
     */
    public static function resolve(?object $album, array $shortcodeParams = []): object
    {
        // Layer 1: Hard-coded defaults
        $resolved = self::DEFAULTS;

        // Layer 2: Global component configuration
        $globalParams = ComponentHelper::getParams('com_wowgallery');

        if ($globalParams instanceof Registry) {
            $resolved = self::mergeLayer($resolved, $globalParams->toArray());
        }

        // Layer 3: Album-level parameters
        if ($album !== null) {
            $albumParams = self::extractAlbumParams($album);
            $resolved    = self::mergeLayer($resolved, $albumParams);
        }

        // Layer 4: Shortcode / Module overrides
        if (!empty($shortcodeParams)) {
            $resolved = self::mergeLayer($resolved, $shortcodeParams);
        }

        // Cast numeric values to their proper types
        $resolved = self::castTypes($resolved);

        return (object) $resolved;
    }

    /**
     * Merge a layer of parameters onto the current resolved values.
     *
     * Only keys that exist in the DEFAULTS are considered. NULL and empty string
     * values in the new layer are ignored (fall through to the existing value).
     *
     * @param   array  $current  Current resolved values.
     * @param   array  $layer    New layer of parameters to merge.
     *
     * @return  array  Merged values.
     *
     * @since   1.0.0
     */
    private static function mergeLayer(array $current, array $layer): array
    {
        foreach (self::DEFAULTS as $key => $default) {
            $value = null;

            if (array_key_exists($key, $layer)) {
                $value = $layer[$key];
            } elseif (array_key_exists('param_' . $key, $layer)) {
                $value = $layer['param_' . $key];
            } else {
                continue;
            }

            // Skip null and empty string – fall through to higher level
            if ($value === null || $value === '') {
                continue;
            }

            $current[$key] = $value;
        }

        return $current;
    }

    /**
     * Extract album parameters from the album object.
     *
     * The album may store parameters as a JSON string, a Registry object,
     * or an associative array.
     *
     * @param   object  $album  Album object.
     *
     * @return  array  Album parameters as an associative array.
     *
     * @since   1.0.0
     */
    private static function extractAlbumParams(object $album): array
    {
        // First check if the album has direct properties matching our setting keys
        $directParams = [];

        foreach (array_keys(self::DEFAULTS) as $key) {
            $paramKey = 'param_' . $key;
            if (isset($album->$paramKey)) {
                $directParams[$key] = $album->$paramKey;
            } elseif (isset($album->$key)) {
                $directParams[$key] = $album->$key;
            }
        }

        // Then check the params property
        $params = $album->params ?? null;

        if ($params instanceof Registry) {
            $paramsArray = $params->toArray();
        } else {
            $registry = new Registry($params);
            $paramsArray = $registry->toArray();
        }

        // Direct album properties take precedence over params JSON
        return array_merge($paramsArray, $directParams);
    }

    /**
     * Cast resolved values to their appropriate PHP types.
     *
     * @param   array  $values  Resolved values.
     *
     * @return  array  Type-cast values.
     *
     * @since   1.0.0
     */
    private static function castTypes(array $values): array
    {
        $intKeys = ['columns', 'columns_tablet', 'columns_mobile', 'lightbox', 'download', 'watermark', 'keyboard', 'limit', 'social_share', 'lightbox_duration', 'step', 'row_height', 'quality_jpg', 'quality_webp', 'quality_avif'];

        foreach ($intKeys as $key) {
            if (isset($values[$key])) {
                $values[$key] = (int) $values[$key];
            }
        }

        if (isset($values['columns']) && $values['columns'] < 1) {
            $values['columns'] = 1;
        }

        // Validate layout value
        $validLayouts = ['grid', 'justified', 'masonry', 'slider'];

        if (!in_array($values['layout'], $validLayouts, true)) {
            $values['layout'] = 'grid';
        }

        // Validate size value
        $validSizes = ['s', 'm', 'l', 'xl'];

        if (!in_array($values['size'], $validSizes, true)) {
            $values['size'] = 'm';
        }

        // Validate lightbox_effect
        $validEffects = ['zoom', 'fade', 'slide', 'blossom', 'flip', 'bounce', 'none'];
        if (isset($values['lightbox_effect']) && !in_array($values['lightbox_effect'], $validEffects, true)) {
            $values['lightbox_effect'] = 'zoom';
        }

        // Validate captions value
        $validCaptions = ['hover', 'below', 'none'];

        if (!in_array($values['captions'], $validCaptions, true)) {
            $values['captions'] = 'hover';
        }

        // Validate order value
        $validOrders = ['ordering', 'title', 'filename', 'date_taken', 'created', 'random'];

        if (!in_array($values['order'], $validOrders, true)) {
            $values['order'] = 'ordering';
        }

        // Validate image format
        $validFormats = ['jpg', 'webp', 'avif'];

        if (!isset($values['image_format']) || !in_array($values['image_format'], $validFormats, true)) {
            $values['image_format'] = 'jpg';
        }

        return $values;
    }
}


=== END OF FILE ===



--- FILE: site/src/View/Album/HtmlView.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\View\Album;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $state;
    public $params;

    public function display($tpl = null)
    {
        $this->item   = $this->get('Item');
        $this->state  = $this->get('State');
        $this->params = $this->state->get('params');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        if (empty($this->item)) {
            throw new \Exception('Album not found', 404);
        }

        // Password Check
        $app = \Joomla\CMS\Factory::getApplication();
        if (!empty($this->item->password)) {
            $session = $app->getSession();
            $authKey = sprintf(\ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY, $this->item->id);
            $authorized = $session->get($authKey, false);
            if (!$authorized) {
                // If the user hasn't authorized, change the template to password
                $this->setLayout('password');
                // Avoid rendering grid/masonry variables that we don't need
                return parent::display();
            }
        }

        return parent::display($tpl);
    }
}


=== END OF FILE ===



--- FILE: site/src/View/Album/JsonView.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\View\Album;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\JsonView as BaseJsonView;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

class JsonView extends BaseJsonView
{
    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $id = $app->input->getInt('id', 0);
        $cursor = $app->input->getInt('cursor', 0);
        
        $item = $this->get('Item');
        
        if (empty($item)) {
            echo json_encode(['error' => 'Album not found']);
            $app->close();
        }

        $menuParams = $app->getParams();
        $settings = SettingsResolver::resolve($item, $menuParams->toArray());
        
        $limit = (int) ($settings->step ?? 12);
        if ($limit < 1) $limit = 12;

        $model = \Joomla\CMS\MVC\Model\BaseDatabaseModel::getInstance('Album', 'ITServiceHarpstedt\\Component\\WowGallery\\Site\\Model\\');
        $images = $model ? $model->getImages($item, $settings, $cursor, $limit) : [];

        $html = \ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService::render($images, $settings, $item, true);

        // Calculate next cursor
        $lastId = 0;
        if (!empty($images)) {
            $lastImg = end($images);
            // $lastImg is a MediaViewModel, so we use getId()
            $lastId = $lastImg->getId();
        }

        echo json_encode([
            'success' => true,
            'html' => $html,
            'cursor' => $lastId,
            'hasMore' => count($images) === $limit
        ]);
        
        $app->close();
    }
}


=== END OF FILE ===



--- FILE: site/src/View/Albums/HtmlView.php ---

<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\View\Albums;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public $params;

    public function display($tpl = null)
    {
        $this->items      = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        $this->state      = $this->get('State');
        $this->params     = $this->state->get('params');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        return parent::display($tpl);
    }
}


=== END OF FILE ===



--- FILE: site/src/ViewModel/MediaViewModel.php ---

<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\ViewModel;

defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;

class MediaViewModel
{
	private object $image;
	private array $derivatives; // variant_type => derivative object
	private object $settings;
	private string $siteUrl;
	private bool $isProtected;

	public function __construct(object $image, array $derivatives, object $settings, bool $isProtected = false)
	{
		$this->image = $image;
		$this->derivatives = $derivatives;
		$this->settings = $settings;
		$this->siteUrl = Uri::root();
		$this->isProtected = $isProtected;
	}

	public function getId(): int
	{
		return (int) $this->image->id;
	}

	public function getAlbumId(): int
	{
		return (int) $this->image->album_id;
	}

	public function getFilename(): string
	{
		return $this->image->filename;
	}

	public function getTitle(): string
	{
		return $this->image->title ?: $this->image->filename;
	}

	public function getDescription(): string
	{
		return $this->image->description ?? '';
	}

	public function isVideo(): bool
	{
		return str_starts_with($this->image->mime_type ?? '', 'video/');
	}

	public function isImage(): bool
	{
		return str_starts_with($this->image->mime_type ?? '', 'image/');
	}

	public function getOriginalUrl(): string
	{
		// Original is usually in the folder_path, but MediaDerivativeResolver might inject the base path
		// For now we assume standard joomla media URL structure if not provided
		if (!empty($this->image->folder_path)) {
			return $this->siteUrl . ltrim($this->image->folder_path, '/') . '/' . $this->image->filename;
		}
		// Fallback for smart albums: we need the folder path of the album it belongs to
		return $this->siteUrl . 'index.php?option=com_wowgallery&task=album.original&id=' . $this->image->id;
	}

	public function getPreviewUrl(string $size = 'm', string $format = 'jpg'): string
	{
		if ($this->isVideo()) {
			$variantType = 'poster';
			$match = null;
			foreach ($this->derivatives as $vType => $deriv) {
				if ($vType === $variantType && $deriv->status === 'ready') {
					$match = $deriv;
					break;
				}
			}
			
			if ($match) {
				return $this->siteUrl . ltrim($match->file_path, '/');
			}

			return $this->siteUrl . 'media/com_wowgallery/images/video_placeholder.png';
		}

		$variantType = 'thumb_' . $size;
		
		// Look for format specific variant if format is not jpg
		$searchFormat = $format;
		
		// Filter available derivatives
		$match = null;
		foreach ($this->derivatives as $vType => $deriv) {
			if ($vType === $variantType && $deriv->format === $searchFormat && $deriv->status === 'ready') {
				$match = $deriv;
				break;
			}
		}

		// Fallback to jpg if specific format is missing
		if (!$match && $searchFormat !== 'jpg') {
			foreach ($this->derivatives as $vType => $deriv) {
				if ($vType === $variantType && $deriv->format === 'jpg' && $deriv->status === 'ready') {
					$match = $deriv;
					break;
				}
			}
		}

		if ($match) {
			if ($this->isProtected) {
				return $this->siteUrl . 'index.php?option=com_wowgallery&task=image.serve&album_id=' . $this->getAlbumId() . '&f=' . urlencode($this->getFilename()) . '&s=' . $size . '&ext=' . $searchFormat;
			}
			return $this->siteUrl . ltrim($match->file_path, '/');
		}

		// NO ON-THE-FLY GENERATION
		// If derivative doesn't exist, return a generic placeholder that signals "Generating..."
		return $this->siteUrl . 'media/com_wowgallery/images/generating_placeholder.png';
	}

	public function getSrcset(string $size = 'm', string $format = 'jpg'): string
	{
		if ($this->isVideo()) {
			return '';
		}

		$url = $this->getPreviewUrl($size, $format);
		
		// Simplistic srcset for now (1x, 2x). We could pull multiple derivatives (e.g. thumb_m and thumb_l for 2x).
		// For now we just return the 1x URL.
		return $url . ' 1x';
	}

	public function getWidth(): ?int
	{
		return $this->image->width;
	}

	public function getHeight(): ?int
	{
		return $this->image->height;
	}

	public function getAspectRatio(): float
	{
		$w = $this->getWidth() ?: 800;
		$h = $this->getHeight() ?: 600;
		return $w / $h;
	}

	public function getTags(): array
	{
		return isset($this->image->tags) ? explode(',', $this->image->tags) : [];
	}

	public function getTagsString(): string
	{
		return implode(',', $this->getTags());
	}
}


=== END OF FILE ===



--- FILE: site/tmpl/album/default.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->registerStyle('com_wowgallery.frontend', 'media/com_wowgallery/css/wowgallery.css', [], [], ['hash' => true]);
$wa->useStyle('com_wowgallery.frontend');

$wa->registerScript('com_wowgallery.frontend', 'media/com_wowgallery/js/wowgallery.js', [], ['defer' => true], ['hash' => true]);
$wa->useScript('com_wowgallery.frontend');

$wa->registerScript('com_wowgallery.filter', 'media/com_wowgallery/js/wowgallery-filter.js', [], ['defer' => true], ['hash' => true]);
$wa->useScript('com_wowgallery.filter');

if (empty($this->item)) {
    echo '<div class="alert alert-warning">' . Text::_('COM_WOWGALLERY_ALBUM_NOT_FOUND') . '</div>';
    return;
}

$app = Factory::getApplication();
$menuParams = $app->getParams();

echo '<div class="item-page wowgallery-album-view">';

// Album Header (Template-kompatibel für Astroid, Helix etc.)
echo '<div class="page-header">';

// 1. Hauptüberschrift (Album Titel oder Menü-Titel)
$pageHeading = $menuParams->get('show_page_heading', 0) ? $menuParams->get('page_heading') : $this->item->title;
if (!empty($pageHeading)) {
    echo '<h1 class="page-title">' . $pageHeading . '</h1>';
}

// 2. Weitere Überschrift (Sub-Title)
if (!empty($this->item->sub_title)) {
    echo '<h2 class="subtitle h4 text-muted mt-2">' . $this->item->sub_title . '</h2>';
}

echo '</div>'; // End page-header

// 3. Beschreibungstext (Lead)
if (!empty($this->item->description)) {
    echo '<div class="album-description lead mb-4">';
    /**
     * SICHERHEITSHINWEIS: $this->item->description enthält HTML, das durch
     * Joomlas safehtml-Filter beim Speichern bereinigt wurde (XSS-Schutz).
     * Diesen Wert NIEMALS ungefiltert in JSON, JS-Strings, Attribute oder
     * JSON-LD einbetten — dafür strip_tags() + htmlspecialchars() verwenden.
     *
     * @see RenderService::generateJsonLd() für korrektes Escaping-Beispiel
     */
    echo $this->item->description;
    echo '</div>';
}

try {
    // 1. Resolve settings (combine global, album, and menu item params)
    $resolverParams = $menuParams->toArray();
    $settings = SettingsResolver::resolve($this->item, $resolverParams);

    // 2. Fetch images for this album
    // The view should theoretically get the model, but since we are in a layout, we can do this:
    $model = \Joomla\CMS\MVC\Model\BaseDatabaseModel::getInstance('Album', 'ITServiceHarpstedt\\Component\\WowGallery\\Site\\Model\\');
    if ($model) {
        $images = $model->getImages($this->item, $settings);
    } else {
        $images = [];
    }

    // 3. Render the gallery
    echo RenderService::render($images, $settings, $this->item);

} catch (\Exception $e) {
    echo '<div class="alert alert-danger">' . Text::sprintf('COM_WOWGALLERY_ERROR_LOADING', $this->escape($e->getMessage())) . '</div>';
}

echo '</div>';


=== END OF FILE ===



--- FILE: site/tmpl/album/default.xml ---

<?xml version="1.0" encoding="utf-8"?>
<metadata>
    <layout title="WowGallery Einzelnes Album">
        <message><![CDATA[Zeigt die Bilder eines ausgewählten Albums an.]]></message>
    </layout>
    <fields name="params">
        <fieldset name="request" label="Album Auswahl">
            <field name="album_id" type="sql" required="true" label="Album auswählen" description="Wähle das Album aus, das angezeigt werden soll." query="SELECT id AS value, title AS text FROM #__wowgallery_albums WHERE published = 1 ORDER BY title ASC" key_field="value" value_field="text" />
        </fieldset>
    </fields>
</metadata>


=== END OF FILE ===



--- FILE: site/tmpl/album/password.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.core');
HTMLHelper::_('formbehavior.chosen', 'select');

$app = \Joomla\CMS\Factory::getApplication();
$itemid = $app->getInput()->getInt('Itemid', 0);
?>
<div class="wowgallery-album-password">
    <h2><?php echo htmlspecialchars($this->item->title, ENT_QUOTES, 'UTF-8'); ?></h2>
    <?php if (!empty($this->item->sub_title)): ?>
        <p class="lead"><?php echo htmlspecialchars($this->item->sub_title, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <div class="card mt-4 mb-4">
        <div class="card-body">
            <h5 class="card-title"><?php echo Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED'); ?></h5>
            <p class="card-text"><?php echo Text::_('COM_WOWGALLERY_PASSWORD_DESC'); ?></p>

            <form action="<?php echo Route::_('index.php?option=com_wowgallery&task=album.checkPassword'); ?>" method="post" class="form-validate form-inline">
                <div class="input-group mb-3">
                    <input type="password" name="album_password" class="form-control" placeholder="<?php echo Text::_('COM_WOWGALLERY_ENTER_PASSWORD'); ?>" required>
                    <button class="btn btn-primary" type="submit"><?php echo Text::_('COM_WOWGALLERY_SUBMIT'); ?></button>
                </div>
                <input type="hidden" name="id" value="<?php echo (int) $this->item->id; ?>">
                <input type="hidden" name="Itemid" value="<?php echo $itemid; ?>">
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
        </div>
    </div>
</div>


=== END OF FILE ===



--- FILE: site/tmpl/albums/default.php ---

<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

HTMLHelper::_('stylesheet', 'com_wowgallery/wowgallery.min.css', ['version' => 'auto', 'relative' => true]);

$columns = $this->params->get('overview_columns', 3);
$colClass = 'col-md-12 col-lg-' . max(1, floor(12 / $columns));
?>
<div class="item-page wowgallery-overview">
    <?php if ($this->params->get('show_page_heading')) : ?>
        <div class="page-header">
            <h1 class="page-title"><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($this->items as $item) : ?>
            <div class="<?php echo $colClass; ?>">
                <div class="card h-100 shadow-sm border-0 wowgallery-album-card" style="transition: transform 0.2s;">
                    <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=album&id=' . (int) $item->id); ?>" class="text-decoration-none">
                        <?php 
                        $coverSrc = $item->cover_image;
                        
                        // F-031: Security / XSS Prevention for cover images using a whitelist
                        if (!empty($coverSrc)) {
                            $lowerSrc = strtolower(trim($coverSrc));
                            $isSafe = false;
                            
                            if (str_starts_with($lowerSrc, 'http://') || str_starts_with($lowerSrc, 'https://')) {
                                $isSafe = true;
                            } elseif (str_starts_with($lowerSrc, 'media/') || str_starts_with($lowerSrc, 'images/') || str_starts_with($lowerSrc, '/media/') || str_starts_with($lowerSrc, '/images/')) {
                                $isSafe = true;
                            } elseif (strpos($coverSrc, '/') === false) {
                                // Just a filename, which is combined with folder_path later
                                $isSafe = true;
                            }
                            
                            if (!$isSafe) {
                                $coverSrc = '';
                            }
                        }

                        if (!empty($coverSrc)) {
                            if (strpos($coverSrc, '/') === false && !empty($item->folder_path)) {
                                $coverSrc = \Joomla\CMS\Uri\Uri::root() . $item->folder_path . '/' . $coverSrc;
                            } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                                $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                            }
                        } else {
                            $noCoverText = rawurlencode(Text::_('COM_WOWGALLERY_NO_COVER'));
                            $coverSrc = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect width='100%25' height='100%25' fill='%23f8f9fa'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='16px' fill='%236c757d'%3E{$noCoverText}%3C/text%3E%3C/svg%3E";
                        }
                        ?>
                        <img src="<?php echo $this->escape($coverSrc); ?>" class="card-img-top" alt="<?php echo $this->escape($item->title); ?>" style="height: 250px; object-fit: cover;">
                        
                        <div class="card-body bg-light">
                            <h5 class="card-title text-dark mb-1"><?php echo $this->escape($item->title); ?></h5>
                            <?php if ($this->params->get('show_image_count', 1)) : ?>
                                <p class="card-text text-muted small mb-0">
                                    <?php echo Text::sprintf('COM_WOWGALLERY_IMAGE_COUNT_LABEL', (int) $item->image_count); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.wowgallery-album-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>


=== END OF FILE ===



--- FILE: site/tmpl/albums/default.xml ---

<?xml version="1.0" encoding="utf-8"?>
<metadata>
    <layout title="WowGallery Alben-Übersicht">
        <message><![CDATA[Zeigt eine elegante Grid-Übersicht von Alben an.]]></message>
    </layout>
    <fields name="params">
        <fieldset name="request" label="Alben Filter">
            <field name="filter_parent_id" type="sql" label="Nur Unteralben von..." description="Zeigt nur die Alben an, die diesem Eltern-Album untergeordnet sind." query="SELECT id AS value, title AS text FROM #__wowgallery_albums WHERE published = 1 ORDER BY title ASC" key_field="value" value_field="text">
                <option value="">- Alle anzeigen -</option>
            </field>
            <field name="filter_album_ids" type="sql" multiple="true" label="Bestimmte Alben auswählen" description="Wähle manuell bestimmte Alben aus, die in der Übersicht angezeigt werden sollen. Leer lassen für alle." query="SELECT id AS value, title AS text FROM #__wowgallery_albums WHERE published = 1 ORDER BY title ASC" key_field="value" value_field="text" />
        </fieldset>
        <fieldset name="basic" label="Darstellung">
            <field name="overview_columns" type="list" label="Spalten auf Desktop" default="3">
                <option value="1">1 Spalte</option>
                <option value="2">2 Spalten</option>
                <option value="3">3 Spalten</option>
                <option value="4">4 Spalten</option>
                <option value="6">6 Spalten</option>
            </field>
            <field name="show_image_count" type="radio" label="Bildanzahl anzeigen" default="1" class="btn-group btn-group-yesno">
                <option value="1">JYES</option>
                <option value="0">JNO</option>
            </field>
        </fieldset>
    </fields>
</metadata>


=== END OF FILE ===



--- FILE: site/tmpl/layouts/grid.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

/**
 * Grid layout template for WowGallery.
 *
 * CSS Grid with configurable columns and square thumbnails (object-fit: cover).
 * Hover effect: slight scale + box shadow.
 *
 * @var   array   $images     Array of image objects.
 * @var   object  $settings   Resolved gallery settings.
 * @var   object  $album      Album object (may be null).
 * @var   string  $galleryId  Unique gallery DOM ID.
 * @var   string  $baseUrl    Site base URL (relative).
 */

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;

$images      = $data['images'] ?? [];
$settings    = $data['settings'] ?? null;
$album       = $data['album'] ?? null;
$galleryId   = $data['galleryId'] ?? '';
$baseUrl     = $data['baseUrl'] ?? '';
$inlineStyle = $data['inlineStyle'] ?? '';

$captionMode = $settings->captions ?? 'hover';
$lightbox    = !empty($settings->lightbox);
$download    = !empty($settings->download);
$columns     = max(1, (int) ($settings->columns ?? 3));
$size        = $settings->size ?? 'm';
$limit       = (int) ($settings->limit ?? 0);
$step        = (int) ($settings->step ?? 12);
$pagination  = $settings->pagination ?? 'none';
$totalImages = count($images);

$onlyItems   = $data['onlyItems'] ?? false;

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-grid"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="grid"
     data-wowgallery-columns="<?php echo $columns; ?>"
     data-wowgallery-lightbox="<?php echo $lightbox ? '1' : '0'; ?>"
     data-wowgallery-effect="<?php echo htmlspecialchars($settings->lightbox_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-duration="<?php echo (int)($settings->lightbox_duration ?? 333); ?>"
     data-wowgallery-captions="<?php echo htmlspecialchars($captionMode, ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-download="<?php echo $download ? '1' : '0'; ?>"
     data-wowgallery-share="<?php echo !empty($settings->social_share) ? '1' : '0'; ?>"
     data-wowgallery-keyboard="<?php echo !empty($settings->keyboard) ? '1' : '0'; ?>"
     data-wowgallery-limit="<?php echo $limit; ?>"
     data-wowgallery-pagination="<?php echo htmlspecialchars($settings->pagination ?? 'none', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? 'Bildergalerie', ENT_QUOTES, 'UTF-8'); ?>">

    <div class="wg-filter-bar-container"></div>
    <div class="wowgallery-items wowgallery-grid-items">
<?php endif; ?>
        <?php foreach ($images as $index => $image) :
            if ($limit > 0 && $index >= $limit) break;
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('grid', $columns);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $dimsAttr    = ($width > 0 && $height > 0) ? ' width="' . $width . '" height="' . $height . '"' : '';
            $hidden      = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo      = str_starts_with($image->mime_type ?? '', 'video/');
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="wowgallery-item wowgallery-item-grid<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
                data-wowgallery-index="<?php echo $index; ?>"
                data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
                <?php echo $hidden; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link wowgallery-link-grid"
               aria-label="<?php echo htmlspecialchars($altText, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="wowgallery-thumb-wrapper wowgallery-hover-<?php echo htmlspecialchars($settings->hover_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo RenderService::renderMediaHtml($image, $album, $settings, $supportsAvif, $sizesAttr, $baseUrl . '/'); ?>

                    <?php if ($captionMode === 'hover' && ($title || $desc)) : ?>
                    <div class="wowgallery-caption wowgallery-caption-overlay">
                        <?php if ($title) : ?>
                        <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                        <?php if ($desc) : ?>
                        <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </a>

            <?php if ($captionMode === 'below' && ($title || $desc)) : ?>
            <figcaption class="wowgallery-caption wowgallery-caption-below">
                <?php if ($title) : ?>
                <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($desc) : ?>
                <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
<?php if (!$onlyItems): ?>
    </div>

    <?php
        $renderedCount = ($limit > 0) ? min(count($images), $limit) : count($images);
        if ($pagination !== 'none' && $step > 0 && $renderedCount >= $step) :
    ?>
    <div class="wowgallery-loadmore">
        <button type="button"
                class="wowgallery-loadmore-btn"
                data-wowgallery-loadmore="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                data-wowgallery-step="<?php echo $step; ?>">
            Mehr laden
        </button>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: site/tmpl/layouts/justified.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

/**
 * Justified layout template for WowGallery.
 *
 * Images fill rows edge-to-edge with equal row heights.
 * Relies on JavaScript (wowgallery.js) for final row height calculation.
 *
 * @var   array   $images     Array of image objects.
 * @var   object  $settings   Resolved gallery settings.
 * @var   object  $album      Album object (may be null).
 * @var   string  $galleryId  Unique gallery DOM ID.
 * @var   string  $baseUrl    Site base URL (relative).
 */

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;

$images      = $data['images'] ?? [];
$settings    = $data['settings'] ?? null;
$album       = $data['album'] ?? null;
$galleryId   = $data['galleryId'] ?? '';
$baseUrl     = $data['baseUrl'] ?? '';
$inlineStyle = $data['inlineStyle'] ?? '';

$captionMode = $settings->captions ?? 'hover';
$lightbox    = !empty($settings->lightbox);
$download    = !empty($settings->download);
$size        = $settings->size ?? 'm';
$limit       = (int) ($settings->limit ?? 0);
$step        = (int) ($settings->step ?? 12);
$pagination  = $settings->pagination ?? 'none';
$totalImages = count($images);

$rowHeightScale = (int) ($settings->row_height ?? 3);
$onlyItems   = $data['onlyItems'] ?? false;

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-justified"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="justified"
     data-wowgallery-lightbox="<?php echo $lightbox ? '1' : '0'; ?>"
     data-wowgallery-effect="<?php echo htmlspecialchars($settings->lightbox_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-duration="<?php echo (int)($settings->lightbox_duration ?? 333); ?>"
     data-wowgallery-captions="<?php echo htmlspecialchars($captionMode, ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-download="<?php echo $download ? '1' : '0'; ?>"
     data-wowgallery-share="<?php echo !empty($settings->social_share) ? '1' : '0'; ?>"
     data-wowgallery-keyboard="<?php echo !empty($settings->keyboard) ? '1' : '0'; ?>"
     data-wowgallery-limit="<?php echo $limit; ?>"
     data-wowgallery-pagination="<?php echo htmlspecialchars($settings->pagination ?? 'none', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-row-height="<?php echo (int)($settings->row_height ?? 280); ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? 'Bildergalerie', ENT_QUOTES, 'UTF-8'); ?>">

    <div class="wg-filter-bar-container"></div>
    <div class="wowgallery-items wowgallery-justified-items">
<?php endif; ?>
        <?php foreach ($images as $index => $image) :
            if ($limit > 0 && $index >= $limit) break;
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('justified', 3);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $dimsAttr    = ($width > 0 && $height > 0) ? ' width="' . $width . '" height="' . $height . '"' : '';
            
            $ratio  = ($height > 0) ? round($width / $height, 4) : 1.5;
            $hidden = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo      = str_starts_with($image->mime_type ?? '', 'video/');
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="wowgallery-item wowgallery-item-justified<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
                style="--wowgallery-ratio: <?php echo round($ratio, 4); ?>;<?php if ($pagination !== 'none' && $step > 0 && $index >= $step) echo ' display:none;'; ?>"
                data-wowgallery-index="<?php echo $index; ?>"
                data-wowgallery-ratio="<?php echo round($ratio, 4); ?>"
                data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
                <?php if ($pagination !== 'none' && $step > 0 && $index >= $step) echo ' data-wowgallery-hidden="1"'; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link"
               aria-label="<?php echo htmlspecialchars($altText, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="wowgallery-thumb-wrapper wowgallery-hover-<?php echo htmlspecialchars($settings->hover_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo RenderService::renderMediaHtml($image, $album, $settings, $supportsAvif, $sizesAttr, $baseUrl . '/'); ?>
                </div>

                <?php if ($captionMode === 'hover' && ($title || $desc)) : ?>
                <div class="wowgallery-caption wowgallery-caption-overlay">
                    <?php if ($title) : ?>
                    <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($desc) : ?>
                    <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </a>

            <?php if ($captionMode === 'below' && ($title || $desc)) : ?>
            <figcaption class="wowgallery-caption wowgallery-caption-below">
                <?php if ($title) : ?>
                <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($desc) : ?>
                <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
<?php if (!$onlyItems): ?>
    </div>

    <?php
        $renderedCount = ($limit > 0) ? min(count($images), $limit) : count($images);
        if ($pagination !== 'none' && $step > 0 && $renderedCount >= $step) :
    ?>
    <div class="wowgallery-loadmore">
        <button type="button"
                class="wowgallery-loadmore-btn"
                data-wowgallery-loadmore="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                data-wowgallery-step="<?php echo $step; ?>">
            Mehr laden
        </button>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: site/tmpl/layouts/masonry.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

/**
 * Masonry layout template for WowGallery.
 *
 * CSS columns-based masonry with natural aspect ratios preserved.
 * Hover effect: scale + shadow (similar to grid).
 *
 * @var   array   $images     Array of image objects.
 * @var   object  $settings   Resolved gallery settings.
 * @var   object  $album      Album object (may be null).
 * @var   string  $galleryId  Unique gallery DOM ID.
 * @var   string  $baseUrl    Site base URL (relative).
 */

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;

$images      = $data['images'] ?? [];
$settings    = $data['settings'] ?? null;
$album       = $data['album'] ?? null;
$galleryId   = $data['galleryId'] ?? '';
$baseUrl     = $data['baseUrl'] ?? '';
$inlineStyle = $data['inlineStyle'] ?? '';

$captionMode = $settings->captions ?? 'hover';
$lightbox    = !empty($settings->lightbox);
$download    = !empty($settings->download);
$columns     = max(1, (int) ($settings->columns ?? 3));
$size        = $settings->size ?? 'm';
$limit       = (int) ($settings->limit ?? 0);
$step        = (int) ($settings->step ?? 12);
$pagination  = $settings->pagination ?? 'none';
$totalImages = count($images);

$onlyItems   = $data['onlyItems'] ?? false;

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-masonry"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="masonry"
     data-wowgallery-columns="<?php echo $columns; ?>"
     data-wowgallery-lightbox="<?php echo $lightbox ? '1' : '0'; ?>"
     data-wowgallery-effect="<?php echo htmlspecialchars($settings->lightbox_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-duration="<?php echo (int)($settings->lightbox_duration ?? 333); ?>"
     data-wowgallery-captions="<?php echo htmlspecialchars($captionMode, ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-download="<?php echo $download ? '1' : '0'; ?>"
     data-wowgallery-share="<?php echo !empty($settings->social_share) ? '1' : '0'; ?>"
     data-wowgallery-keyboard="<?php echo !empty($settings->keyboard) ? '1' : '0'; ?>"
     data-wowgallery-limit="<?php echo $limit; ?>"
     data-wowgallery-pagination="<?php echo htmlspecialchars($settings->pagination ?? 'none', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? 'Bildergalerie', ENT_QUOTES, 'UTF-8'); ?>">

    <div class="wg-filter-bar-container"></div>
    <div class="wowgallery-items wowgallery-masonry-items">
<?php endif; ?>
        <?php foreach ($images as $index => $image) :
            if ($limit > 0 && $index >= $limit) break;
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('masonry', $columns);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $dimsAttr    = ($width > 0 && $height > 0) ? ' width="' . $width . '" height="' . $height . '"' : '';
            $hidden      = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo      = str_starts_with($image->mime_type ?? '', 'video/');
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="wowgallery-item wowgallery-item-masonry<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
                data-wowgallery-index="<?php echo $index; ?>"
                data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
                <?php echo $hidden; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link"
               aria-label="<?php echo htmlspecialchars($altText, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="wowgallery-thumb-wrapper wowgallery-hover-<?php echo htmlspecialchars($settings->hover_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo RenderService::renderMediaHtml($image, $album, $settings, $supportsAvif, $sizesAttr, $baseUrl . '/'); ?>

                    <?php if ($captionMode === 'hover' && ($title || $desc)) : ?>
                    <div class="wowgallery-caption wowgallery-caption-overlay">
                        <?php if ($title) : ?>
                        <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                        <?php if ($desc) : ?>
                        <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </a>

            <?php if ($captionMode === 'below' && ($title || $desc)) : ?>
            <figcaption class="wowgallery-caption wowgallery-caption-below">
                <?php if ($title) : ?>
                <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($desc) : ?>
                <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
<?php if (!$onlyItems): ?>
    </div>

    <?php
        $renderedCount = ($limit > 0) ? min(count($images), $limit) : count($images);
        if ($pagination !== 'none' && $step > 0 && $renderedCount >= $step) :
    ?>
    <div class="wowgallery-loadmore">
        <button type="button"
                class="wowgallery-loadmore-btn"
                data-wowgallery-loadmore="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                data-wowgallery-step="<?php echo $step; ?>">
            Mehr laden
        </button>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: site/tmpl/layouts/slider.php ---

<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

/**
 * Slider layout template for WowGallery.
 *
 * Horizontal scroll container with CSS scroll-snap, touch-swipe support,
 * navigation arrows, and dot indicators.
 *
 * @var   array   $images     Array of image objects.
 * @var   object  $settings   Resolved gallery settings.
 * @var   object  $album      Album object (may be null).
 * @var   string  $galleryId  Unique gallery DOM ID.
 * @var   string  $baseUrl    Site base URL (relative).
 */

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;

$images      = $data['images'] ?? [];
$settings    = $data['settings'] ?? null;
$album       = $data['album'] ?? null;
$galleryId   = $data['galleryId'] ?? '';
$baseUrl     = $data['baseUrl'] ?? '';
$inlineStyle = $data['inlineStyle'] ?? '';

$captionMode = $settings->captions ?? 'hover';
$lightbox    = !empty($settings->lightbox);
$download    = !empty($settings->download);
$size        = $settings->size ?? 'm';
$totalImages = count($images);

?>
$onlyItems   = $data['onlyItems'] ?? false;
$autoplay    = !empty($settings->autoplay);

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-slider"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="slider"
     data-wowgallery-total="<?php echo $totalImages; ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? 'Bildergalerie', ENT_QUOTES, 'UTF-8'); ?>"
     aria-roledescription="Karussell">

    <!-- Navigation arrow: previous -->
    <button type="button"
            class="wowgallery-slider-nav wowgallery-slider-prev"
            data-wowgallery-slider-prev="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="Vorheriges Bild"
            aria-controls="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track">
        <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </button>

    <!-- Scroll track -->
    <div class="wowgallery-slider-track"
         id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track"
         role="group"
         aria-label="Bildergalerie-Slides"
         tabindex="0">
<?php endif; ?>

        <?php foreach ($images as $index => $image) :
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('slider', 1);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $hidden      = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo     = $image->isVideo();
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="swiper-slide wowgallery-item wowgallery-item-slider<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
             data-wowgallery-index="<?php echo $index; ?>"
             data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
             role="group"
             aria-roledescription="Slide"
             aria-label="Bild <?php echo ($index + 1); ?> von <?php echo $totalImages; ?>"<?php echo $hidden; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link wowgallery-link-slider"
               aria-label="<?php echo htmlspecialchars($altText, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="wowgallery-thumb-wrapper wowgallery-hover-<?php echo htmlspecialchars($settings->hover_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo RenderService::renderMediaHtml($image, $album, $settings, $supportsAvif, $sizesAttr, $baseUrl . '/'); ?>
                </div>

                <?php if ($captionMode === 'hover' && ($title || $desc)) : ?>
                <div class="wowgallery-caption wowgallery-caption-overlay">
                    <?php if ($title) : ?>
                    <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($desc) : ?>
                    <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </a>

            <?php if ($captionMode === 'below' && ($title || $desc)) : ?>
            <figcaption class="wowgallery-caption wowgallery-caption-below">
                <?php if ($title) : ?>
                <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($desc) : ?>
                <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
<?php if (!$onlyItems): ?>
    </div>

    <!-- Navigation arrow: next -->
    <button type="button"
            class="wowgallery-slider-nav wowgallery-slider-next"
            data-wowgallery-slider-next="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="Nächstes Bild"
            aria-controls="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track">
        <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </button>

    <!-- Dot indicators -->
    <?php if ($totalImages > 1) : ?>
    <div class="wowgallery-slider-dots" role="tablist" aria-label="Slide-Navigation">
        <?php for ($i = 0; $i < $totalImages; $i++) : ?>
        <button type="button"
                class="wowgallery-slider-dot<?php echo $i === 0 ? ' is-active' : ''; ?>"
                data-wowgallery-slider-dot="<?php echo $i; ?>"
                data-wowgallery-gallery="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                role="tab"
                aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                aria-label="Slide <?php echo ($i + 1); ?>">
            <span class="wowgallery-sr-only">Slide <?php echo ($i + 1); ?></span>
        </button>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>


=== END OF FILE ===



--- FILE: wowgallery.xml ---

<?xml version="1.0" encoding="utf-8"?>
<extension type="component" method="upgrade">
	<name>COM_WOWGALLERY</name>
	<element>com_wowgallery</element>
	<creationDate>June 2026</creationDate>
	<author>Patrick Manneck, IT-Service-Harpstedt</author>
	<copyright>Patrick Manneck, IT-Service-Harpstedt, Celler Ring 5, 27243 Harpstedt, Deutschland</copyright>
	<license>GNU General Public License version 3 or later</license>
	<version>1.0.0</version>
	<description>COM_WOWGALLERY_XML_DESCRIPTION</description>
	<namespace path="src">ITServiceHarpstedt\Component\WowGallery</namespace>
	<scriptfile>script.php</scriptfile>

	<install>
		<sql>
			<file driver="mysql" charset="utf8">sql/install.mysql.utf8.sql</file>
		</sql>
	</install>

	<uninstall>
		<sql>
			<file driver="mysql" charset="utf8">sql/uninstall.mysql.utf8.sql</file>
		</sql>
	</uninstall>



	<media folder="media" destination="com_wowgallery">
		<filename>joomla.asset.json</filename>
		<folder>cache</folder>
		<folder>css</folder>
		<folder>fonts</folder>
		<folder>js</folder>
		<folder>photoswipe</folder>
	</media>

	<files folder="site">
		<file>index.html</file>
		<folder>src</folder>
		<folder>tmpl</folder>
	</files>

	<administration>
		<menu link="index.php-option=com_wowgallery" img="class:images">WowGallery</menu>
		<submenu>
			<menu link="option=com_wowgallery&amp;view=dashboard">Dashboard</menu>
			<menu link="option=com_wowgallery&amp;view=albums">Alben</menu>
			<menu link="option=com_wowgallery&amp;view=images">Bilder</menu>
			<menu link="option=com_wowgallery&amp;view=tags">Tags</menu>
		</submenu>

		<files folder="admin">
			<file>index.html</file>
			<filename>access.xml</filename>
			<filename>config.xml</filename>
			<folder>forms</folder>
			<folder>language</folder>
			<folder>services</folder>
			<folder>sql</folder>
			<folder>src</folder>
			<folder>tmpl</folder>
		</files>
		<languages folder="admin/language">
			<language tag="de-DE">de-DE/com_wowgallery.ini</language>
			<language tag="de-DE">de-DE/com_wowgallery.sys.ini</language>
			<language tag="en-GB">en-GB/en-GB.com_wowgallery.ini</language>
			<language tag="en-GB">en-GB/en-GB.com_wowgallery.sys.ini</language>
			<language tag="es-ES">es-ES/es-ES.com_wowgallery.ini</language>
			<language tag="es-ES">es-ES/es-ES.com_wowgallery.sys.ini</language>
			<language tag="fr-FR">fr-FR/fr-FR.com_wowgallery.ini</language>
			<language tag="fr-FR">fr-FR/fr-FR.com_wowgallery.sys.ini</language>
			<language tag="it-IT">it-IT/it-IT.com_wowgallery.ini</language>
			<language tag="it-IT">it-IT/it-IT.com_wowgallery.sys.ini</language>
			<language tag="nl-NL">nl-NL/nl-NL.com_wowgallery.ini</language>
			<language tag="nl-NL">nl-NL/nl-NL.com_wowgallery.sys.ini</language>
			<language tag="pt-BR">pt-BR/pt-BR.com_wowgallery.ini</language>
			<language tag="pt-BR">pt-BR/pt-BR.com_wowgallery.sys.ini</language>
		</languages>
	</administration>
</extension>


=== END OF FILE ===

