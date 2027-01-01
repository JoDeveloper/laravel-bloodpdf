<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F845 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$t0 = namespace\__loadI32($l0 + 72);
$t1 = namespace\__loadI32($l1 + 72);
if ((($t0 !== $t1))) { goto B3; }
$t3 = namespace\__loadI32($l0 + 76);
$t4 = namespace\__loadI32($l1 + 76);
if ((($t3 !== $t4))) { goto B3; }
$t6 = namespace\__loadI32($l0 + 80);
$t7 = namespace\__loadI32($l1 + 80);
if ((($t6 !== $t7))) { goto B3; }
if (((((F830::run($l0, $l1)) & 1) === 0))) { goto B3; }
if (((((F830::run(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF)) & 1) === 0))) { goto B3; }
$l2 = (F830::run(($l0 + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF));
B3:
return $l2;
}
}
