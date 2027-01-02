<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F869 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
if ((($l1 === $l3))) { goto B11; }
$l4 = 0;
goto B10;
B11:
$l3 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((((int)(($l3 === 0))) === 0))) { goto B21; }
$s0 = 1;
return $s0;
B21:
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
if ((($l1 !== (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t5)))) { goto B10; }
if ((($l1 === 0))) { goto B42; }
$t8 = namespace\__loadI32($l6);
$t9 = namespace\__loadI32($l8);
if (((namespace\f21(($l7) ? $l6 : $t8, ($l10) ? $l8 : $t9, ($l1 & 0xFFFFFFFF))))) { goto B10; }
B42:
$l1 = (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF)));
$t13 = namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF));
$l7 = (int)(($l1 < -6917529027641081856));
$l1 = ($l7) ? (((($l1 >> 56) & 255)) & 31) : $t13;
$l9 = (namespace\__loadI64((($l8 + 40) & 0xFFFFFFFF)));
$t15 = namespace\__loadI64((($l8 + 32) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((($l1 !== (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t15)))) { goto B10; }
if ((($l1 === 0))) { goto B62; }
$l11 = ($l6 + 24) & 0xFFFFFFFF;
$t18 = namespace\__loadI32($l11);
$t19 = ($l7) ? $l11 : $t18;
$l7 = ($l8 + 24) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l7);
if (((namespace\f21($t19, ($l10) ? $l7 : $t20, ($l1 & 0xFFFFFFFF))))) { goto B10; }
B62:
$t23 = namespace\__loadF64((($l6 + 48) & 0xFFFFFFFF));
$t24 = namespace\__loadF64((($l8 + 48) & 0xFFFFFFFF));
if ((($t23 != $t24))) { goto B10; }
$t26 = namespace\__loadF64((($l6 + 56) & 0xFFFFFFFF));
$t27 = namespace\__loadF64((($l8 + 56) & 0xFFFFFFFF));
if ((($t26 != $t27))) { goto B10; }
$t29 = namespace\__loadF64((($l6 + 64) & 0xFFFFFFFF));
$t30 = namespace\__loadF64((($l8 + 64) & 0xFFFFFFFF));
if ((($t29 != $t30))) { goto B10; }
$l5 = ($l5 + 80) & 0xFFFFFFFF;
$t32 = namespace\__loadF64((($l6 + 72) & 0xFFFFFFFF));
$t33 = namespace\__loadF64((($l8 + 72) & 0xFFFFFFFF));
if ((($t32 == $t33))) { continue 1; }
break;
}
B10:
return $l4;
}
}
