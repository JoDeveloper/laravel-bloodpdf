<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2540 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$l5 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $t3;
$t4 = namespace\__loadI32($l1);
$l7 = ($l7) ? $l1 : $t4;
$l1 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B31; }
$l5 = (\is_int($v64 = $l9 + $l6) ? $v64 : namespace\__add64($l9, $l6));
if (((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B30; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B38; }
$l2 = $l8;
goto B23;
B38:
if ((((namespace\__loadI328U($l1)) !== 60))) { goto B22; }
if ((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) !== 47))) { goto B22; }
if ((($l9 === $l8))) { goto B50; }
$t13 = namespace\__loadI328S((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) <= namespace\__s32(4294967231)))) { goto B29; }
B50:
$l10 = (int)(($l5 === $l8));
if (($l10)) { goto B57; }
$t16 = namespace\__loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) <= namespace\__s32(4294967231)))) { goto B28; }
B57:
namespace\__storeI64($l4 + 24, -5764607523034234880);
namespace\__storeI64($l4 + 16, $l6);
namespace\__storeI32($l4 + 12, 0);
namespace\__storeI32($l4 + 8, ($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF);
if (((((F440::run(($l4 + 8) & 0xFFFFFFFF, $l3)) & 1) === 0))) { goto B22; }
if ((($l10 === 0))) { goto B72; }
$l5 = $l8;
goto B24;
B72:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B27; }
$l10 = (namespace\__loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l11 = ($l10 + 4294967287) & 0xFFFFFFFF;
if ((($l11 <= 23))) { goto B26; }
goto B25;
B31:
namespace\f45(475190844, 13);
namespace\__trap();
B30:
namespace\f45(475190844, 12);
namespace\__trap();
B29:
namespace\f52(475190844, 34);
namespace\__trap();
B28:
namespace\f52(475190844, 34);
namespace\__trap();
B27:
namespace\f48(475190844, 62);
namespace\__trap();
B26:
if ((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B24; }
B25:
if ((($l10 === 62))) { goto B24; }
if ((($l10 !== 47))) { goto B22; }
B24:
$l1 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l5))) { goto B23; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l7 !== 62))) { continue 1; }
break;
}
$l8 = $l5;
B23:
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B22:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
}
}
