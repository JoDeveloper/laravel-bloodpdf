<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F861 {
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
$t2 = namespace\__loadI328U((($l6 + 36) & 0xFFFFFFFF));
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = namespace\__loadI328U((($l7 + 36) & 0xFFFFFFFF));
if ((($t2 !== $t3))) { goto B7; }
$t5 = namespace\__loadF64($l6);
$t6 = namespace\__loadF64($l7);
if ((($t5 != $t6))) { goto B7; }
if (((((F105::run(($l6 + 32) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF)) & 1) === 0))) { goto B7; }
$t10 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
$t11 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
if ((($t10 != $t11))) { goto B7; }
$t13 = namespace\__loadI328U((($l6 + 37) & 0xFFFFFFFF));
$t14 = namespace\__loadI328U((($l7 + 37) & 0xFFFFFFFF));
if ((($t13 !== $t14))) { goto B7; }
$t16 = namespace\__loadI328U((($l6 + 38) & 0xFFFFFFFF));
$t17 = namespace\__loadI328U((($l7 + 38) & 0xFFFFFFFF));
if ((($t16 !== $t17))) { goto B7; }
$t19 = namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF));
$t20 = namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF));
if ((($t19 != $t20))) { goto B7; }
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$t22 = namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF));
$t23 = namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF));
if ((($t22 == $t23))) { continue 1; }
break;
}
B7:
return $l4;
}
}
