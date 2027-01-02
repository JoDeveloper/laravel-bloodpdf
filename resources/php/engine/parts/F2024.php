<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2024 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
$l14 = 0.0;
$l13 = (F22::run(namespace\__fdiv(((F2035::run($l3, $l2)) * (180.0)), (3.141592653589793)), 360.0));
if (((((int)(($l13 < (0.0)))) === 0))) { goto B2; }
$l13 = $l13 + (360.0);
if ((($l13 != (360.0)))) { goto B2; }
$l13 = 0.0;
B2:
$l14 = (F22::run(namespace\__fdiv(((F2035::run($l6, $l5)) * (180.0)), (3.141592653589793)), 360.0));
if (((((int)(($l14 < (0.0)))) === 0))) { goto B13; }
$l14 = $l14 + (360.0);
if ((($l14 != (360.0)))) { goto B13; }
$l14 = 0.0;
B13:
$l6 = (F945::run($l5, $l6));
$l2 = (F945::run($l2, $l3));
$l13 = namespace\__fdiv(((F2019::run($l13, (int)(($l2 <= $l11)), $l14, (int)(($l6 <= $l11)), $l7, $l8, $l12)) * (3.141592653589793)), (180.0));
$l14 = (F211::run($l13));
$l2 = ($l9 * $l2) + ($l10 * $l6);
$t12 = F212::run($l13);
namespace\__storeF64($l0 + 16, $l2 * $t12);
namespace\__storeF64($l0 + 8, $l2 * $l14);
namespace\__storeF64($l0, ($l1 * $l9) + ($l4 * $l10));
}
}
