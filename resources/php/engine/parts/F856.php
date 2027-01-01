<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F856 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
if ((($l1 !== $l3))) { goto B7; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B14; }
$s0 = 1;
return $s0;
B14:
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = namespace\__loadF64($l6);
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = namespace\__loadF64($l7);
if ((($t2 != $t3))) { goto B7; }
$t5 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
$t6 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
if ((($t5 != $t6))) { goto B7; }
$t8 = namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF));
$t9 = namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF));
if ((($t8 != $t9))) { goto B7; }
$t11 = namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF));
$t12 = namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF));
if ((($t11 != $t12))) { goto B7; }
if (((((F104::run(($l6 + 32) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF)) & 1) === 0))) { goto B7; }
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$t16 = namespace\__loadI328U((($l6 + 36) & 0xFFFFFFFF));
$t17 = namespace\__loadI328U((($l7 + 36) & 0xFFFFFFFF));
if ((($t16 === $t17))) { continue 1; }
break;
}
B7:
return $l4;
}
}
