<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1970 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 56);
if ((($l5 === 0))) { goto B27; }
$l9 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if (((($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B25; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B26; }
B27:
namespace\__zero24($l0);
goto B24;
B26:
$l10 = (namespace\f720($l1, $l2, $l3)) & 65535;
$l11 = namespace\__add64($l9, ((\is_int($v64 = $l10 * 6) ? $v64 : namespace\__mul64($l10, 6))));
if (((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B41; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B47; }
namespace\__zero24($l0);
goto B24;
B47:
$l12 = (namespace\f266($l5, 1, 1337846489));
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = 0;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (int)(((65535 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B70; }
if (($l16)) { goto B70; }
$l17 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l11 = 0;
$l18 = 0;
$l19 = namespace\__add64(((\is_int($v64 = $l14 * 6) ? $v64 : namespace\__mul64($l14, 6))), $l9);
$l20 = (F737::run($l1, $l2, $l19));
$l21 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l11))) { goto B86; }
$l14 = $l17;
continue 2;
B86:
if ((((namespace\__loadI32($l21)) === $l20))) { goto B92; }
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B92:
break;
}
$l14 = $l17;
if (((($l18 >= 0x80000000 ? $l18 - 0x100000000 : $l18) < namespace\__s32(0)))) { continue 1; }
$l14 = (\is_int($v64 = $l19 + 4) ? $v64 : namespace\__add64($l19, 4));
if (((($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B66; }
$t15 = namespace\f720($l1, $l2, $l14);
$l22 = namespace\__add64($l3, ($t15 & 65535));
if (((($l22 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B67; }
$l19 = (\is_int($v64 = $l22 + 4) ? $v64 : namespace\__add64($l22, 4));
if (((($l19 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B68; }
$l14 = $l17;
if (((($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { continue 1; }
$l22 = (namespace\f720($l1, $l2, (\is_int($v64 = $l22 + 2) ? $v64 : namespace\__add64($l22, 2)))) & 65535;
$l23 = namespace\__add64($l19, ($l22 << (1 & 63)));
if (((($l23 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B69; }
$l14 = $l17;
if (((($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l24 = ($l11 & 0xFFFFFFFF);
$l21 = $l24 & 255;
$l18 = (($l21 < 8)) ? ((1 << ($l21 & 31)) & 0xFFFFFFFF) : 4294967168;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B63; }
if ((($l15 === 65536))) { goto B64; }
$l21 = (namespace\f720($l1, $l2, $l19));
if ((!namespace\__ltu64(($l21 & 65535), $l5))) { goto B138; }
$l20 = ($l13 + ($l21 & 65535)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l20));
if ((($l16 & $l18) & 255)) { goto B138; }
namespace\__storeI328($l20, $l16 | $l18);
$l20 = (namespace\f69(($l8 + 56) & 0xFFFFFFFF, 4, 1337846489));
namespace\__storeI328($l20 + 2, $l24);
namespace\__storeI3216($l20, $l21);
B138:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l19 = (\is_int($v64 = $l19 + 2) ? $v64 : namespace\__add64($l19, 2));
continue 1;
}
B70:
namespace\f80($l12 & 4294967295);
$l7 = (namespace\__loadI64($l8 + 64));
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B65; }
$l11 = 0;
namespace\f73(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 1337846489);
namespace\__storeI64($l8 + 40, 0);
namespace\__storeI32($l8 + 36, 0);
namespace\__storeI64($l8 + 48, (namespace\__loadI64($l8 + 24)));
namespace\__storeI6432($l8 + 32, (namespace\__loadI64($l8 + 8)));
$l2 = $l7 << (8 & 63);
$l18 = (namespace\__loadI32($l8 + 56));
$l21 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l11))) { goto B177; }
$l14 = (namespace\__loadI6416U($l21));
$l17 = (namespace\__loadI648U((($l21 + 2) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f69(($l8 + 32) & 0xFFFFFFFF, 8, 1337846489)), $l17 | (($l14 << (32 & 63)) | $l11));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 256) ? $v64 : namespace\__add64($l11, 256));
continue 1;
}
B177:
$l20 = (namespace\__loadI32($l8 + 32));
$l11 = (namespace\__loadI64($l8 + 40));
F726::run($l20, $l11);
$l21 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B202; }
if (((((int)(($l7 === 0))) === 0))) { goto B201; }
namespace\f48(668923244, 247);
namespace\__trap();
B202:
if ((((namespace\__loadI64($l8 + 48)) === 0))) { goto B65; }
namespace\f80($l20);
goto B65;
B201:
$l14 = (namespace\__loadI64($l21));
namespace\__storeI648((($l18 + 2) & 0xFFFFFFFF), $l14);
namespace\__storeI6416($l18, (($l14 >> 32) & 4294967295));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
}
B69:
namespace\f45(668923244, 122);
namespace\__trap();
B68:
namespace\f45(668923244, 106);
namespace\__trap();
B67:
namespace\f45(668923244, 95);
namespace\__trap();
B66:
namespace\f45(668923244, 100);
namespace\__trap();
B65:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 64)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 56)));
goto B24;
B64:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
B63:
$l14 = $l17;
continue 1;
}
B41:
namespace\f45(668923244, 24);
namespace\__trap();
B25:
namespace\f45(668923244, 9);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
}
}
