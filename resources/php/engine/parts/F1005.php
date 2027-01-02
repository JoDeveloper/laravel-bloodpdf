<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1005 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64((($l0 + 240) & 0xFFFFFFFF)));
if ((($l4 === 0))) { goto B27; }
$l5 = (namespace\__loadI32($l0 + 40));
$l6 = (namespace\__loadI64($l0 + 48));
$l7 = (namespace\__loadI32($l0 + 232));
$l8 = -1;
$t5 = namespace\__loadI64($l0 + 648);
if ((!namespace\__ltu64(($l1 & 65535), $t5))) { goto B39; }
$l8 = (namespace\__loadI64((((namespace\__loadI32($l0 + 640)) + ((($l1 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B26; }
B39:
$l9 = (($l6 === 0)) ? 1299584 : $l5;
$l10 = ($l7 + 20) & 0xFFFFFFFF;
$l11 = $l1 & 65535;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B25; }
$l0 = namespace\__mul32((($l12 & 0xFFFFFFFF)), 36);
$l14 = ($l7 + $l0) & 0xFFFFFFFF;
$l15 = (namespace\__loadI3216U($l14 + 20));
if (((((namespace\__shru64($l8, $l15)) & 0xFFFFFFFF)) & 1)) { goto B58; }
$l14 = ($l14 + 20) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l12))) { goto B68; }
$l12 = $l4;
continue 2;
B68:
if ((((namespace\__loadI3216U($l14)) !== $l15))) { continue 2; }
$l14 = ($l14 + 36) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B58:
$t16 = namespace\__loadI3216U($l14 + 32);
if ((($l11 < $t16))) { goto B82; }
$t18 = namespace\__loadI3216U($l14 + 34);
if ((($l11 > $t18))) { goto B82; }
$l16 = (namespace\__loadI6432U($l14 + 16));
$t22 = ((namespace\__loadI3216U($l14 + 22)) + 4294967295) & 0xFFFFFFFF;
if ($t22 === 0) { goto B95; } elseif ($t22 === 1) { goto B94; } else { goto B82; }
B95:
$t23 = namespace\__loadI6432U($l14 + 4);
$l17 = (F1006::run($l9, $l6, $t23, $l16, $l1));
if (((($l17 & 255) !== 1))) { goto B82; }
$l17 = (($l17 >> 32) & 4294967295);
$t26 = namespace\__loadI6416U($l14 + 24);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B82; }
$l18 = (namespace\__loadI6432U($l14));
$t29 = namespace\f720($l9, $l6, namespace\__add64((namespace\__add64($l18, ($l17 << (1 & 63)))), 10));
$l18 = namespace\__add64($l18, ($t29 & 65535));
$l17 = (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2));
if (((($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B82; }
if (((($l6 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B82; }
$l19 = (namespace\f720($l5, $l6, $l18));
$l20 = (namespace\__loadI6416U($l14 + 28));
$l18 = $l19 & 65535;
$l21 = namespace\__add64(((\is_int($v64 = $l20 * $l18) ? $v64 : namespace\__mul64($l20, $l18))), $l17);
if (((($l16 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B82; }
if (((($l6 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B82; }
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B82; }
$l22 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l18 - $l16) ? $v64 : namespace\__sub64($l18, $l16))), 1)), $l16);
namespace\f20(($l3 + 16) & 0xFFFFFFFF, $l22, 0, $l20, 0);
if (((((int)(((namespace\__loadI64($l3 + 24)) === 0))) === 0))) { goto B137; }
$t39 = namespace\__loadI64($l3 + 16);
$l21 = (\is_int($v64 = $l17 + $t39) ? $v64 : namespace\__add64($l17, $t39));
if (((($l21 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B136; }
$l19 = $l2 & 65535;
$l23 = (namespace\f720($l9, $l6, $l21)) & 65535;
if ((($l19 >= $l23))) { goto B145; }
$l18 = $l22;
continue 1;
B145:
if ((($l19 > $l23))) { goto B135; }
$l16 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B93; }
namespace\f45(2081852927, 240);
namespace\__trap();
B137:
namespace\f45(2081852927, 207);
namespace\__trap();
B136:
namespace\f45(2081852927, 203);
namespace\__trap();
B135:
$l16 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((($l16 !== 0))) { continue 1; }
break;
}
namespace\f45(2081852927, 228);
namespace\__trap();
B94:
$t46 = namespace\__loadI6432U($l14 + 4);
if (((((F1006::run($l9, $l6, $t46, $l16, $l1)) & 255) === 0))) { goto B82; }
$t49 = namespace\__loadI6432U($l14 + 8);
$l19 = (F1007::run($l9, $l6, $t49, $l16, $l1));
$t51 = namespace\__loadI6432U($l14 + 12);
$l23 = (F1007::run($l9, $l6, $t51, $l16, $l2));
$t53 = namespace\__loadI3216U($l14 + 24);
if (((($l19 & 65535) >= $t53))) { goto B186; }
$l24 = (namespace\__loadI3216U($l14 + 26));
if (((($l23 & 65535) >= $l24))) { goto B186; }
$t57 = namespace\__loadI6432U($l14);
$t58 = namespace\__loadI6416U($l14 + 28);
$t59 = namespace\__loadI6416U($l14 + 30);
$l18 = namespace\__add64((namespace\__add64($t57, (namespace\__mul64((namespace\__add64((namespace\__mul64($l24, ($l19 & 65535))), ($l23 & 65535))), $t58)))), $t59);
$l17 = (\is_int($v64 = $l18 + 18) ? $v64 : namespace\__add64($l18, 18));
if (((($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B186; }
if (((($l6 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B186; }
$l14 = namespace\__s16_32((F719::run($l5, $l6, (\is_int($v64 = $l18 + 16) ? $v64 : namespace\__add64($l18, 16)))) & 65535);
$l19 = ($l13 + $l14) & 0xFFFFFFFF;
if (((((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(0)))) === ((int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13))))))) { goto B92; }
namespace\f45(2081852927, 340);
namespace\__trap();
B186:
$l19 = $l13;
goto B92;
B93:
$t64 = namespace\__loadI6416U($l14 + 30);
$l17 = (\is_int($v64 = $l16 + $t64) ? $v64 : namespace\__add64($l16, $t64));
if (((($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B91; }
$l14 = namespace\__s16_32((F719::run($l9, $l6, $l17)) & 65535);
$l19 = ($l13 + $l14) & 0xFFFFFFFF;
if (((((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(0)))) === ((int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13))))))) { goto B92; }
namespace\f45(2081852927, 234);
namespace\__trap();
B92:
$l14 = ($l10 + $l0) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l12))) { goto B231; }
$l12 = $l4;
goto B230;
B231:
if ((((namespace\__loadI3216U($l14)) === $l15))) { goto B229; }
B230:
$l13 = $l19;
continue 2;
B229:
$l14 = ($l14 + 36) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B91:
namespace\f45(2081852927, 239);
namespace\__trap();
B82:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B27:
$l22 = (namespace\__loadI64((($l0 + 216) & 0xFFFFFFFF)));
if ((($l22 === 0))) { goto B26; }
$t73 = namespace\__loadI32($l0 + 40);
$l8 = (namespace\__loadI64($l0 + 48));
$l14 = (($l8 === 0)) ? 1299584 : $t73;
$l15 = (($l1 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535);
$l1 = (namespace\__loadI32($l0 + 208));
$l11 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l22))) { goto B276; }
$l21 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l7 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = (namespace\__loadI3216U($l7 + 4));
$l6 = (namespace\__loadI6432U($l7));
if ((((namespace\__loadI328U($l7 + 6)) !== 1))) { goto B286; }
$l16 = $l0 & 65535;
$l4 = 0;
goto B285;
B286:
$l7 = $l0 & 65535;
$l17 = ((($l7 < 256)) ? $l7 : 256);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = namespace\__add64($l6, ((\is_int($v64 = $l4 * 6) ? $v64 : namespace\__mul64($l4, 6))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l16;
if ((($l17 === $l4))) { goto B271; }
$l16 = (\is_int($v64 = $l12 + 6) ? $v64 : namespace\__add64($l12, 6));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$t82 = namespace\f720($l14, $l8, $l12);
$t83 = namespace\f720($l14, $l8, (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2)));
if (((((($t82 << (16 & 31)) & 0xFFFFFFFF) | ($t83 & 65535)) !== $l15))) { continue 1; }
break;
}
$l7 = (F719::run($l14, $l8, (\is_int($v64 = $l12 + 4) ? $v64 : namespace\__add64($l12, 4))));
$l11 = ($l7 & 65535) ? $l7 : $l11;
continue 1;
}
B285:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B271; }
$l18 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l16 - $l4) ? $v64 : namespace\__sub64($l16, $l4))), 1)), $l4);
namespace\f20($l3, $l18, 0, 6, 0);
if (((((int)(((namespace\__loadI64($l3 + 8)) === 0))) === 0))) { goto B275; }
$t89 = namespace\__loadI64($l3);
$l12 = (\is_int($v64 = $l6 + $t89) ? $v64 : namespace\__add64($l6, $t89));
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B274; }
$l7 = (namespace\f720($l14, $l8, $l12));
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
if (((($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B273; }
$t93 = namespace\f720($l14, $l8, $l17);
$l7 = (($l7 << (16 & 31)) & 0xFFFFFFFF) | ($t93 & 65535);
if ((($l15 >= $l7))) { goto B337; }
$l16 = $l18;
continue 1;
B337:
if ((($l15 <= $l7))) { goto B345; }
$l4 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
continue 1;
B345:
break;
}
$l4 = (\is_int($v64 = $l12 + 4) ? $v64 : namespace\__add64($l12, 4));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B272; }
namespace\f45(1116377085, 79);
namespace\__trap();
B276:
$l13 = namespace\__s16_32($l11 & 65535);
goto B25;
B275:
namespace\f45(1116377085, 42);
namespace\__trap();
B274:
namespace\f45(1116377085, 40);
namespace\__trap();
B273:
namespace\f45(1116377085, 56);
namespace\__trap();
B272:
$l7 = (F719::run($l14, $l8, $l4));
$l11 = ($l7 & 65535) ? $l7 : $l11;
B271:
$l12 = $l21;
continue 1;
}
B26:
$l13 = 0;
B25:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l13;
}
}
