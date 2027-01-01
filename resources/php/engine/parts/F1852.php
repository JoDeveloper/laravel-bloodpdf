<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1852 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l6 = 0;
$l4 = 0;
$l5 = (namespace\__loadF64($l0));
if (((((int)(($l5 > (0.0)))) === 0))) { goto B4; }
$l6 = (namespace\__loadI328U($l0 + 12));
if ((($l6 < 2))) { goto B4; }
$t4 = namespace\__loadF64($l1);
if ((($l5 != $t4))) { goto B4; }
$t6 = namespace\__loadF64($l2);
if ((($l5 != $t6))) { goto B4; }
$t8 = namespace\__loadF64($l3);
if ((($l5 != $t8))) { goto B4; }
$t10 = namespace\__loadI328U($l1 + 12);
if ((($l6 !== ($t10 & 255)))) { goto B4; }
$t12 = namespace\__loadI328U($l2 + 12);
if ((($l6 !== ($t12 & 255)))) { goto B4; }
$t14 = namespace\__loadI328U($l3 + 12);
if ((($l6 !== ($t14 & 255)))) { goto B4; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
if (((((F104::run($l0, ($l1 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B4; }
if (((((F104::run($l0, ($l2 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B4; }
$l4 = (F104::run($l0, ($l3 + 8) & 0xFFFFFFFF));
B4:
return $l4;
}
}
