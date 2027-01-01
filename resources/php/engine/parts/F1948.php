<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1948 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l6 = 0;
$l4 = 0;
$l5 = (namespace\__loadI32($l3 + 84));
if ((($l5 === 0))) { goto B5; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l6 = $l5;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l5 = ($l1 + ((($l5 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l5 + 76);
$t4 = namespace\__loadI32($l3 + 76);
if ((($t3 !== $t4))) { goto B5; }
$l2 = 0;
$t6 = namespace\__loadI32($l5 + 80);
$t7 = namespace\__loadI32($l3 + 80);
if ((($t6 !== $t7))) { goto B4; }
$t9 = namespace\__loadI328U($l5 + 88);
$t10 = namespace\__loadI328U($l3 + 88);
$l3 = (int)(($t9 === $t10));
$l2 = ($l3) ? $l6 : 0;
$l4 = $l3;
goto B4;
B5:
$l2 = 0;
B4:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l4);
}
}
