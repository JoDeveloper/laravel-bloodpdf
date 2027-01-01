<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1411 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0.15;
$l7 = $l7 * (0.017453292519943295);
$t0 = F1415::run($l7);
$l9 = $l1 - $l3;
$l10 = $t0 * (-$l9);
$l1 = $l6 * (0.017453292519943295);
$l6 = (F1416::run($l1));
$l2 = $l2 - $l4;
$l11 = (F1415::run($l1));
$l1 = (1.0) - (namespace\__fdiv((($l10 * $l6) + ($l2 * $l11)), $l5));
if ((($l1 < (0.15)))) { goto B2; }
if ((($l1 != $l1))) { goto B2; }
$l8 = $l1;
if ((($l1 != (0.15)))) { goto B2; }
$l8 = 0.15;
B2:
namespace\__storeF64($l0 + 8, $l4 + (namespace\__fdiv((($l2 * $l6) - ($l10 * $l11)), $l8)));
$t6 = F1416::run($l7);
namespace\__storeF64($l0, $l3 + (namespace\__fdiv(($l9 * $t6), $l8)));
}
}
