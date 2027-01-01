<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2557 {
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
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t1;
$l9 = ((($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l1;
$l6 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
$t2 = namespace\__loadI32($l0);
$l10 = ($l7) ? $l0 : $t2;
$l7 = ($l1 & 0xFFFFFFFF);
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$l11 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l11))) { goto B30; }
if ((($l9 === $l11))) { goto B25; }
if ((((namespace\__loadI328U($l0)) === 38))) { goto B29; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B30:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B24; }
if (((($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t9 = namespace\__loadI328S($l0);
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= namespace\__s32(4294967231)))) { goto B27; }
if ((($l2 === $l8))) { goto B53; }
$t12 = namespace\__loadI328S((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= namespace\__s32(4294967231)))) { goto B28; }
B53:
namespace\f98($l4, $l0, (\is_int($v64 = $l2 - $l1) ? $v64 : namespace\__sub64($l2, $l1)));
goto B24;
B29:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B65; }
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B63; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t16 = namespace\__loadI328S($l0);
if (((($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) <= namespace\__s32(4294967231)))) { goto B64; }
namespace\f98($l4, $l0, (\is_int($v64 = $l11 - $l1) ? $v64 : namespace\__sub64($l11, $l1)));
B65:
$l12 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l11;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B24; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B84; }
$l7 = ($l6 & 0xFFFFFFFF);
$l0 = (namespace\__loadI328U((($l10 + $l7) & 0xFFFFFFFF)));
if ((($l0 === 38))) { goto B87; }
namespace\f99($l4, $l0);
$l11 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B87:
$l11 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B83; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B101; }
$l3 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = (namespace\__loadI328U($l3));
if ((($l0 !== 35))) { goto B107; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B104; }
$l3 = ((namespace\__loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967208) & 0xFFFFFFFF;
$l14 = ($l3 & 223) ? $l9 : ((\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3)));
$l1 = ((($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l8;
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l2;
$l7 = ($l10 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = 0;
$l15 = ($l3 & 4294967263) & 255;
$l16 = 0;
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l6))) { goto B133; }
if ((($l1 === $l6))) { goto B105; }
$l17 = (namespace\__loadI328U($l7));
$l3 = ($l17 + 4294967248) & 0xFFFFFFFF;
if (($l15)) { goto B142; }
if (((($l3 & 255) < 10))) { goto B132; }
if (((((($l17 + 4294967199) & 0xFFFFFFFF) & 255) >= 6))) { goto B147; }
$l18 = ((($l17 + 4294967209) & 0xFFFFFFFF)) & 255;
goto B131;
B147:
$l18 = ((((($l17 + 4294967231) & 0xFFFFFFFF) & 255) < 6)) ? (((((($l17 + 4294967241) & 0xFFFFFFFF)) & 255) << (32 & 63)) | 1) : 0;
if (((($l18 & 1) === 0))) { goto B141; }
$l18 = (($l18 >> 32) & 4294967295);
goto B131;
B142:
$l3 = $l3 & 255;
if ((($l3 < 10))) { goto B130; }
B141:
$l9 = $l6;
B133:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B83; }
$l7 = 65533;
if ((($l16 | ((int)(($l0 === 0)))) & 1)) { goto B125; }
if (((($l0 & 4294967264) === 128))) { goto B126; }
$l7 = $l0;
goto B125;
B132:
$l18 = $l3 & 255;
B131:
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : (((($l0 << (4 & 31)) & 0xFFFFFFFF) + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l16 = $l3 | $l16;
goto B129;
B130:
$t39 = (((($l0 * 10) & 0xFFFFFFFF)) + $l3) & 0xFFFFFFFF;
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : $t39;
$l16 = $l3 | $l16;
B129:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B126:
$l7 = $l0;
$l0 = ($l0 + 4294967168) & 0xFFFFFFFF;
if ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 536977410)) { goto B125; }
$l7 = (namespace\__loadI3216U((((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1249924) & 0xFFFFFFFF)));
B125:
F2563::run($l4, $l7);
$l11 = $l9;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B106; }
$t44 = namespace\__loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = namespace\__add64($l9, (((int)(($t44 === 59)))));
continue 1;
B107:
$l16 = namespace\__s8_32($l0 & 255);
if ((((((($l16 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B83; }
$l14 = $l0;
$l9 = (\is_int($v64 = $l6 + 32) ? $v64 : namespace\__add64($l6, 32));
$l1 = ((($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l9 : $l2;
$l18 = ((($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l11;
$l0 = ($l12 + $l7) & 0xFFFFFFFF;
$l9 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B227; }
if ((($l8 === $l9))) { goto B226; }
if (((F1825::run((namespace\__loadI328U($l0)))) & 1)) { goto B225; }
$l18 = $l9;
B227:
if ((!(($l18 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B238; }
if ((!(($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B222; }
$l0 = (namespace\__loadI328U((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l0 !== 59))) { goto B243; }
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= namespace\__s32(4294967231)))) { goto B221; }
namespace\__storeI64($l5 + 40, -5764607523034234880);
namespace\__storeI32($l5 + 28, 0);
namespace\__storeI32($l5 + 24, $l3);
namespace\__storeI64($l5 + 32, (\is_int($v64 = $l18 - $l11) ? $v64 : namespace\__sub64($l18, $l11)));
$l6 = (F2564::run(($l5 + 24) & 0xFFFFFFFF));
if (((($l6 & 255) !== 1))) { goto B83; }
F2563::run($l4, (((($l6 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l11 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
continue 2;
B243:
if ((($l13 === 0))) { goto B238; }
if ((($l0 === 61))) { goto B83; }
if (((F1825::run($l0)) & 1)) { goto B83; }
B238:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B220; }
if (((($l8 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B220; }
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= namespace\__s32(4294967231)))) { goto B219; }
if ((($l18 === $l8))) { goto B276; }
$t66 = namespace\__loadI328S((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t66 >= 0x80000000 ? $t66 - 0x100000000 : $t66) <= namespace\__s32(4294967231)))) { goto B218; }
B276:
$l9 = (\is_int($v64 = $l18 - $l11) ? $v64 : namespace\__sub64($l18, $l11));
$l6 = (\is_int($v64 = $l9 + -2) ? $v64 : namespace\__add64($l9, -2));
if ((((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B83; }
$t69 = ($l6 & 0xFFFFFFFF);
if ($t69 === 0) { goto B288; } elseif ($t69 === 1) { goto B289; } elseif ($t69 === 2) { goto B290; } else { goto B288; }
B290:
$l0 = (namespace\__loadI32($l3));
if ((($l0 === 1886610030))) { goto B287; }
if ((($l0 === 1953461617))) { goto B287; }
if ((($l0 === 2037411683))) { goto B287; }
goto B83;
B289:
$t74 = namespace\__loadI648U((($l3 + 1) & 0xFFFFFFFF));
$t75 = namespace\__loadI648U((($l3 + 2) & 0xFFFFFFFF));
$l6 = (($t74 << (8 & 63)) | $l14) | ($t75 << (16 & 63));
if ((($l6 === 6776178))) { goto B287; }
if ((($l6 !== 7368033))) { goto B83; }
goto B287;
B288:
$l0 = ((((namespace\__loadI328U((($l3 + 1) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF) | ($l16 & 255)) & 65535;
if ((($l0 === 29804))) { goto B287; }
if ((($l0 !== 29799))) { goto B83; }
B287:
namespace\__storeI64($l5 + 16, -5764607523034234880);
namespace\__storeI64($l5 + 8, $l9);
namespace\__storeI32($l5 + 4, 0);
namespace\__storeI32($l5, $l3);
$l6 = (F2564::run($l5));
if (((($l6 & 255) !== 1))) { goto B83; }
F2563::run($l4, (((($l6 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l11 = $l18;
continue 2;
B226:
namespace\f48(1322315194, 287);
namespace\__trap();
B225:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B222:
namespace\f48(1322315194, 305);
namespace\__trap();
B221:
namespace\f52(1322315194, 310);
namespace\__trap();
B220:
namespace\f48(1322315194, 352);
namespace\__trap();
B219:
namespace\f52(1322315194, 352);
namespace\__trap();
B218:
namespace\f52(1322315194, 352);
namespace\__trap();
B106:
namespace\f48(1322315194, 236);
namespace\__trap();
B105:
namespace\f48(1322315194, 146);
namespace\__trap();
B104:
namespace\f48(1322315194, 111);
namespace\__trap();
B101:
namespace\f48(1322315194, 102);
namespace\__trap();
B84:
namespace\f48(1322315194, 75);
namespace\__trap();
B83:
namespace\f99($l4, 38);
continue 1;
}
B64:
namespace\f52(1322315194, 58);
namespace\__trap();
B63:
namespace\f48(1322315194, 58);
namespace\__trap();
B28:
namespace\f52(1322315194, 42);
namespace\__trap();
B27:
namespace\f52(1322315194, 42);
namespace\__trap();
B26:
namespace\f48(1322315194, 42);
namespace\__trap();
B25:
namespace\f48(1322315194, 13);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
