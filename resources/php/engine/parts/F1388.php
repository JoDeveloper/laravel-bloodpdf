<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1388 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 152);
$l5 = (namespace\__loadI64($l1 + 248));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B23; }
$t2 = namespace\__loadI32($l1 + 240);
namespace\f65(($l4 + 32) & 0xFFFFFFFF, ($t2 + $l6) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 96, -5764607523034234880);
namespace\__storeI32($l4 + 84, 0);
$l7 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 144, $l7);
$l8 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 136, $l8);
namespace\__storeI32($l4 + 132, (namespace\__loadI32($l4 + 36)));
$l9 = (namespace\__loadI32($l4 + 32));
namespace\__storeI32($l4 + 128, $l9);
$l10 = (int)(($l7 < -6917529027641081856));
$l9 = ($l10) ? (($l4 + 128) & 0xFFFFFFFF) : $l9;
namespace\__storeI32($l4 + 80, $l9);
$l7 = ($l10) ? (((($l7 >> 56) & 255)) & 31) : $l8;
namespace\__storeI64($l4 + 88, $l7);
$l8 = $l7;
$l10 = (namespace\f66(($l4 + 80) & 0xFFFFFFFF, 1248624)) & 1;
if ((($l10 === 0))) { goto B49; }
namespace\__storeI64($l4 + 72, -5764607523034234880);
namespace\__storeI64($l4 + 64, $l7);
namespace\__storeI32($l4 + 60, 0);
namespace\__storeI32($l4 + 56, $l9);
$l8 = $l7;
if (((((namespace\f885(($l4 + 56) & 0xFFFFFFFF, 1248192)) & 1) === 0))) { goto B49; }
$l8 = (\is_int($v64 = $l7 + -3) ? $v64 : namespace\__add64($l7, -3));
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B22; }
B49:
$l11 = ($l10) ? 9 : 0;
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B21; }
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
if ((($l11 === $l7))) { goto B71; }
$t15 = namespace\__loadI328S((($l9 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B20; }
B71:
if ((($l8 === $l7))) { goto B78; }
$t18 = namespace\__loadI328S((($l9 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= namespace\__s32(4294967231)))) { goto B19; }
B78:
namespace\f98(($l4 + 152) & 0xFFFFFFFF, ($l9 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l11) ? $v64 : namespace\__sub64($l8, $l11)));
if ((((namespace\__loadI64($l4 + 144)) < 1))) { goto B86; }
namespace\f64(($l4 + 128) & 0xFFFFFFFF);
B86:
namespace\f98(($l4 + 152) & 0xFFFFFFFF, 1097734, 1);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
B23:
if ((((namespace\__loadI64($l4 + 160)) !== 0))) { goto B98; }
if (((F1393::run(($l1 + 192) & 0xFFFFFFFF)) & 1)) { goto B98; }
if ((((namespace\__loadI64($l4 + 168)) === 0))) { goto B105; }
namespace\f85((namespace\__loadI6432U($l4 + 152)));
B105:
F312::run($l0);
goto B18;
B98:
F265::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 108, 0);
namespace\__storeI64($l4 + 344, 0);
$l7 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 120, $l7);
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l4 + 16)));
namespace\__storeI32($l4 + 104, (namespace\__loadI32($l4 + 8)));
F355::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, 0, 595.28, 841.89);
if ((($l7 < 1))) { goto B126; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B126:
F729::run($l0, $l1, ($l4 + 176) & 0xFFFFFFFF, $l2, $l3);
F361::run(($l4 + 176) & 0xFFFFFFFF);
goto B18;
B22:
namespace\f45(1112295791, 25);
namespace\__trap();
B21:
namespace\f48(1112295791, 34);
namespace\__trap();
B20:
namespace\f52(1112295791, 34);
namespace\__trap();
B19:
namespace\f52(1112295791, 34);
namespace\__trap();
B18:
$__bloodpdfEngineG0 = ($l4 + 352) & 0xFFFFFFFF;
}
}
