import app from 'flarum/forum/app';
import extractText from 'flarum/common/utils/extractText';

/**
 * The error message for a title outside the configured length, or null.
 */
export default function titleLengthError(title: string): string | null {
  const min = app.forum.attribute<number | null>('titleLengthMin');
  const max = app.forum.attribute<number | null>('titleLengthMax');

  if (min == null || max == null) {
    return null;
  }

  // The server counts characters, not UTF-16 code units.
  const length = [...title].length;

  if (length >= min && length <= max) {
    return null;
  }

  return extractText(app.translator.trans('datlechin-title-length.forum.title_length_message', { min, max }));
}
