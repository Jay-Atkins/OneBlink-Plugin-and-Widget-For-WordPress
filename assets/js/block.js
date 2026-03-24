(function (wp) {
  if (!wp || !wp.blocks || !wp.element || !wp.components || !wp.i18n) {
    return;
  }

  var blocks = wp.blocks;
  var element = wp.element;
  var components = wp.components;
  var i18n = wp.i18n;
  var blockEditor = wp.blockEditor || wp.editor || {};
  var serverSideRender = wp.serverSideRender || null;

  var el = element.createElement;
  var Fragment = element.Fragment;
  var useEffect = element.useEffect;
  var useMemo = element.useMemo;
  var useRef = element.useRef;
  var useState = element.useState;

  var __ = i18n.__;
  var InspectorControls = blockEditor.InspectorControls;
  var useBlockProps = blockEditor.useBlockProps;
  var PanelBody = components.PanelBody;
  var SelectControl = components.SelectControl;
  var TextControl = components.TextControl;
  var TextareaControl = components.TextareaControl;
  var RangeControl = components.RangeControl;
  var Notice = components.Notice;
  var Spinner = components.Spinner;
  var Placeholder = components.Placeholder;

  var data = window.OneBlinkFormsBlockData || {};
  var fonts = data.fonts || {};
  var defaults = data.defaults || {};
  var forms = data.forms || [];
  var formsById = data.formsById || {};
  var cdnUrl = data.cdnUrl || '';
  var iconUrl = data.iconUrl || '';

  function getBlockIcon() {
    if (iconUrl) {
      return el('img', { src: iconUrl, alt: 'OneBlink', style: { width: 24, height: 24, objectFit: 'contain' } });
    }
    return 'feedback';
  }

  function getBlockProps(extraClassName) {
    if (typeof useBlockProps === 'function') {
      return useBlockProps({ className: extraClassName || '' });
    }
    return { className: extraClassName || '' };
  }

  function cloneObject(obj) {
    return JSON.parse(JSON.stringify(obj || {}));
  }

  function getFormOptions() {
    var options = [{ label: __('Select a saved OneBlink form', 'oneblink-forms'), value: 0 }];
    forms.forEach(function (form) {
      options.push({ label: form.label, value: form.value });
    });
    return options;
  }

  function getFontOptions() {
    var options = [{ label: __('Use saved form setting', 'oneblink-forms'), value: '' }];
    Object.keys(fonts).forEach(function (key) {
      options.push({ label: fonts[key], value: key });
    });
    return options;
  }

  function parseNumber(value, fallback) {
    var parsed = parseFloat(value);
    if (isNaN(parsed)) {
      parsed = parseFloat(fallback);
    }
    return isNaN(parsed) ? 0 : parsed;
  }

  function getSelectedFormRecord(selectedFormId) {
    var id = String(parseInt(selectedFormId, 10) || 0);
    return formsById[id] || null;
  }

  function getMergedMeta(attributes) {
    var selectedRecord = getSelectedFormRecord(attributes.selectedFormId);
    var meta = cloneObject(defaults);
    var selectedMeta = selectedRecord && selectedRecord.meta ? selectedRecord.meta : {};
    var key;

    for (key in selectedMeta) {
      if (Object.prototype.hasOwnProperty.call(selectedMeta, key) && selectedMeta[key] !== '' && selectedMeta[key] !== null && selectedMeta[key] !== undefined) {
        meta[key] = selectedMeta[key];
      }
    }

    if (attributes.formsAppId) {
      meta.forms_app_id = attributes.formsAppId;
    }
    if (attributes.submissionRedirectUrl) {
      meta.submission_redirect_url = attributes.submissionRedirectUrl;
    }
    if (attributes.cancelRedirectUrl) {
      meta.cancel_redirect_url = attributes.cancelRedirectUrl;
    }
    if (attributes.paymentReceiptUrl) {
      meta.payment_receipt_url = attributes.paymentReceiptUrl;
    }
    if (attributes.paymentFormUrl) {
      meta.payment_form_url = attributes.paymentFormUrl;
    }
    if (attributes.calendarBookingFormUrl) {
      meta.calendar_booking_form_url = attributes.calendarBookingFormUrl;
    }
    if (attributes.calendarBookingRescheduleFormUrl) {
      meta.calendar_booking_reschedule_form_url = attributes.calendarBookingRescheduleFormUrl;
    }
    if (attributes.calendarBookingCancelFormUrl) {
      meta.calendar_booking_cancel_form_url = attributes.calendarBookingCancelFormUrl;
    }
    if (attributes.externalId) {
      meta.external_id = attributes.externalId;
    }
    if (attributes.preFillData) {
      meta.pre_fill_data = attributes.preFillData;
    }
    if (attributes.token) {
      meta.token = attributes.token;
    }
    if (attributes.fontFamily) {
      meta.font_family = attributes.fontFamily;
    }
    if (attributes.heading1Size) {
      meta.heading_1_size = attributes.heading1Size;
    }
    if (attributes.heading2Size) {
      meta.heading_2_size = attributes.heading2Size;
    }
    if (attributes.heading3Size) {
      meta.heading_3_size = attributes.heading3Size;
    }
    if (attributes.heading4Size) {
      meta.heading_4_size = attributes.heading4Size;
    }
    if (attributes.labelSize) {
      meta.label_size = attributes.labelSize;
    }
    if (attributes.inputRadius) {
      meta.input_radius = attributes.inputRadius;
    }

    return meta;
  }

  function buildRenderConfig(meta, selector) {
    var config = {
      selector: selector,
      formId: parseInt(meta.form_id, 10) || 0
    };

    if (meta.forms_app_id) {
      config.formsAppId = parseInt(meta.forms_app_id, 10) || 0;
    }
    if (meta.submission_redirect_url) {
      config.submissionRedirectUrl = meta.submission_redirect_url;
    }
    if (meta.cancel_redirect_url) {
      config.cancelRedirectUrl = meta.cancel_redirect_url;
    }
    if (meta.payment_receipt_url) {
      config.paymentReceiptUrl = meta.payment_receipt_url;
    }
    if (meta.payment_form_url) {
      config.paymentFormUrl = meta.payment_form_url;
    }
    if (meta.calendar_booking_form_url) {
      config.calendarBookingFormUrl = meta.calendar_booking_form_url;
    }
    if (meta.calendar_booking_reschedule_form_url) {
      config.calendarBookingRescheduleFormUrl = meta.calendar_booking_reschedule_form_url;
    }
    if (meta.calendar_booking_cancel_form_url) {
      config.calendarBookingCancelFormUrl = meta.calendar_booking_cancel_form_url;
    }
    if (meta.external_id) {
      config.externalId = meta.external_id;
    }
    if (meta.token) {
      config.token = meta.token;
    }
    if (meta.pre_fill_data) {
      try {
        config.preFillData = JSON.parse(meta.pre_fill_data);
      } catch (error) {
        // Ignore invalid JSON in preview.
      }
    }

    return config;
  }

  function ensureStylesheet(id, href) {
    var doc = window.document;
    if (!doc.getElementById(id)) {
      var link = doc.createElement('link');
      link.id = id;
      link.rel = 'stylesheet';
      link.href = href;
      doc.head.appendChild(link);
    }
  }

  function ensureFont(fontFamily) {
    if (!fontFamily) {
      return;
    }
    var fontId = 'oneblink-font-' + String(fontFamily).replace(/[^a-zA-Z0-9_-]/g, '-').toLowerCase();
    ensureStylesheet(fontId, 'https://fonts.googleapis.com/css2?family=' + encodeURIComponent(String(fontFamily).replace(/\s+/g, '+')) + ':wght@400;500;600;700&display=swap');
  }

  function ensureScript(id, src, callback) {
    if (window.OneBlinkForms && window.OneBlinkForms.render) {
      callback();
      return;
    }

    var existing = window.document.getElementById(id);
    if (existing) {
      if (existing.getAttribute('data-loaded') === '1') {
        callback();
      } else {
        existing.addEventListener('load', function () {
          callback();
        }, { once: true });
        existing.addEventListener('error', function () {
          callback(new Error('load-error'));
        }, { once: true });
      }
      return;
    }

    var script = window.document.createElement('script');
    script.id = id;
    script.src = src;
    script.async = true;
    script.onload = function () {
      script.setAttribute('data-loaded', '1');
      callback();
    };
    script.onerror = function () {
      callback(new Error('load-error'));
    };
    window.document.body.appendChild(script);
  }

  function updateAttribute(setAttributes, key, value) {
    var payload = {};
    payload[key] = value;
    setAttributes(payload);
  }

  function PreviewCanvas(props) {
    var attributes = props.attributes;
    var clientId = props.clientId;
    var isSelected = props.isSelected;
    var meta = props.meta;
    var previewRef = useRef(null);
    var renderKey = useMemo(function () {
      return [
        attributes.selectedFormId,
        attributes.formsAppId,
        attributes.submissionRedirectUrl,
        attributes.cancelRedirectUrl,
        attributes.paymentReceiptUrl,
        attributes.paymentFormUrl,
        attributes.calendarBookingFormUrl,
        attributes.calendarBookingRescheduleFormUrl,
        attributes.calendarBookingCancelFormUrl,
        attributes.externalId,
        attributes.preFillData,
        attributes.token
      ].join('|');
    }, [
      attributes.selectedFormId,
      attributes.formsAppId,
      attributes.submissionRedirectUrl,
      attributes.cancelRedirectUrl,
      attributes.paymentReceiptUrl,
      attributes.paymentFormUrl,
      attributes.calendarBookingFormUrl,
      attributes.calendarBookingRescheduleFormUrl,
      attributes.calendarBookingCancelFormUrl,
      attributes.externalId,
      attributes.preFillData,
      attributes.token
    ]);
    var styleKey = useMemo(function () {
      return [
        meta.font_family,
        meta.heading_1_size,
        meta.heading_2_size,
        meta.heading_3_size,
        meta.heading_4_size,
        meta.label_size,
        meta.input_radius
      ].join('|');
    }, [
      meta.font_family,
      meta.heading_1_size,
      meta.heading_2_size,
      meta.heading_3_size,
      meta.heading_4_size,
      meta.label_size,
      meta.input_radius
    ]);
    var stateTuple = useState({ status: 'idle', message: '' });
    var state = stateTuple[0];
    var setState = stateTuple[1];

    useEffect(function () {
      if (!attributes.selectedFormId || !previewRef.current) {
        return;
      }

      previewRef.current.style.setProperty('--obf-font-family', (meta.font_family || defaults.font_family || 'Public Sans') + ', Arial, sans-serif');
      previewRef.current.style.setProperty('--obf-h1-size', (meta.heading_1_size || defaults.heading_1_size || '2.25') + 'rem');
      previewRef.current.style.setProperty('--obf-h2-size', (meta.heading_2_size || defaults.heading_2_size || '1.75') + 'rem');
      previewRef.current.style.setProperty('--obf-h3-size', (meta.heading_3_size || defaults.heading_3_size || '1.5') + 'rem');
      previewRef.current.style.setProperty('--obf-h4-size', (meta.heading_4_size || defaults.heading_4_size || '1.25') + 'rem');
      previewRef.current.style.setProperty('--obf-label-size', (meta.label_size || defaults.label_size || '1') + 'rem');
      previewRef.current.style.setProperty('--obf-input-radius', (meta.input_radius || defaults.input_radius || '6') + 'px');
      ensureFont(meta.font_family || defaults.font_family || 'Public Sans');
    }, [styleKey, attributes.selectedFormId, meta]);

    useEffect(function () {
      if (!previewRef.current) {
        return;
      }

      if (!attributes.selectedFormId) {
        previewRef.current.innerHTML = '';
        setState({ status: 'idle', message: '' });
        return;
      }

      if (!meta.form_id) {
        previewRef.current.innerHTML = '';
        setState({ status: 'error', message: __('The selected saved OneBlink form does not have a Form ID yet.', 'oneblink-forms') });
        return;
      }

      setState({ status: 'loading', message: '' });
      ensureStylesheet('oneblink-material-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons');
      ensureFont(meta.font_family || defaults.font_family || 'Public Sans');

      ensureScript('oneblink-forms-cdn', cdnUrl, function (error) {
        if (error || !window.OneBlinkForms || !window.OneBlinkForms.render) {
          if (previewRef.current) {
            previewRef.current.innerHTML = '';
          }
          setState({ status: 'error', message: __('Could not load the OneBlink renderer in the editor.', 'oneblink-forms') });
          return;
        }

        if (!previewRef.current) {
          return;
        }

        var previewId = 'oneblink-editor-form-' + String(clientId || Math.random()).replace(/[^a-zA-Z0-9_-]/g, '');
        previewRef.current.innerHTML = '';
        var inner = window.document.createElement('div');
        inner.id = previewId;
        inner.className = 'oneblink-forms-embed';
        previewRef.current.appendChild(inner);

        try {
          window.OneBlinkForms.render(buildRenderConfig(meta, '#' + previewId));
          setState({ status: 'ready', message: '' });
        } catch (exception) {
          setState({ status: 'error', message: __('The OneBlink form preview could not be rendered in the editor canvas.', 'oneblink-forms') });
        }
      });
    }, [renderKey, clientId, attributes.selectedFormId, meta]);

    var statusEl = null;
    if (state.status === 'loading') {
      statusEl = el('div', { className: 'oneblink-forms-block-editor-preview__status' }, el(Spinner, null), el('span', null, __('Rendering live OneBlink form preview…', 'oneblink-forms')));
    } else if (state.status === 'error' && state.message) {
      statusEl = el(Notice, { status: 'error', isDismissible: false }, state.message);
    } else if (attributes.selectedFormId) {
      statusEl = el(Notice, { status: 'success', isDismissible: false }, __('This is a live OneBlink render inside the editor canvas.', 'oneblink-forms'));
    }

    return el(
      'div',
      { className: 'oneblink-forms-block-editor-preview' },
      el('div', { className: 'oneblink-forms-block-editor-preview__header' },
        el('span', null, __('Live editor render', 'oneblink-forms')),
        el('strong', null, (getSelectedFormRecord(attributes.selectedFormId) || {}).label || __('Unsaved selection', 'oneblink-forms'))
      ),
      statusEl,
      el(
        'div',
        { className: 'oneblink-forms-block-editor-preview__canvas-wrap' },
        el('div', {
          className: 'oneblink-forms-block-editor-preview__canvas',
          ref: previewRef
        }),
        !isSelected ? el('button', {
          type: 'button',
          className: 'oneblink-forms-block-editor-preview__overlay',
          onClick: function (event) {
            event.preventDefault();
            event.stopPropagation();
          }
        }, el('span', null, __('Select block to edit', 'oneblink-forms'))) : null
      )
    );
  }

  function Edit(props) {
    var attributes = props.attributes;
    var meta = getMergedMeta(attributes);
    var blockProps = getBlockProps('oneblink-forms-block-editor-shell');

    var controls = InspectorControls ? el(
      InspectorControls,
      null,
      el(
        PanelBody,
        { title: __('Form selection', 'oneblink-forms'), initialOpen: true },
        el(SelectControl, {
          label: __('Saved form', 'oneblink-forms'),
          value: attributes.selectedFormId,
          options: getFormOptions(),
          onChange: function (value) {
            updateAttribute(props.setAttributes, 'selectedFormId', parseInt(value, 10) || 0);
          }
        })
      ),
      el(
        PanelBody,
        { title: __('Styling', 'oneblink-forms'), initialOpen: true },
        el(SelectControl, {
          label: __('Font family', 'oneblink-forms'),
          value: attributes.fontFamily,
          options: getFontOptions(),
          onChange: function (value) { updateAttribute(props.setAttributes, 'fontFamily', value); }
        }),
        el(RangeControl, {
          label: __('Heading 1 size (rem)', 'oneblink-forms'),
          value: parseNumber(attributes.heading1Size, meta.heading_1_size || defaults.heading_1_size || '2.25'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'heading1Size', String(value)); },
          min: 1,
          max: 4,
          step: 0.05
        }),
        el(RangeControl, {
          label: __('Heading 2 size (rem)', 'oneblink-forms'),
          value: parseNumber(attributes.heading2Size, meta.heading_2_size || defaults.heading_2_size || '1.75'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'heading2Size', String(value)); },
          min: 1,
          max: 3.5,
          step: 0.05
        }),
        el(RangeControl, {
          label: __('Heading 3 size (rem)', 'oneblink-forms'),
          value: parseNumber(attributes.heading3Size, meta.heading_3_size || defaults.heading_3_size || '1.5'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'heading3Size', String(value)); },
          min: 1,
          max: 3,
          step: 0.05
        }),
        el(RangeControl, {
          label: __('Heading 4 size (rem)', 'oneblink-forms'),
          value: parseNumber(attributes.heading4Size, meta.heading_4_size || defaults.heading_4_size || '1.25'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'heading4Size', String(value)); },
          min: 1,
          max: 2.5,
          step: 0.05
        }),
        el(RangeControl, {
          label: __('Label size (rem)', 'oneblink-forms'),
          value: parseNumber(attributes.labelSize, meta.label_size || defaults.label_size || '1'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'labelSize', String(value)); },
          min: 0.75,
          max: 2,
          step: 0.05
        }),
        el(RangeControl, {
          label: __('Input border radius (px)', 'oneblink-forms'),
          value: parseNumber(attributes.inputRadius, meta.input_radius || defaults.input_radius || '6'),
          onChange: function (value) { updateAttribute(props.setAttributes, 'inputRadius', String(value)); },
          min: 0,
          max: 40,
          step: 1
        })
      ),
      el(
        PanelBody,
        { title: __('Advanced Form Options', 'oneblink-forms'), initialOpen: false },
        el(TextControl, {
          label: __('Submission redirect URL', 'oneblink-forms'),
          value: attributes.submissionRedirectUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'submissionRedirectUrl', value); }
        }),
        el(TextControl, {
          label: __('Cancel redirect URL', 'oneblink-forms'),
          value: attributes.cancelRedirectUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'cancelRedirectUrl', value); }
        }),
        el(TextControl, {
          label: __('Payment receipt URL', 'oneblink-forms'),
          value: attributes.paymentReceiptUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'paymentReceiptUrl', value); }
        }),
        el(TextControl, {
          label: __('Payment form URL', 'oneblink-forms'),
          value: attributes.paymentFormUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'paymentFormUrl', value); }
        }),
        el(TextControl, {
          label: __('Calendar booking form URL', 'oneblink-forms'),
          value: attributes.calendarBookingFormUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'calendarBookingFormUrl', value); }
        }),
        el(TextControl, {
          label: __('Calendar booking reschedule form URL', 'oneblink-forms'),
          value: attributes.calendarBookingRescheduleFormUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'calendarBookingRescheduleFormUrl', value); }
        }),
        el(TextControl, {
          label: __('Calendar booking cancel form URL', 'oneblink-forms'),
          value: attributes.calendarBookingCancelFormUrl,
          onChange: function (value) { updateAttribute(props.setAttributes, 'calendarBookingCancelFormUrl', value); }
        })
      ),
      el(
        PanelBody,
        { title: __('Advanced Form Options', 'oneblink-forms'), initialOpen: false },
        el(TextControl, {
          label: __('Forms App ID', 'oneblink-forms'),
          value: attributes.formsAppId,
          onChange: function (value) { updateAttribute(props.setAttributes, 'formsAppId', value); }
        }),
        el(TextControl, {
          label: __('External ID', 'oneblink-forms'),
          value: attributes.externalId,
          onChange: function (value) { updateAttribute(props.setAttributes, 'externalId', value); }
        }),
        el(TextareaControl, {
          label: __('Pre-fill JSON', 'oneblink-forms'),
          value: attributes.preFillData,
          onChange: function (value) { updateAttribute(props.setAttributes, 'preFillData', value); },
          help: __('Leave blank to inherit the saved form setting.', 'oneblink-forms')
        }),
        el(TextareaControl, {
          label: __('Private form token', 'oneblink-forms'),
          value: attributes.token,
          onChange: function (value) { updateAttribute(props.setAttributes, 'token', value); }
        })
      )
    ) : null;

    var preview = !attributes.selectedFormId ? el(
      Placeholder,
      {
        icon: getBlockIcon(),
        label: __('OneBlink Form', 'oneblink-forms'),
        instructions: __('Choose a saved OneBlink form and the editor will render it here live.', 'oneblink-forms')
      },
      el(SelectControl, {
        label: __('Saved form', 'oneblink-forms'),
        value: attributes.selectedFormId,
        options: getFormOptions(),
        onChange: function (value) {
          updateAttribute(props.setAttributes, 'selectedFormId', parseInt(value, 10) || 0);
        }
      })
    ) : el(PreviewCanvas, {
      attributes: attributes,
      clientId: props.clientId,
      isSelected: props.isSelected,
      meta: meta
    });

    return el(
      Fragment,
      null,
      controls,
      el('div', blockProps, preview)
    );
  }

  blocks.registerBlockType('oneblink/forms', {
    title: __('OneBlink Form', 'oneblink-forms'),
    icon: getBlockIcon(),
    category: 'widgets',
    description: __('Embed a saved OneBlink form with a live in-editor render and modern styling controls.', 'oneblink-forms'),
    supports: {
      html: false
    },
    attributes: {
      selectedFormId: { type: 'number', default: 0 },
      formsAppId: { type: 'string', default: '' },
      submissionRedirectUrl: { type: 'string', default: '' },
      cancelRedirectUrl: { type: 'string', default: '' },
      paymentReceiptUrl: { type: 'string', default: '' },
      paymentFormUrl: { type: 'string', default: '' },
      calendarBookingFormUrl: { type: 'string', default: '' },
      calendarBookingRescheduleFormUrl: { type: 'string', default: '' },
      calendarBookingCancelFormUrl: { type: 'string', default: '' },
      externalId: { type: 'string', default: '' },
      preFillData: { type: 'string', default: '' },
      token: { type: 'string', default: '' },
      fontFamily: { type: 'string', default: '' },
      heading1Size: { type: 'string', default: '' },
      heading2Size: { type: 'string', default: '' },
      heading3Size: { type: 'string', default: '' },
      heading4Size: { type: 'string', default: '' },
      labelSize: { type: 'string', default: '' },
      inputRadius: { type: 'string', default: '' }
    },
    edit: Edit,
    save: function () {
      return null;
    }
  });
})(window.wp);
