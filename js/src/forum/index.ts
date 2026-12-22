import app from 'flarum/forum/app';
import { extend, override } from 'flarum/common/extend';
import type DiscussionComposer from 'flarum/forum/components/DiscussionComposer';
import type RenameDiscussionModal from 'flarum/forum/components/RenameDiscussionModal';
import type { AlertIdentifier } from 'flarum/common/states/AlertManagerState';
import type Mithril from 'mithril';
import titleLengthError from './titleLengthError';

let alert: AlertIdentifier | null = null;

app.initializers.add('datlechin-title-length', () => {
  extend<DiscussionComposer, 'headerItems'>('flarum/forum/components/DiscussionComposer', 'headerItems', function (items) {
    const max = app.forum.attribute<number | null>('titleLengthMax');

    if (max == null || !items.has('discussionTitle')) {
      return;
    }

    const heading = items.get('discussionTitle') as Mithril.Vnode;
    const input = (heading.children as Mithril.Vnode<Record<string, unknown>>[] | undefined)?.[0];

    if (input?.tag === 'input') {
      input.attrs.maxlength = max;
    }
  });

  override<DiscussionComposer, 'onsubmit'>('flarum/forum/components/DiscussionComposer', 'onsubmit', function (original) {
    const error = titleLengthError(this.title?.() ?? '');

    if (alert !== null) {
      app.alerts.dismiss(alert);
      alert = null;
    }

    if (error) {
      alert = app.alerts.show({ type: 'error' }, error);
      this.$('.DiscussionComposer-title').trigger('focus');

      return;
    }

    original();
  });

  override<RenameDiscussionModal, 'onsubmit'>('flarum/forum/components/RenameDiscussionModal', 'onsubmit', function (original, e) {
    const title = this.newTitle();
    const error = title && title !== this.currentTitle ? titleLengthError(title) : null;

    if (error) {
      e.preventDefault();
      this.alertAttrs = { type: 'error', content: error };

      return;
    }

    this.alertAttrs = null;

    return original(e);
  });
});
