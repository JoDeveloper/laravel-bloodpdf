<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F164 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$t0 = namespace\__loadI328U($l0 + 16);
$t1 = namespace\__loadI328U($l1 + 16);
if ((($t0 !== $t1))) { goto B3; }
$t3 = namespace\__loadF64($l0);
$t4 = namespace\__loadF64($l1);
if ((($t3 != $t4))) { goto B3; }
$t6 = namespace\__loadF64($l0 + 8);
$t7 = namespace\__loadF64($l1 + 8);
if ((($t6 != $t7))) { goto B3; }
$l2 = 1;
B3:
return $l2;
}
}
