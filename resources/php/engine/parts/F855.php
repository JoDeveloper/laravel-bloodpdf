<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F855 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if ((($l1 === $l3))) { goto B7; }
$l4 = 0;
goto B6;
B7:
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B17; }
$s0 = 1;
return $s0;
B17:
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = namespace\__loadI328U((($l6 + 48) & 0xFFFFFFFF));
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = namespace\__loadI328U((($l7 + 48) & 0xFFFFFFFF));
if ((($t2 !== $t3))) { goto B6; }
$t5 = namespace\__loadF64($l6);
$t6 = namespace\__loadF64($l7);
if ((($t5 != $t6))) { goto B6; }
$t8 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
$t9 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
if ((($t8 != $t9))) { goto B6; }
$t11 = namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF));
$t12 = namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF));
if ((($t11 != $t12))) { goto B6; }
$t14 = namespace\__loadI328U((($l6 + 49) & 0xFFFFFFFF));
$t15 = namespace\__loadI328U((($l7 + 49) & 0xFFFFFFFF));
if ((($t14 !== $t15))) { goto B6; }
$t17 = namespace\__loadI328U((($l6 + 50) & 0xFFFFFFFF));
$t18 = namespace\__loadI328U((($l7 + 50) & 0xFFFFFFFF));
if ((($t17 !== $t18))) { goto B6; }
$t20 = namespace\__loadI328U((($l6 + 51) & 0xFFFFFFFF));
$t21 = namespace\__loadI328U((($l7 + 51) & 0xFFFFFFFF));
if ((($t20 !== $t21))) { goto B6; }
$t23 = namespace\__loadI328U((($l6 + 52) & 0xFFFFFFFF));
$t24 = namespace\__loadI328U((($l7 + 52) & 0xFFFFFFFF));
if ((($t23 !== $t24))) { goto B6; }
$t26 = namespace\__loadI328U((($l6 + 53) & 0xFFFFFFFF));
$t27 = namespace\__loadI328U((($l7 + 53) & 0xFFFFFFFF));
if ((($t26 !== $t27))) { goto B6; }
$t29 = namespace\__loadI328U((($l6 + 54) & 0xFFFFFFFF));
$t30 = namespace\__loadI328U((($l7 + 54) & 0xFFFFFFFF));
if ((($t29 !== $t30))) { goto B6; }
$t32 = namespace\__loadI328U((($l6 + 55) & 0xFFFFFFFF));
$t33 = namespace\__loadI328U((($l7 + 55) & 0xFFFFFFFF));
if ((($t32 !== $t33))) { goto B6; }
$t35 = namespace\__loadI328U((($l6 + 56) & 0xFFFFFFFF));
$t36 = namespace\__loadI328U((($l7 + 56) & 0xFFFFFFFF));
if ((($t35 !== $t36))) { goto B6; }
$t38 = namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF));
$t39 = namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF));
if ((($t38 != $t39))) { goto B6; }
$t41 = namespace\__loadF64((($l6 + 32) & 0xFFFFFFFF));
$t42 = namespace\__loadF64((($l7 + 32) & 0xFFFFFFFF));
if ((($t41 != $t42))) { goto B6; }
$l5 = ($l5 + 64) & 0xFFFFFFFF;
$t44 = namespace\__loadF64((($l6 + 40) & 0xFFFFFFFF));
$t45 = namespace\__loadF64((($l7 + 40) & 0xFFFFFFFF));
if ((($t44 == $t45))) { continue 1; }
break;
}
B6:
return $l4;
}
}
