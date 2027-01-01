<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F939 {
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
$l9 = ($l0 + 3272) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l2))) { goto B20; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l4))) { goto B26; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l6))) { goto B30; }
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l12 = (namespace\__loadI64($l0 + 3280));
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l5 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l0 + 3272));
$l13 = ((($l16 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B45; }
$l17 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t7;
$l17 = (namespace\__loadI64($l15 + 16));
$t9 = namespace\__loadI64($l15 + 8);
$l20 = (int)(($l17 < -6917529027641081856));
if ((($l19 !== (($l20) ? (((($l17 >> 56) & 255)) & 31) : $t9)))) { goto B51; }
if ((($l19 === 0))) { goto B50; }
$t12 = namespace\__loadI32($l13);
$t13 = namespace\__loadI32($l15);
if ((((namespace\f21(($l18) ? $l13 : $t12, ($l20) ? $l15 : $t13, ($l19 & 0xFFFFFFFF))) === 0))) { goto B50; }
B51:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 1;
B50:
break;
}
$l13 = (namespace\__loadI32($l15 + 24));
if ((((namespace\__loadI64($l0 + 3288)) !== 0))) { goto B80; }
namespace\__store24($l8, 0, $l12, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
$l16 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 3272, (namespace\__loadI64($l8 + 16)), $l10, $l16);
B80:
namespace\__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l13);
$l10 = $l11;
continue 1;
B45:
$l10 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l15)));
if ((($l10 > 0))) { goto B111; }
if ((($l10 !== -5764607523034234880))) { goto B110; }
B111:
namespace\f73($l8);
B110:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l15 + 24)));
F1723::run($l9, $l8);
$l10 = $l11;
continue 1;
}
B30:
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
return;
B26:
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l12 = (namespace\__loadI64($l0 + 3280));
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l3 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l0 + 3272));
$l13 = ((($l16 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B141; }
$l17 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t32;
$l17 = (namespace\__loadI64($l15 + 16));
$t34 = namespace\__loadI64($l15 + 8);
$l20 = (int)(($l17 < -6917529027641081856));
if ((($l19 !== (($l20) ? (((($l17 >> 56) & 255)) & 31) : $t34)))) { goto B147; }
if ((($l19 === 0))) { goto B146; }
$t37 = namespace\__loadI32($l13);
$t38 = namespace\__loadI32($l15);
if ((((namespace\f21(($l18) ? $l13 : $t37, ($l20) ? $l15 : $t38, ($l19 & 0xFFFFFFFF))) === 0))) { goto B146; }
B147:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 1;
B146:
break;
}
$l15 = (namespace\__loadI32($l15 + 24));
$l13 = (namespace\__loadI32((($l13 + 24) & 0xFFFFFFFF)));
$t43 = (int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)));
$l15 = ($l13 + $l15) & 0xFFFFFFFF;
if ((($t43 !== ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13))))))) { goto B140; }
if ((((namespace\__loadI64($l0 + 3288)) !== 0))) { goto B182; }
namespace\__store24($l8, 0, $l12, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
$l16 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 3272, (namespace\__loadI64($l8 + 16)), $l10, $l16);
B182:
namespace\__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l15);
$l10 = $l11;
continue 1;
B141:
$l10 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l15)));
if ((($l10 > 0))) { goto B213; }
if ((($l10 !== -5764607523034234880))) { goto B212; }
B213:
namespace\f73($l8);
B212:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l15 + 24)));
F1723::run($l9, $l8);
$l10 = $l11;
continue 1;
B140:
break;
}
namespace\f45(2000910196, 123);
namespace\__trap();
B20:
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l12 = (namespace\__loadI64($l0 + 3280));
$l15 = ($l12 & 0xFFFFFFFF);
$l13 = ($l15 << (5 & 31)) & 0xFFFFFFFF;
$l14 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l1 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l0 + 3272));
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B243; }
$l15 = ($l16 + $l13) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32((($l15 + 4294967292) & 0xFFFFFFFF)));
if ((($l18 < $l7))) { goto B243; }
if ((($l18 !== $l7))) { goto B254; }
$l17 = (namespace\__loadI64((($l15 + 4294967280) & 0xFFFFFFFF)));
$t63 = namespace\__loadI64((($l15 + 4294967272) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t63;
$l17 = (namespace\__loadI64($l20 + 16));
$t65 = namespace\__loadI64($l20 + 8);
$l21 = (int)(($l17 < -6917529027641081856));
if ((($l19 !== (($l21) ? (((($l17 >> 56) & 255)) & 31) : $t65)))) { goto B254; }
if ((($l19 === 0))) { goto B253; }
$l15 = ($l15 + 4294967264) & 0xFFFFFFFF;
$t68 = namespace\__loadI32($l15);
$t69 = namespace\__loadI32($l20);
if ((((namespace\f21(($l18) ? $l15 : $t68, ($l21) ? $l20 : $t69, ($l19 & 0xFFFFFFFF))) === 0))) { goto B253; }
B254:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 1;
B253:
break;
}
$l13 = (namespace\__loadI32($l20 + 24));
if ((((namespace\__loadI64($l0 + 3288)) !== 0))) { goto B286; }
namespace\__store24($l8, 0, $l12, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
$l16 = (namespace\__loadI32($l8));
$l10 = (namespace\__loadI64($l8 + 8));
namespace\__store24($l0 + 3272, (namespace\__loadI64($l8 + 16)), $l10, $l16);
B286:
namespace\__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l13);
$l10 = $l11;
continue 1;
B243:
$l10 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l20)));
if ((($l10 > 0))) { goto B317; }
if ((($l10 !== -5764607523034234880))) { goto B316; }
B317:
namespace\f73($l8);
B316:
namespace\__storeI32($l8 + 28, $l7);
namespace\__storeI32($l8 + 24, (namespace\__loadI32($l20 + 24)));
F1723::run($l9, $l8);
$l10 = $l11;
continue 1;
}
}
}
