<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1259 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l4 = ($l4) ? $l1 : $t2;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B14; }
$l7 = ($l6 & 0xFFFFFFFF);
$l1 = ($l4 + $l7) & 0xFFFFFFFF;
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l3))) { goto B26; }
$l3 = $l5;
goto B23;
B26:
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 59))) { goto B23; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B23:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l1 = ($l4 + $l7) & 0xFFFFFFFF;
$t8 = namespace\__loadI328S($l1);
if (((($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= namespace\__s32(4294967231)))) { goto B41; }
if ((($l3 === $l5))) { goto B49; }
$t11 = namespace\__loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= namespace\__s32(4294967231)))) { goto B15; }
B49:
namespace\__storeI64($l2 + 24, -5764607523034234880);
namespace\__storeI32($l2 + 12, 0);
namespace\__storeI32($l2 + 8, $l1);
namespace\__storeI64($l2 + 16, (\is_int($v64 = $l3 - $l6) ? $v64 : namespace\__sub64($l3, $l6)));
if (((namespace\f343($l0, ($l2 + 8) & 0xFFFFFFFF)) & 1)) { goto B14; }
B42:
$l6 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
B41:
break;
}
namespace\f52(970843408, 39);
namespace\__trap();
B15:
namespace\f52(970843408, 39);
namespace\__trap();
B14:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (int)((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
}
}
