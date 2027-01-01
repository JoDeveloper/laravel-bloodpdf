<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2490 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l2 + 48) & 0xFFFFFFFF;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B21; }
$l12 = (namespace\__loadI32((($l6 + 4294967284) & 0xFFFFFFFF)));
if ((($l8 !== 0))) { goto B29; }
$l10 = (namespace\__loadI32((($l6 + 4294967292) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI32((($l6 + 4294967288) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32($l6));
$l7 = $l12;
goto B28;
B29:
$l13 = (namespace\__loadI32((($l6 + 4294967292) & 0xFFFFFFFF)));
$l10 = ((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10))) ? $l13 : $l10;
$l13 = (namespace\__loadI32((($l6 + 4294967288) & 0xFFFFFFFF)));
$l11 = ((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11))) ? $l13 : $l11;
$l7 = ((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7))) ? $l12 : $l7;
$l12 = (namespace\__loadI32($l6));
$l9 = ((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9))) ? $l12 : $l9;
B28:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
B21:
namespace\__zero24($l5 + 56);
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1094465, 234);
$l6 = ($l2 + 52) & 0xFFFFFFFF;
$l8 = $l3;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B64; }
$l15 = 1;
if (((namespace\__loadI32($l6)))) { goto B70; }
$l15 = (namespace\__loadI64((($l6 + 4294967260) & 0xFFFFFFFF)));
$t13 = namespace\__loadI64((($l6 + 4294967252) & 0xFFFFFFFF));
$l15 = ((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t13) !== 0)));
B70:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + $l15) ? $v64 : namespace\__add64($l14, $l15));
continue 1;
}
B64:
if ((($l14 === 0))) { goto B85; }
$l16 = ($l2 + 4294967232) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B85; }
$l8 = (\is_int($v64 = $l14 - $l17) ? $v64 : namespace\__sub64($l14, $l17));
$l18 = ((($l8 ^ \PHP_INT_MIN) < (100 ^ \PHP_INT_MIN))) ? $l8 : 100;
F726::run(($l5 + 56) & 0xFFFFFFFF, $l18);
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1093937, 13);
$l8 = 0;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l16 + (((($l8 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B104; }
$l15 = (namespace\__loadI64((($l6 + 80) & 0xFFFFFFFF)));
$t18 = namespace\__loadI64((($l6 + 72) & 0xFFFFFFFF));
$l13 = (int)(($l15 < -6917529027641081856));
$l15 = ($l13) ? (((($l15 >> 56) & 255)) & 31) : $t18;
$l12 = ($l6 + 64) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l21 = (namespace\__loadI32((($l6 + 116) & 0xFFFFFFFF)));
if (($l21)) { goto B116; }
$l6 = $l12;
if ((($l15 === 0))) { continue 1; }
B116:
break;
}
if (((($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B127; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B127; }
namespace\f99(($l5 + 56) & 0xFFFFFFFF, 60);
$t24 = namespace\__loadI328U($l12 + 56);
F1793::run(($l5 + 56) & 0xFFFFFFFF, $t24);
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1068467, 3);
if ((($l15 === 0))) { goto B137; }
namespace\__storeI64($l5 + 48, 0);
namespace\__storeI64($l5 + 40, $l15);
$t26 = namespace\__loadI32($l12);
namespace\__storeI32($l5 + 32, ($l13) ? $l12 : $t26);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (F719::run(($l5 + 32) & 0xFFFFFFFF));
if ((($l6 === 1114112))) { goto B136; }
F1777::run(($l5 + 56) & 0xFFFFFFFF, $l6);
continue 1;
}
B137:
F1777::run(($l5 + 56) & 0xFFFFFFFF, $l21);
B136:
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1097045, 2);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
B127:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
B104:
break;
}
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1093951, 10);
$l17 = (\is_int($v64 = $l18 + $l17) ? $v64 : namespace\__add64($l18, $l17));
continue 1;
}
B85:
namespace\f98(($l5 + 56) & 0xFFFFFFFF, 1094700, 62);
$l6 = (namespace\__loadI32($l5 + 56));
$l8 = (namespace\__loadI64($l5 + 64));
$l12 = (F1124::run($l1, 1097352, 0, (($l8 === 0)) ? 1298688 : $l6, $l8, $l4));
if ((((namespace\__loadI64($l5 + 72)) === 0))) { goto B176; }
namespace\f85($l6);
B176:
namespace\__zero24($l5 + 8);
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1060466, 42);
F2014::run(($l5 + 8) & 0xFFFFFFFF, ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7), ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11), ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10), ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9));
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1068363, 49);
$l6 = ($l2 + 28) & 0xFFFFFFFF;
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B190; }
$t35 = namespace\__loadI648U((($l6 + 28) & 0xFFFFFFFF));
$t36 = namespace\__loadI32($l6);
F1812::run(($l5 + 8) & 0xFFFFFFFF, 1247544, $t35, $t36);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
B190:
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1088252, 48);
$l6 = ($l2 + 56) & 0xFFFFFFFF;
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B206; }
$t38 = namespace\__loadI648U($l6);
F1422::run(($l5 + 8) & 0xFFFFFFFF, 1247544, $t38);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
B206:
F1422::run(($l5 + 8) & 0xFFFFFFFF, 1246416, $l3);
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1060744, 10);
$l6 = ($l2 + 32) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B222; }
if ((($l8 === 0))) { goto B227; }
namespace\f99(($l5 + 8) & 0xFFFFFFFF, 32);
B227:
$t41 = namespace\__loadI6432S($l6);
F2015::run(($l5 + 8) & 0xFFFFFFFF, $t41);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
B222:
F904::run(($l5 + 8) & 0xFFFFFFFF, 1247184, $l12);
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1068101, 3);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 8)));
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
