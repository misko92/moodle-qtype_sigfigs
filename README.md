# Significant figures question type (qtype_sigfigs)

A Moodle question type for significant figures. Students type the answer to a calculation or a rounding problem, and it is marked on both the value and the significant figures, with feedback that says which one went wrong.

## Writing a question

Each line of **Problems** is one version of the question. Every student gets one line.

```
12.52 + 349.0 + 8.24
45.6 / 12.3 | a stone
2.2E4 * 5.1E-6
round 3.8471 to 3
```

- `+` and `-` use the decimal-places rule; `*` and `/` the significant-figures rule. One line can't mix the two.
- `round x to n` asks for rounding to n significant figures.
- Text after `|` is a note, shown with `{note}`. Lines starting with `#` are comments.
- In the question text, `{1}`, `{2}`, … are the numbers of the line, `{keep}` is n in a rounding line, `{answer}` the answer and `{unit}` the unit.

The form checks every line when the question is saved. Lines whose answer ends in an exact 5 (`1.575` to 3 significant figures) are refused, because teachers round those differently. So are answers whose last significant digit is a zero left of the ones place (300 to 2 significant figures), unless **Scientific notation** is on. An answer like 370 to 3 significant figures is written `370.`, with the decimal point.

## Settings

- **Unit**: shown after the answer box. It is never marked.
- **Scientific notation**: the answer must be in scientific notation.
- **Half marks for the right value**: the right value with the wrong number of significant figures (or decimal places) gets half the mark.
- **Help and explanations**: a fold-out "How sig figs work" box, and the rule explained in the feedback. Turn it off for tests.

## Marking

| Typed | Mark | Feedback |
|---|---|---|
| The answer | full | |
| The right value with too many or too few significant figures | half | how many it has and how many it should have |
| `370` for `370.` | half | a trailing zero counts only with a decimal point |
| The right value, not in scientific notation, when that is required | half | |
| Cut off instead of rounded, off by one in the last place, or another value | none | which of these it is |

Answers can be typed as `2.5E-3`, `2.5x10^-3`, `2.5*10^-3` or `2.5×10^(-3)`. A comma works as the decimal point, and a unit typed after the number is ignored. All arithmetic is exact (bcmath), with half-up rounding.

Strings are in English, Spanish and Mexican Spanish. filter_chemformula, if installed, shows `x10^-3` with a superscript.

## Requirements

Moodle 5.2 or later, PHP with the bcmath extension.

## Tests

- `php tests/run_standalone.php` runs about 3,000 checks of the reading, rounding and marking without Moodle.
- The PHPUnit suite is `qtype_sigfigs_testsuite`.

## License

GNU GPL v3 or later.
