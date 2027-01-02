<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1639 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l5 = 0;
$t0 = namespace\__loadI64($l1 + 288);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B4; }
$t2 = namespace\__loadI32($l1 + 280);
$l4 = ($l2 & 0xFFFFFFFF);
$l5 = (F334::run(($t2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3));
if (((($l5 & 255) !== 1))) { goto B8; }
$s0 = $l5 & -4294967295;
return $s0;
B8:
$l5 = 0;
if (((namespace\__loadI328U($l1 + 396)))) { goto B19; }
F2090::run($l0, $l1);
$t7 = namespace\__loadI64($l1 + 288);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B3; }
$l5 = (F334::run(((namespace\__loadI32($l1 + 280)) + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3));
B19:
$s0 = $l5;
return $s0;
B4:
namespace\f48(1782596857, 7);
namespace\__trap();
B3:
namespace\f48(1782596857, 26);
namespace\__trap();
}
}
