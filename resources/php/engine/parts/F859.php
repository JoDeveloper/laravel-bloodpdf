<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F859 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
if ((($l1 === $l3))) { goto B10; }
$l4 = 0;
goto B9;
B10:
$l3 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((((int)(($l3 === 0))) === 0))) { goto B20; }
$s0 = 1;
return $s0;
B20:
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$l1 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t3 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l1 < -6917529027641081856));
$l1 = ($l7) ? (((($l1 >> 56) & 255)) & 31) : $t3;
$l8 = ($l2 + $l5) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l8 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l8 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((($l1 !== (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t5)))) { goto B9; }
if ((($l1 === 0))) { goto B41; }
$t8 = namespace\__loadI32($l6);
$t9 = namespace\__loadI32($l8);
if (((namespace\f21(($l7) ? $l6 : $t8, ($l10) ? $l8 : $t9, ($l1 & 0xFFFFFFFF))))) { goto B9; }
B41:
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$t12 = namespace\__loadI32((($l6 + 24) & 0xFFFFFFFF));
$t13 = namespace\__loadI32((($l8 + 24) & 0xFFFFFFFF));
if ((($t12 === $t13))) { continue 1; }
break;
}
B9:
return $l4;
}
}
