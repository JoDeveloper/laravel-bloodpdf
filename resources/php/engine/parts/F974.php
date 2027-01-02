<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F974 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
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
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 4544) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l2))) { goto B20; }
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l4))) { goto B26; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l6))) { goto B30; }
$l12 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = (namespace\__loadI64($l0 + 4552));
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l5 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l0 + 4544));
$l14 = ((($l17 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B45; }
$l11 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l11 < -6917529027641081856));
$l19 = ($l18) ? (((($l11 >> 56) & 255)) & 31) : $t7;
$l11 = (namespace\__loadI64($l16 + 16));
$t9 = namespace\__loadI64($l16 + 8);
$l20 = (int)(($l11 < -6917529027641081856));
if ((($l19 !== (($l20) ? (((($l11 >> 56) & 255)) & 31) : $t9)))) { goto B51; }
if ((($l19 === 0))) { goto B50; }
$t12 = namespace\__loadI32($l14);
$t13 = namespace\__loadI32($l16);
if ((((namespace\f21(($l18) ? $l14 : $t12, ($l20) ? $l16 : $t13, ($l19 & 0xFFFFFFFF))) === 0))) { goto B50; }
B51:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l14 = ($l14 + 4294967264) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
continue 1;
B50:
break;
}
$l14 = (namespace\__loadI32($l16 + 24));
if ((((namespace\__loadI64($l0 + 4560)) !== 0))) { goto B80; }
namespace\__store24($l8, 0, $l13, $l17);
F1403::run($l8, $l13, $l13, 4001820393);
$l17 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 4544, (namespace\__loadI64($l8 + 16)), $l10, $l17);
B80:
namespace\__storeI32((($l17 + (($l15 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l14);
$l10 = $l12;
continue 1;
B45:
$l10 = (namespace\__loadI64($l16 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l16)));
if ((($l10 > 0))) { goto B111; }
if ((($l10 !== -5764607523034234880))) { goto B110; }
B111:
namespace\f115($l8);
B110:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l16 + 24)));
F1747::run($l9, $l8);
$l10 = $l12;
continue 1;
}
B30:
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
return;
B26:
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = (namespace\__loadI64($l0 + 4552));
$l10 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l13 & 0xFFFFFFFF);
$l16 = ($l14 << (5 & 31)) & 0xFFFFFFFF;
$l18 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l3 + (((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l0 + 4544));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === -1))) { goto B141; }
$l15 = ($l21 + $l16) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l15 + 4294967280) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l15 + 4294967272) & 0xFFFFFFFF));
$l20 = (int)(($l11 < -6917529027641081856));
$l19 = ($l20) ? (((($l11 >> 56) & 255)) & 31) : $t32;
$l11 = (namespace\__loadI64($l14 + 16));
$t34 = namespace\__loadI64($l14 + 8);
$l17 = (int)(($l11 < -6917529027641081856));
if ((($l19 !== (($l17) ? (((($l11 >> 56) & 255)) & 31) : $t34)))) { goto B147; }
$l15 = ($l15 + 4294967264) & 0xFFFFFFFF;
if ((($l19 === 0))) { goto B146; }
$t37 = namespace\__loadI32($l15);
$t38 = namespace\__loadI32($l14);
if ((((namespace\f21(($l20) ? $l15 : $t37, ($l17) ? $l14 : $t38, ($l19 & 0xFFFFFFFF))) === 0))) { goto B146; }
B147:
$l16 = ($l16 + 4294967264) & 0xFFFFFFFF;
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
B146:
break;
}
if ((!(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B140; }
$l16 = (namespace\__loadI32($l15 + 24));
$l15 = (namespace\__loadI32($l14 + 24));
$l14 = ($l16 + $l15) & 0xFFFFFFFF;
$l14 = (((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) ^ ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < ($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16))))) ? (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >> (31 & 31)) & 0xFFFFFFFF) ^ 2147483648) : $l14;
if ((((namespace\__loadI64($l0 + 4560)) !== 0))) { goto B184; }
namespace\__store24($l8, 0, $l13, $l21);
F1403::run($l8, $l13, $l13, 4001820393);
$l21 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 4544, (namespace\__loadI64($l8 + 16)), $l10, $l21);
B184:
namespace\__storeI32((($l21 + (($l18 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l14);
$l11 = $l12;
continue 1;
B141:
$l10 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l14)));
if ((($l10 > 0))) { goto B215; }
if ((($l10 !== -5764607523034234880))) { goto B214; }
B215:
namespace\f115($l8);
B214:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l14 + 24)));
F1747::run($l9, $l8);
$l11 = $l12;
continue 1;
B140:
break;
}
namespace\f48(2000910196, 117);
namespace\__trap();
B20:
$l12 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = (namespace\__loadI64($l0 + 4552));
$l16 = ($l13 & 0xFFFFFFFF);
$l14 = ($l16 << (5 & 31)) & 0xFFFFFFFF;
$l15 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l1 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l0 + 4544));
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B245; }
$l16 = ($l17 + $l14) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32((($l16 + 4294967292) & 0xFFFFFFFF)));
if ((($l18 < $l7))) { goto B245; }
if ((($l18 !== $l7))) { goto B256; }
$l11 = (namespace\__loadI64((($l16 + 4294967280) & 0xFFFFFFFF)));
$t62 = namespace\__loadI64((($l16 + 4294967272) & 0xFFFFFFFF));
$l18 = (int)(($l11 < -6917529027641081856));
$l19 = ($l18) ? (((($l11 >> 56) & 255)) & 31) : $t62;
$l11 = (namespace\__loadI64($l20 + 16));
$t64 = namespace\__loadI64($l20 + 8);
$l21 = (int)(($l11 < -6917529027641081856));
if ((($l19 !== (($l21) ? (((($l11 >> 56) & 255)) & 31) : $t64)))) { goto B256; }
if ((($l19 === 0))) { goto B255; }
$l16 = ($l16 + 4294967264) & 0xFFFFFFFF;
$t67 = namespace\__loadI32($l16);
$t68 = namespace\__loadI32($l20);
if ((((namespace\f21(($l18) ? $l16 : $t67, ($l21) ? $l20 : $t68, ($l19 & 0xFFFFFFFF))) === 0))) { goto B255; }
B256:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l14 = ($l14 + 4294967264) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
continue 1;
B255:
break;
}
$l14 = (namespace\__loadI32($l20 + 24));
if ((((namespace\__loadI64($l0 + 4560)) !== 0))) { goto B288; }
namespace\__store24($l8, 0, $l13, $l17);
F1403::run($l8, $l13, $l13, 4001820393);
$l17 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 4544, (namespace\__loadI64($l8 + 16)), $l10, $l17);
B288:
namespace\__storeI32((($l17 + (($l15 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l14);
$l10 = $l12;
continue 1;
B245:
$l10 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l20)));
if ((($l10 > 0))) { goto B319; }
if ((($l10 !== -5764607523034234880))) { goto B318; }
B319:
namespace\f115($l8);
B318:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l20 + 24)));
F1747::run($l9, $l8);
$l10 = $l12;
continue 1;
}
}
}
