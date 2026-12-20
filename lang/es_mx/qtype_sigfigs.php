<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for the sig figs question type (Spanish).
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['answer'] = 'Respuesta';
$string['class_nopoint'] = 'Valor correcto, sin punto decimal';
$string['class_notation'] = 'Valor correcto, no en notación científica';
$string['class_right'] = 'Correcta';
$string['class_rounding'] = 'Último dígito mal redondeado';
$string['class_toofew'] = 'Valor correcto, redondeado de más';
$string['class_toomany'] = 'Valor correcto, demasiadas cifras significativas';
$string['class_truncated'] = 'Cortado en vez de redondeado';
$string['class_value'] = 'Valor incorrecto';
$string['correctansweris'] = 'La respuesta correcta es {$a}.';
$string['count_many'] = '{$a} cifras significativas';
$string['count_one'] = '1 cifra significativa';
$string['howto'] = 'Cómo funcionan las cifras significativas';
$string['howto_add_1'] = '<strong>Busca</strong> el último lugar decimal de cada medición (décimas, centésimas …).';
$string['howto_add_2'] = '<strong>Calcula</strong>, sin redondear todavía.';
$string['howto_add_3'] = '<strong>Redondea</strong> la respuesta al último lugar decimal de la medición menos precisa.';
$string['howto_multiply_1'] = '<strong>Cuenta</strong> las cifras significativas de cada medición.';
$string['howto_multiply_2'] = '<strong>Calcula</strong>, sin redondear todavía.';
$string['howto_multiply_3'] = '<strong>Redondea</strong> la respuesta a tantas cifras significativas como la medición que tiene menos.';
$string['howto_round_1'] = '<strong>Cuenta</strong> las cifras significativas que necesitas, empezando en el primer dígito que no es cero.';
$string['howto_round_2'] = '<strong>Mira</strong> el siguiente dígito: 5 o más redondea hacia arriba; menos de 5 deja el último dígito igual.';
$string['howto_round_3'] = '<strong>Quita</strong> los dígitos que sobran. Antes del punto decimal se convierten en ceros.';
$string['howto_typing'] = '<strong>Cómo escribir:</strong> escribe solo el número; la unidad está junto a la casilla. Para notación científica escribe <code>2.5E-3</code> o <code>2.5x10^-3</code>.';
$string['howto_typing_sci'] = '<strong>Cómo escribir:</strong> escribe la respuesta en notación científica: <code>2.5E-3</code> o <code>2.5x10^-3</code>. La unidad está junto a la casilla.';
$string['howto_zeros'] = '<strong>Ceros:</strong> los ceros entre dígitos cuentan (305 tiene 3). Los ceros al inicio nunca cuentan (0.0047 tiene 2). Los ceros al final cuentan solo si hay punto decimal (4700 tiene 2, 4.700 tiene 4).';
$string['key_ambiguous'] = 'la respuesta {$a} necesitaría ceros al final que ningún punto decimal puede mostrar. Usa otros números, o pon "Notación científica" en Sí.';
$string['key_keep'] = 'no se puede redondear a {$a} cifras significativas.';
$string['key_line'] = 'Línea {$a->line}: {$a->problem}';
$string['key_mixed'] = 'usa + y − o × y ÷ en una línea, no los dos: {$a}';
$string['key_number'] = '"{$a}" no es un número que se pueda usar.';
$string['key_tie'] = 'el resultado {$a} está exactamente a la mitad, así que el redondeo depende de la regla que se enseña. Cambia un número.';
$string['key_zero'] = 'la respuesta es cero.';
$string['keyheader'] = 'Los problemas';
$string['msg_nopoint'] = 'Valor correcto, pero {$a->typed} tiene solo {$a->n}: un cero al final cuenta solo con punto decimal. Escribe {$a->typed}. para mostrar que es significativo.';
$string['msg_notation'] = 'Valor y cifras significativas correctos, pero escríbelo en notación científica, como <code>5.2E4</code> o <code>5.2x10^4</code>.';
$string['msg_right_place'] = '¡Correcto! La respuesta llega hasta el lugar de las {$a->place}.';
$string['msg_right_sf'] = '¡Correcto! La respuesta tiene {$a->k}.';
$string['msg_rounding'] = 'Casi, pero el último dígito está mal por uno. Revisa el redondeo: si el primer dígito que quitas es 5 o más, redondea hacia arriba; si no, deja el último dígito igual.';
$string['msg_toofew_place'] = 'Valor correcto, pero redondeado de más: {$a->typed} termina en el lugar de las {$a->theirplace}, y la respuesta debe llegar hasta el lugar de las {$a->place}.';
$string['msg_toofew_sf'] = 'Valor correcto, pero redondeado de más: {$a->typed} tiene solo {$a->n}, y la respuesta debe tener {$a->k}.';
$string['msg_toomany_place'] = 'Valor correcto, pero con demasiados decimales: {$a->typed} llega hasta el lugar de las {$a->theirplace}, y la respuesta debe terminar en el lugar de las {$a->place}.';
$string['msg_toomany_sf'] = 'Valor correcto, pero con demasiadas cifras significativas: {$a->typed} tiene {$a->n}, y la respuesta debe tener {$a->k}.';
$string['msg_truncated'] = 'Casi: cortaste los dígitos que sobran. Redondea: si el primer dígito que quitas es 5 o más, sube el último dígito.';
$string['msg_value'] = 'Este no es el valor correcto. Revisa tu cálculo.';
$string['notanumber'] = 'Escribe un número, como 2.50 o 2.5E-3.';
$string['partialcredit'] = 'Medio punto por el valor correcto';
$string['partialcredit_help'] = 'Sí: una respuesta con el valor correcto pero con demasiadas o muy pocas cifras significativas (o sin notación científica cuando se pide) recibe la mitad de los puntos. No: solo una respuesta totalmente correcta recibe puntos.';
$string['place_hundreds'] = 'centenas';
$string['place_hundredths'] = 'centésimas';
$string['place_ones'] = 'unidades';
$string['place_power'] = '10^{$a}';
$string['place_tens'] = 'decenas';
$string['place_tenthousandths'] = 'diezmilésimas';
$string['place_tenths'] = 'décimas';
$string['place_thousands'] = 'millares';
$string['place_thousandths'] = 'milésimas';
$string['pleaseanswer'] = 'Escribe una respuesta.';
$string['pluginname'] = 'Cifras significativas';
$string['pluginname_help'] = 'Los estudiantes escriben un número calculado o redondeado. Se califica por su valor y por sus cifras significativas, y la retroalimentación dice qué corregir.';
$string['pluginnameadding'] = 'Agregar una pregunta de cifras significativas';
$string['pluginnameediting'] = 'Editar una pregunta de cifras significativas';
$string['pluginnamesummary'] = 'Los estudiantes escriben un número calculado o redondeado, calificado por su valor y sus cifras significativas.';
$string['privacy:metadata'] = 'El tipo de pregunta de cifras significativas no guarda datos personales propios. Las respuestas las guarda el motor de preguntas.';
$string['problems'] = 'Problemas';
$string['regradeissuenumversions'] = 'El número de versiones ha cambiado.';
$string['rule_add'] = 'Al sumar y restar, redondea al último lugar decimal de la medición menos precisa. Aquí es {$a->weakest}, que llega hasta el lugar de las {$a->place}, así que la respuesta es {$a->answer}.';
$string['rule_multiply'] = 'Al multiplicar y dividir, la respuesta tiene tantas cifras significativas como la medición que tiene menos. Aquí es {$a->weakest}, con {$a->k}, así que la respuesta es {$a->answer}.';
$string['rule_round'] = 'Cuenta {$a->k} empezando en el primer dígito que no es cero y mira el siguiente dígito: 5 o más redondea hacia arriba. La respuesta es {$a->answer}.';
$string['scientific'] = 'Notación científica';
$string['showhints'] = 'Ayuda y explicaciones';
$string['unit'] = 'Unidad';
