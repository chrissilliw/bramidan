#!/usr/bin/env python3
"""
Generates the ACF Local JSON for the Bramidan flexible blocks and registers
them as layouts in the page builder (group_66ed63ce9c51d).

Keys are derived from a stable hash of each field's path, so running the
script again produces the same keys (ACF data stays connected).

Usage (from the project root):  python3 scripts/build-acf-json.py
"""
import hashlib
import json
import os
import sys

THEME = os.path.join(os.path.dirname(__file__), '..', 'wp-content', 'themes', 'bramidan')
ACF = os.path.join(THEME, 'acf-json')
FC_GROUP = 'group_66ed63ce9c51d'
BUTTONS_FIELD = 'field_66f278c06c07a'      # Components > buttons (repeater)
SETTINGS_FIELD = 'field_66f27bbda2648'     # Components > block_settings (group)
STAMP = 1796822400


def key(prefix, path):
    return prefix + hashlib.md5(('bramidan:' + path).encode()).hexdigest()[:13]


def base(path, label, name, ftype, width='', **extra):
    f = {
        'key': key('field_', path),
        'label': label,
        'name': name,
        'aria-label': '',
        'type': ftype,
        'instructions': extra.pop('instructions', ''),
        'required': extra.pop('required', 0),
        'conditional_logic': extra.pop('conditional_logic', 0),
        'wrapper': {'width': width, 'class': '', 'id': ''},
    }
    f.update(extra)
    return f


class G:
    """Builds the fields of one field group, keeping paths unique."""

    def __init__(self, slug):
        self.slug = slug

    def p(self, *parts):
        return self.slug + '/' + '/'.join(parts)

    def tab(self, label):
        return base(self.p('tab', label), label, '', 'tab', placement='top', endpoint=0, selected=0)

    def text(self, name, label, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'text', width, default_value=kw.pop('default', ''),
                    maxlength='', placeholder=kw.pop('placeholder', ''), prepend='', append='', **kw)

    def textarea(self, name, label, width='', rows=3, new_lines='', path=None, **kw):
        return base(path or self.p(name), label, name, 'textarea', width, default_value='', maxlength='',
                    rows=rows, placeholder='', new_lines=new_lines, **kw)

    def wysiwyg(self, name, label, path=None, toolbar='basic', **kw):
        return base(path or self.p(name), label, name, 'wysiwyg', '', default_value='', tabs='all',
                    toolbar=toolbar, media_upload=0, delay=0, **kw)

    def image(self, name, label, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'image', width, return_format='array', library='all',
                    min_width='', min_height='', min_size='', max_width='', max_height='', max_size='',
                    mime_types='', preview_size='medium', **kw)

    def gallery(self, name, label, path=None, max_items=4, **kw):
        return base(path or self.p(name), label, name, 'gallery', '', return_format='array', library='all',
                    min=0, max=max_items, min_width='', min_height='', min_size='', max_width='',
                    max_height='', max_size='', mime_types='', insert='append', preview_size='medium', **kw)

    def link(self, name, label, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'link', width, return_format='array', **kw)

    def url(self, name, label, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'url', width, default_value='', placeholder='', **kw)

    def true_false(self, name, label, default=1, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'true_false', width, message='', default_value=default,
                    ui=1, ui_on_text='', ui_off_text='', **kw)

    def buttons_group(self, name, label, choices, default, width='', path=None, **kw):
        return base(path or self.p(name), label, name, 'button_group', width, choices=choices,
                    default_value=default, return_format='value', allow_null=0, layout='horizontal', **kw)

    def repeater(self, name, label, sub_fields, button='Add row', layout='block', max_rows=0, path=None, **kw):
        return base(path or self.p(name), label, name, 'repeater', '', layout=layout, pagination=0,
                    min=0, max=max_rows, collapsed='', button_label=button, rows_per_page=20,
                    sub_fields=sub_fields, **kw)

    def clone(self, name, label, target):
        return base(self.p('clone', name), label, name, 'clone', '', clone=[target], display='seamless',
                    layout='block', prefix_label=0, prefix_name=0)

    def when(self, field, value):
        """Conditional logic: show when <field> == value."""
        return [[{'field': field['key'], 'operator': '==', 'value': value}]]


def group(slug, title, fields):
    return {
        'key': key('group_', slug),
        'title': 'Flexible blocks: ' + title,
        'fields': fields,
        'location': [[{'param': 'post_type', 'operator': '==', 'value': 'post'}]],
        'menu_order': 0,
        'position': 'normal',
        'style': 'default',
        'label_placement': 'top',
        'instruction_placement': 'label',
        'hide_on_screen': '',
        'active': False,
        'description': 'Bramidan block (generated by scripts/build-acf-json.py). Used inside the page builder.',
        'show_in_rest': 0,
        'modified': STAMP,
    }


def settings_and_content(g):
    return [g.tab('Settings'), g.clone('block_settings', 'Block settings', SETTINGS_FIELD), g.tab('Content')]


def hubspot_fields(g, cond_field=None, cond_value=None):
    extra = {'conditional_logic': g.when(cond_field, cond_value)} if cond_field else {}
    return [
        g.text('form_heading', 'Form heading', default="Fill out your details below and we'll get back to you", **extra),
        g.text('hubspot_portal_id', 'HubSpot portal ID', '33', instructions='Leave empty to show a static preview of the form.', **extra),
        g.text('hubspot_form_id', 'HubSpot form ID', '34', **extra),
        g.text('hubspot_region', 'HubSpot region', '33', default='eu1', **extra),
    ]


BLOCKS = []


def block(layout, label, slug, title, fields):
    BLOCKS.append((layout, label, group(slug, title, fields)))


# 1. Hero (split) – image / video / form / four images
g = G('hero_split')
media = g.buttons_group('media_type', 'Media', {'image': 'Image', 'video': 'Video', 'form': 'HubSpot form', 'gallery': 'Four images'}, 'image')
block('hero_split_layout', 'Hero (split)', 'hero_split', 'Hero (split)', [
    g.tab('Content'),
    g.text('eyebrow', 'Label above the heading', default='Efficient solutions for a cleaner future'),
    g.textarea('heading', 'Heading (H1)', rows=2, instructions='Shown in extra bold italic capitals. Press Enter where the line should break.'),
    g.textarea('text', 'Intro text', rows=3),
    g.clone('buttons', 'Buttons', BUTTONS_FIELD),
    g.true_false('show_squares', 'Show the yellow squares', 1),
    g.tab('Media'),
    media,
    g.image('image', 'Image', conditional_logic=g.when(media, 'image')),
    g.url('video_url', 'Video URL (YouTube or Vimeo)', '50', conditional_logic=g.when(media, 'video')),
    g.image('video_poster', 'Video poster image', '50', conditional_logic=g.when(media, 'video')),
    g.gallery('gallery', 'Four images', max_items=4, conditional_logic=g.when(media, 'gallery')),
    *hubspot_fields(g, media, 'form'),
    g.tab('Settings'),
    g.text('block_id', 'Anchor ID', path=g.p('settings', 'block_id')),
])

# 2. Intro – heading and text in two columns, facts, lead-in to the next block
g = G('intro')
block('intro_layout', 'Intro (two columns and facts)', 'intro', 'Intro', [
    *settings_and_content(g),
    g.text('eyebrow', 'Label above the heading'),
    g.text('heading', 'Heading (H2)'),
    g.textarea('text', 'Text', rows=4),
    g.repeater('facts', 'Key figures', [
        g.text('value', 'Figure', '40', path=g.p('facts', 'value'), placeholder='1975'),
        g.text('caption', 'Caption', '60', path=g.p('facts', 'caption'), placeholder='Founded in Denmark'),
    ], button='Add figure', layout='table', max_rows=4),
    g.text('sub_heading', 'Sub heading (H3)', instructions='Shown in a beige box that leads into the next block.'),
    g.textarea('sub_text_left', 'Sub text – left column', '50', rows=3),
    g.textarea('sub_text_right', 'Sub text – right column', '50', rows=3),
    g.clone('buttons', 'Buttons', BUTTONS_FIELD),
])

# 3. Text
g = G('text')
block('text_layout', 'Text', 'text', 'Text', [
    *settings_and_content(g),
    g.buttons_group('layout', 'Layout', {'columns': 'Heading left, text right', 'centered': 'Centred'}, 'columns'),
    g.text('eyebrow', 'Label above the heading'),
    g.text('heading', 'Heading (H2)'),
    g.textarea('lead', 'Lead text', rows=2),
    g.wysiwyg('content', 'Text', toolbar='full'),
    g.clone('buttons', 'Buttons', BUTTONS_FIELD),
])

# 4. Text + media
g = G('text_media')
tm_media = g.buttons_group('media_type', 'Media', {'image': 'Image', 'video': 'Video'}, 'image', '50')
block('text_media_layout', 'Text + media', 'text_media', 'Text + media', [
    *settings_and_content(g),
    g.text('eyebrow', 'Label above the heading'),
    g.text('heading', 'Heading (H2)'),
    g.wysiwyg('text', 'Text'),
    g.clone('buttons', 'Buttons', BUTTONS_FIELD),
    tm_media,
    g.buttons_group('media_position', 'Media position', {'left': 'Left', 'right': 'Right'}, 'right', '50'),
    g.image('image', 'Image', conditional_logic=g.when(tm_media, 'image')),
    g.url('video_url', 'Video URL (YouTube or Vimeo)', '50', conditional_logic=g.when(tm_media, 'video')),
    g.image('video_poster', 'Video poster image', '50', conditional_logic=g.when(tm_media, 'video')),
])

# 5. Cards – grid or carousel
g = G('cards')
block('cards_layout', 'Cards (grid / carousel)', 'cards', 'Cards', [
    *settings_and_content(g),
    g.buttons_group('display', 'Display', {'grid': 'Grid', 'carousel': 'Carousel'}, 'grid', '50'),
    g.buttons_group('columns', 'Columns', {'2': '2', '3': '3', '4': '4'}, '3', '50'),
    g.text('eyebrow', 'Label above the heading'),
    g.text('heading', 'Heading (H2)'),
    g.textarea('text', 'Intro text', rows=2),
    g.link('link', 'Link next to the heading (e.g. All products)'),
    g.repeater('cards', 'Cards', [
        g.image('image', 'Image', '30', path=g.p('cards', 'image')),
        g.text('label', 'Label', '35', path=g.p('cards', 'label')),
        g.text('title', 'Title', '35', path=g.p('cards', 'title')),
        g.textarea('text', 'Text', rows=2, path=g.p('cards', 'text')),
        g.link('link', 'Link', path=g.p('cards', 'link')),
    ], button='Add card'),
])

# 6. Benefit list
g = G('benefits')
block('benefits_layout', 'Benefit list', 'benefits', 'Benefit list', [
    *settings_and_content(g),
    g.text('heading', 'Heading (H2)'),
    g.textarea('text', 'Intro text', rows=2),
    g.buttons_group('columns', 'Columns', {'2': '2', '3': '3'}, '3'),
    g.repeater('items', 'Benefits', [
        g.text('title', 'Title', '40', path=g.p('items', 'title')),
        g.textarea('text', 'Text', '60', rows=2, path=g.p('items', 'text')),
    ], button='Add benefit', layout='table'),
])

# 7. Video cards
g = G('video_cards')
block('video_cards_layout', 'Video cards', 'video_cards', 'Video cards', [
    *settings_and_content(g),
    g.text('eyebrow', 'Label above the heading'),
    g.text('heading', 'Heading (H2)'),
    g.textarea('text', 'Intro text', rows=2),
    g.repeater('videos', 'Videos', [
        g.image('poster', 'Poster image', '30', path=g.p('videos', 'poster')),
        g.url('video_url', 'Video URL (YouTube or Vimeo)', '70', path=g.p('videos', 'video_url')),
        g.text('label', 'Label', '30', path=g.p('videos', 'label')),
        g.text('title', 'Title', '70', path=g.p('videos', 'title')),
        g.textarea('text', 'Text', rows=2, path=g.p('videos', 'text')),
    ], button='Add video'),
])

# 8. FAQ
g = G('faq')
block('faq_layout', 'FAQ', 'faq', 'FAQ', [
    *settings_and_content(g),
    g.text('heading', 'Heading (H2)'),
    g.textarea('text', 'Text', rows=2),
    g.link('link', 'Link (e.g. See all FAQ)'),
    g.repeater('items', 'Questions', [
        g.text('question', 'Question', path=g.p('items', 'question')),
        g.wysiwyg('answer', 'Answer', path=g.p('items', 'answer')),
    ], button='Add question'),
])

# 9. Contact + team + HubSpot form
g = G('contact')
block('contact_layout', 'Contact (team and form)', 'contact', 'Contact', [
    *settings_and_content(g),
    g.text('eyebrow', 'Label above the heading', default='Fill in the form and we will contact you'),
    g.text('heading', 'Heading (H2)', default='Questions? Contact us today'),
    g.repeater('teams', 'Teams (tabs)', [
        g.text('team_name', 'Team name', path=g.p('teams', 'team_name')),
        g.repeater('people', 'People', [
            g.image('photo', 'Photo', '20', path=g.p('teams', 'people', 'photo')),
            g.text('name', 'Name', '40', path=g.p('teams', 'people', 'name')),
            g.text('title', 'Title', '40', path=g.p('teams', 'people', 'title')),
            g.text('phone', 'Phone', '33', path=g.p('teams', 'people', 'phone')),
            g.text('email', 'Email', '33', path=g.p('teams', 'people', 'email')),
            g.url('linkedin', 'LinkedIn URL', '34', path=g.p('teams', 'people', 'linkedin')),
        ], button='Add person', path=g.p('teams', 'people')),
    ], button='Add team'),
    *hubspot_fields(g),
])


def main():
    keys = set()
    for name in os.listdir(ACF):
        if name.endswith('.json'):
            with open(os.path.join(ACF, name)) as fh:
                data = json.load(fh)
            if data.get('description', '').startswith('Bramidan block'):
                continue
            for k in json.dumps(data).split('"key": "')[1:]:
                keys.add(k.split('"')[0])

    def collect(obj):
        if isinstance(obj, dict):
            if 'key' in obj:
                if obj['key'] in keys:
                    sys.exit('Duplicate ACF key: ' + obj['key'])
                keys.add(obj['key'])
            for v in obj.values():
                collect(v)
        elif isinstance(obj, list):
            for v in obj:
                collect(v)

    fc_path = os.path.join(ACF, FC_GROUP + '.json')
    with open(fc_path) as fh:
        fc = json.load(fh)
    fc_field = fc['fields'][0]
    layouts = fc_field['layouts']

    new_layouts = {}
    for layout_name, label, grp in BLOCKS:
        collect(grp)
        with open(os.path.join(ACF, grp['key'] + '.json'), 'w') as fh:
            json.dump(grp, fh, indent=4, ensure_ascii=False)
            fh.write('\n')
        lkey = key('layout_', layout_name)
        new_layouts[lkey] = {
            'key': lkey,
            'name': layout_name,
            'label': label,
            'display': 'block',
            'sub_fields': [{
                'key': key('field_', 'fc/' + layout_name),
                'label': label,
                'name': layout_name.replace('_layout', ''),
                'aria-label': '',
                'type': 'clone',
                'instructions': '',
                'required': 0,
                'conditional_logic': 0,
                'wrapper': {'width': '', 'class': '', 'id': ''},
                'clone': [grp['key']],
                'display': 'seamless',
                'layout': 'block',
                'prefix_label': 0,
                'prefix_name': 0,
            }],
            'min': '',
            'max': '',
        }

    # Bramidan blocks first, then the starter's own layouts
    def has_group(layout):
        targets = [t for sf in layout.get('sub_fields', []) for t in sf.get('clone', [])]
        return all(os.path.exists(os.path.join(ACF, t + '.json')) for t in targets if t.startswith('group_'))

    # Keep the starter's layouts that still have a field group (drops empty placeholders)
    others = {k: v for k, v in layouts.items() if k not in new_layouts and has_group(v)}
    fc_field['layouts'] = {**new_layouts, **others}
    fc_field['button_label'] = 'Add block'
    fc['modified'] = STAMP
    with open(fc_path, 'w') as fh:
        json.dump(fc, fh, indent=4, ensure_ascii=False)
        fh.write('\n')
    print('Wrote %d block groups and updated the page builder.' % len(BLOCKS))


if __name__ == '__main__':
    main()
