<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1769 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$t0 = namespace\__loadF64($l0);
$t1 = namespace\__loadF64($l1);
if ((($t0 != $t1))) { goto B3; }
$t3 = namespace\__loadF64($l0 + 8);
$t4 = namespace\__loadF64($l1 + 8);
if ((($t3 != $t4))) { goto B3; }
$t6 = namespace\__loadF64($l0 + 16);
$t7 = namespace\__loadF64($l1 + 16);
if ((($t6 != $t7))) { goto B3; }
$t9 = namespace\__loadF64($l0 + 24);
$t10 = namespace\__loadF64($l1 + 24);
if ((($t9 != $t10))) { goto B3; }
$l2 = 1;
B3:
return $l2;
}
}
