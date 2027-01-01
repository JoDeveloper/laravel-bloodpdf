<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F847 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$t0 = namespace\__loadF64($l0);
$t1 = namespace\__loadF64($l1);
if ((($t0 != $t1))) { goto B3; }
$t3 = namespace\__loadI328U($l0 + 12);
$t4 = namespace\__loadI328U($l1 + 12);
if ((($t3 !== $t4))) { goto B3; }
if (((((F104::run(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B3; }
$t8 = namespace\__loadI328U($l0 + 13);
$t9 = namespace\__loadI328U($l1 + 13);
if ((($t8 !== $t9))) { goto B3; }
$t11 = namespace\__loadI328U($l0 + 14);
$t12 = namespace\__loadI328U($l1 + 14);
$l2 = (int)(($t11 === $t12));
B3:
return $l2;
}
}
