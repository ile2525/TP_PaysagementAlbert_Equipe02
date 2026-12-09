<?php
/**
 * Title: contact
 * Slug: /contact
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"entete"} /-->

<!-- wp:heading {"level":1,"className":"contact-title","style":{"spacing":{"padding":{"right":"var:preset|spacing|80","left":"var:preset|spacing|80"},"margin":{"top":"var:preset|spacing|60"}}}} -->
<h1 class="wp-block-heading contact-title" style="margin-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--80)"><?php esc_html_e('Faites appel à nos services !', '');?></h1>
<!-- /wp:heading -->

<!-- wp:columns {"className":"contact-layout","style":{"spacing":{"padding":{"right":"var:preset|spacing|80","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns contact-layout" style="padding-right:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--80)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"contact-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}}},"backgroundColor":"custom-vert-01","layout":{"type":"constrained"}} -->
<div class="wp-block-group contact-card has-custom-vert-01-background-color has-background" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center","fontStyle":"normal","fontWeight":"700"}},"textColor":"custom-vert-03","fontSize":"medium"} -->
<p class="has-text-align-center has-custom-vert-03-color has-text-color has-medium-font-size" style="font-style:normal;font-weight:700"><?php esc_html_e('Vous avez des questions ou vous voulez une soumission gratuite ?', '');?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"contact-card-columns"} -->
<div class="wp-block-columns contact-card-columns"><!-- wp:column {"className":"contact-details"} -->
<div class="wp-block-column contact-details"><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"fontSize":"17px"}},"textColor":"custom-vert-03"} -->
<p class="has-custom-vert-03-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:17px"><?php /* Translators: 1. is the start of a 'strong' HTML element, 2. is the end of a 'strong' HTML element */ 
echo sprintf( esc_html__( 'Contactez nous au 
%1$s450-555-0192%2$s', '' ), '<strong>', '</strong>' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"17px"}},"textColor":"custom-vert-03"} -->
<p class="has-custom-vert-03-color has-text-color" style="font-size:17px"><?php /* Translators: 1. is the start of a 'strong' HTML element, 2. is the end of a 'strong' HTML element */ 
echo sprintf( esc_html__( 'ou par courriel à 
%1$spaysagement-albert@outlook.com%2$s', '' ), '<strong>', '</strong>' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","textAlign":"center"},"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"0"}}},"textColor":"custom-orange-06","fontSize":"medium","fontFamily":"kalam"} -->
<p class="has-text-align-center has-custom-orange-06-color has-text-color has-kalam-font-family has-medium-font-size" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:0;font-style:normal;font-weight:700"><?php esc_html_e('On répond dans la journée ou le lendemain au plus tard !', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"contact-form"} -->
<div class="wp-block-column contact-form"><!-- wp:gutena/forms {"formID":"gutena_forms_ID_87f6f8a619_812202618011","formClasses":"gutena-forms-contact-form gutena_forms_ID_87f6f8a619_812202618011 after_submit_message","inputBgColor":"#f5f1e5","inputBorderRadius":"10px","inputBorderColor":"#848d69","labelTypography":{"fontSize":"1rem","lineHeight":"","fontWeight":600},"labelColor":"#b06b38","placeholderTypography":{"fontSize":"13px","lineHeight":"","fontWeight":700},"placeholderColor":"#cecdb6","emailFromName":"{site_title}","adminEmails":"paysagement-albert@outlook.com","replyToName":"f_0","replyToEmail":"f_2","adminEmailSubject":"New Form Submission - {form_title}","adminEmailTemplate":"{all_data}","settings":{"formConfirmation":{"enabled":true,"defaultSettings":true,"hasSavedConfig":true},"emailNotifications":{"enabled":true,"hasSavedConfig":true,"defaultSettings":false,"notifications":[{"id":"gutena_notification_2f3af174","enabled":true,"name":"Admin Notification Email","send_email_to":"paysagement-albert@outlook.com","subject":"New Form Submission - {form_title}","message":"{all_data}","from_name":"{site_title}","from_email":"{admin_email}","cc":"","bcc":"","reply_to":"","reply_to_name":"f_0","reply_to_last_name":""}]}},"formStyle":" .gutena-forms-contact-form {                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-color:#b06b38;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dplaceholder-color:#cecdb6;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dinput-bg-color:#f5f1e5;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dinput-border-color:#848d69;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dinput-focus-border-color:#0DA88C;                                  \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-font-size:1rem;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-line-height:;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-font-weight:600;                                  \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dplaceholder-font-size:13px;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dplaceholder-line-height:;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dplaceholder-font-weight:700;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dinput-border-width:0.8px;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dinput-border-radius:10px;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-color:#b06b38;                 \u002d\u002dwp\u002d\u002dgutena-forms\u002d\u002dlabel-color:#b06b38;                  \u002d\u002dwp\u002d\u002dstyle\u002d\u002dblock-gap:2rem;             }              .gutena-forms-contact-form .gutena-forms-content-wrapper {                 padding-top:2rem;padding-bottom:5rem;             }               .editor-styles-wrapper .gutena-forms-contact-form .gutena-forms-content-wrapper \u003e .block-editor-inner-blocks \u003e .block-editor-block-list__layout \u003e * + * {                         margin-block-start: 2rem;                         margin-block-end: 0;                     }                                     .gutena-forms-contact-form .wp-block-gutena-field-group {\u002d\u002dwp\u002d\u002dstyle\u002d\u002dblock-gap:10px;}             ","recaptcha":{"enable":false,"type":"v2","defaultSettings":true},"honeypot":{"enable":false,"timeCheckValue":6,"defaultSettings":false},"style":{"spacing":{"blockGap":"2rem","padding":{"top":"2rem","bottom":"5rem"}}}} -->
<form method="post" enctype="multipart/form-data" class="wp-block-gutena-forms gutena-forms-contact-form gutena_forms_ID_87f6f8a619_812202618011 after_submit_message"><style> .gutena-forms-contact-form {                 --wp--gutena-forms--label-color:#b06b38;                 --wp--gutena-forms--placeholder-color:#cecdb6;                 --wp--gutena-forms--input-bg-color:#f5f1e5;                 --wp--gutena-forms--input-border-color:#848d69;                 --wp--gutena-forms--input-focus-border-color:#0DA88C;                                  --wp--gutena-forms--label-font-size:1rem;                 --wp--gutena-forms--label-line-height:;                 --wp--gutena-forms--label-font-weight:600;                                  --wp--gutena-forms--placeholder-font-size:13px;                 --wp--gutena-forms--placeholder-line-height:;                 --wp--gutena-forms--placeholder-font-weight:700;                 --wp--gutena-forms--input-border-width:0.8px;                 --wp--gutena-forms--input-border-radius:10px;                 --wp--gutena-forms--label-color:#b06b38;                 --wp--gutena-forms--label-color:#b06b38;                  --wp--style--block-gap:2rem;             }              .gutena-forms-contact-form .gutena-forms-content-wrapper {                 padding-top:2rem;padding-bottom:5rem;             }               .editor-styles-wrapper .gutena-forms-contact-form .gutena-forms-content-wrapper > .block-editor-inner-blocks > .block-editor-block-list__layout > * + * {                         margin-block-start: 2rem;                         margin-block-end: 0;                     }                                     .gutena-forms-contact-form .wp-block-gutena-field-group {--wp--style--block-gap:10px;}             </style><input type="hidden" name="formid" value="gutena_forms_ID_87f6f8a619_812202618011"/><div class="gutena-forms-content-wrapper"><!-- wp:gutena/text-field {"nameAttr":"f_0","fieldName":"Nom","placeholder":"Nom","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-gutena-text-field wp-block-gutena-field-group field-group-type-text standalone-text-field" style="padding-top:0;padding-bottom:0"><label for="f_0" class="heading-input-label-gutena">Nom</label><div class="wp-block-gutena-form-field"><input id="f_0" name="f_0" type="text" class="gutena-forms-field text-field  " placeholder="Nom" value="" autocomplete="off"/></div><p class="gutena-forms-field-error-msg"></p></div>
<!-- /wp:gutena/text-field -->

<!-- wp:gutena/email-field {"nameAttr":"f_2","placeholder":"example@gmail.com","isRequired":true} -->
<div class="wp-block-gutena-email-field wp-block-gutena-field-group field-group-type-email standalone-email-field"><label for="f_2" class="heading-input-label-gutena">Email<span class="gutena-forms-required-mark" aria-hidden="true"> *</span></label><div class="wp-block-gutena-form-field"><input id="f_2" name="f_2" type="email" class="gutena-forms-field email-field required-field " placeholder="example@gmail.com" value="" autocomplete="off" required/></div><p class="gutena-forms-field-error-msg"></p></div>
<!-- /wp:gutena/email-field -->

<!-- wp:gutena/textarea-field {"nameAttr":"f_4","placeholder":"Votre message","isRequired":true} -->
<div class="wp-block-gutena-textarea-field wp-block-gutena-field-group field-group-type-textarea standalone-textarea-field"><label for="f_4" class="heading-input-label-gutena">Message<span class="gutena-forms-required-mark" aria-hidden="true"> *</span></label><div class="wp-block-gutena-form-field"><textarea id="f_4" name="f_4" class="gutena-forms-field textarea-field required-field" placeholder="Votre message" rows="5" required></textarea></div><p class="gutena-forms-field-error-msg"></p></div>
<!-- /wp:gutena/textarea-field -->

<!-- wp:buttons {"className":"gutena-forms-submit-buttons"} -->
<div class="wp-block-buttons gutena-forms-submit-buttons"><!-- wp:button {"placeholder":"Submit","className":"gutena-forms-submit-button"} -->
<div class="wp-block-button gutena-forms-submit-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e('Envoyer', '');?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:gutena/form-confirm-msg -->
<div class="wp-block-gutena-form-confirm-msg"><!-- wp:group {"style":{"spacing":{"blockGap":"8px","padding":{"bottom":"12px","right":"12px","left":"12px","top":"12px"}},"color":{"background":"#d8eacc"},"border":{"radius":"5px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"left"}} -->
<div class="wp-block-group has-background" style="border-radius:5px;background-color:#d8eacc;padding-top:12px;padding-right:12px;padding-bottom:12px;padding-left:12px"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"form-message-icon"} -->
<figure class="wp-block-image size-large form-message-icon"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4NCjxwYXRoIGQ9Ik04IDE2QzMuNTgxNiAxNiAwIDEyLjQxODQgMCA4QzAgMy41ODE2IDMuNTgxNiAwIDggMEMxMi40MTg0IDAgMTYgMy41ODE2IDE2IDhDMTYgMTIuNDE4NCAxMi40MTg0IDE2IDggMTZaTTggMTQuNEM5LjY5NzM5IDE0LjQgMTEuMzI1MyAxMy43MjU3IDEyLjUyNTUgMTIuNTI1NUMxMy43MjU3IDExLjMyNTMgMTQuNCA5LjY5NzM5IDE0LjQgOEMxNC40IDYuMzAyNjEgMTMuNzI1NyA0LjY3NDc1IDEyLjUyNTUgMy40NzQ1MkMxMS4zMjUzIDIuMjc0MjggOS42OTczOSAxLjYgOCAxLjZDNi4zMDI2MSAxLjYgNC42NzQ3NSAyLjI3NDI4IDMuNDc0NTIgMy40NzQ1MkMyLjI3NDI4IDQuNjc0NzUgMS42IDYuMzAyNjEgMS42IDhDMS42IDkuNjk3MzkgMi4yNzQyOCAxMS4zMjUzIDMuNDc0NTIgMTIuNTI1NUM0LjY3NDc1IDEzLjcyNTcgNi4zMDI2MSAxNC40IDggMTQuNFpNNy4yMDI0IDExLjJMMy44MDggNy44MDU2TDQuOTM5MiA2LjY3NDRMNy4yMDI0IDguOTM3NkwxMS43MjcyIDQuNDEyTDEyLjg1OTIgNS41NDMyTDcuMjAyNCAxMS4yWiIgZmlsbD0iIzQ2ODQxRSIvPg0KPC9zdmc+DQo=" alt="<?php esc_attr_e('Success', '');?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.2","fontStyle":"normal","fontWeight":"500","fontSize":"12px"}},"textColor":"black","fontSize":"tiny"} -->
<p class="has-black-color has-text-color has-tiny-font-size" style="font-size:12px;font-style:normal;font-weight:500;line-height:1.2"><?php esc_html_e('Your form submitted successfully!', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:gutena/form-confirm-msg -->

<!-- wp:gutena/form-error-msg -->
<div class="wp-block-gutena-form-error-msg"><!-- wp:group {"style":{"spacing":{"blockGap":"8px","padding":{"bottom":"12px","right":"12px","left":"12px","top":"12px"}},"color":{"background":"#ffd3d3"},"border":{"radius":"5px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"left"}} -->
<div class="wp-block-group has-background" style="border-radius:5px;background-color:#ffd3d3;padding-top:12px;padding-right:12px;padding-bottom:12px;padding-left:12px"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"form-message-icon"} -->
<figure class="wp-block-image size-large form-message-icon"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4NCjxwYXRoIGQ9Ik04IDE2QzMuNTgxNiAxNiAwIDEyLjQxODQgMCA4QzAgMy41ODE2IDMuNTgxNiAwIDggMEMxMi40MTg0IDAgMTYgMy41ODE2IDE2IDhDMTYgMTIuNDE4NCAxMi40MTg0IDE2IDggMTZaTTggMTQuNEM5LjY5NzM5IDE0LjQgMTEuMzI1MyAxMy43MjU3IDEyLjUyNTUgMTIuNTI1NUMxMy43MjU3IDExLjMyNTMgMTQuNCA5LjY5NzM5IDE0LjQgOEMxNC40IDYuMzAyNjEgMTMuNzI1NyA0LjY3NDc1IDEyLjUyNTUgMy40NzQ1MkMxMS4zMjUzIDIuMjc0MjggOS42OTczOSAxLjYgOCAxLjZDNi4zMDI2MSAxLjYgNC42NzQ3NSAyLjI3NDI4IDMuNDc0NTIgMy40NzQ1MkMyLjI3NDI4IDQuNjc0NzUgMS42IDYuMzAyNjEgMS42IDhDMS42IDkuNjk3MzkgMi4yNzQyOCAxMS4zMjUzIDMuNDc0NTIgMTIuNTI1NUM0LjY3NDc1IDEzLjcyNTcgNi4zMDI2MSAxNC40IDggMTQuNFpNNy4yIDEwLjRIOC44VjEySDcuMlYxMC40Wk03LjIgNEg4LjhWOC44SDcuMlY0WiIgZmlsbD0iI0M1MTkxOSIvPg0KPC9zdmc+DQo=" alt="<?php esc_attr_e('Error', '');?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gutena-forms-error-text","style":{"typography":{"lineHeight":"1.2","fontStyle":"normal","fontWeight":"500","fontSize":"12px"}},"textColor":"black"} -->
<p class="gutena-forms-error-text has-black-color has-text-color" style="font-size:12px;font-style:normal;font-weight:500;line-height:1.2"><?php esc_html_e('Sorry! your form was not submitted properly, Please check the errors above.', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:gutena/form-error-msg --></div></form>
<!-- /wp:gutena/forms --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"contact-service-area","style":{"typography":{"textAlign":"left"}},"textColor":"custom-vert-04","fontSize":"medium"} -->
<p class="has-text-align-left contact-service-area has-custom-vert-04-color has-text-color has-medium-font-size"><?php esc_html_e('Nous desservons Saint-Hyacinthe et les environs incluant Saint-Pie, La Présentation et Sainte-Madeleine.', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"contact-map-column"} -->
<div class="wp-block-column contact-map-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"contact-map","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<figure class="wp-block-image size-full contact-map" style="margin-top:0;margin-right:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--40);margin-left:var(--wp--preset--spacing--60)"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/carte.png" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:template-part {"slug":"pied-de-page"} /-->