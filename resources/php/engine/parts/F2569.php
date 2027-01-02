<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2569 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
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
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if ((($l6 === 0))) { goto B38; }
if (((($l7 & 65535) === 0))) { goto B38; }
namespace\__storeI64($l10 + 40, 0);
namespace\__storeI64($l10 + 48, 0);
namespace\__storeI64($l10 + 56, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l10 + 24, 0);
namespace\__storeI64($l10 + 32, 0);
$l11 = (namespace\__loadI64($l0 + 672));
$l12 = -1;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = namespace\__mul32((($l13 & 0xFFFFFFFF)), 28);
$l14 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l14))) { goto B63; }
$l17 = ($l8 + $l16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l17 + 22) & 0xFFFFFFFF))) !== 1))) { goto B62; }
if ((((namespace\__loadI3216U((($l17 + 20) & 0xFFFFFFFF))) === 65535))) { goto B73; }
namespace\__storeI64((namespace\f69(($l10 + 40) & 0xFFFFFFFF, 8, 3212469863)), $l14);
namespace\__storeI64((namespace\f69(($l10 + 16) & 0xFFFFFFFF, 8, 3212469863)), $l12);
if ((($l11 !== 0))) { goto B72; }
B73:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l16 = ($l16 + 28) & 0xFFFFFFFF;
continue 1;
B72:
break;
}
$l13 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l14 = -1;
$l16 = (namespace\__loadI3216U($l17 + 20));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { continue 2; }
$l14 = (namespace\__loadI64((((namespace\__loadI32($l0 + 664)) + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) | $l15;
continue 2;
B63:
$l18 = (namespace\__loadI64($l10 + 48));
if ((($l18 === 0))) { goto B101; }
$l19 = (int)(($l11 === 0));
if (($l19)) { goto B106; }
if ((($l15 === 0))) { goto B101; }
B106:
$l20 = namespace\__fdiv((1000.0), ((float)($l7 & 65535)));
$l21 = 0;
$l22 = (namespace\__loadI32($l10 + 16));
$l23 = (namespace\__loadI64($l10 + 24));
$l24 = (namespace\__loadI32($l10 + 40));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l21;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B125; }
$l25 = ($l5 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 44))) & 0xFFFFFFFF;
$l16 = ($l25 + 24) & 0xFFFFFFFF;
$l17 = (namespace\__loadI3216U($l25 + 24));
$l21 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l21))) { goto B136; }
$l21 = $l6;
goto B124;
B136:
if ((((namespace\__loadI3216U($l16)) !== ($l17 & 65535)))) { goto B124; }
$l16 = ($l16 + 44) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B125:
if ((((namespace\__loadI64($l10 + 32)) === 0))) { goto B150; }
namespace\f80($l22);
B150:
if (((((int)(((namespace\__loadI64($l10 + 56)) === 0))) === 0))) { goto B61; }
goto B38;
B124:
$l26 = 1 << ($l17 & 63);
if (($l19)) { goto B162; }
if (((($l26 & $l15) === 0))) { continue 1; }
B162:
$l27 = 0;
$l14 = (\is_int($v64 = $l21 - $l14) ? $v64 : namespace\__sub64($l21, $l14));
$l28 = ((($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l27;
if ((($l12 === $l18))) { continue 2; }
$l16 = ((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64((($l24 + $l16) & 0xFFFFFFFF)));
if (((($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B176; }
namespace\f48(1606234931, 169);
namespace\__trap();
B176:
$l27 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l29 = ($l8 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = ($l29 + 20) & 0xFFFFFFFF;
$l17 = (namespace\__loadI3216U($l7));
if (($l19)) { goto B190; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B190; }
if (((((namespace\__loadI64((((namespace\__loadI32($l0 + 664)) + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & $l26) === 0))) { continue 1; }
B190:
$l30 = ($l22 + $l16) & 0xFFFFFFFF;
$l31 = ($l29 + 22) & 0xFFFFFFFF;
$l14 = $l28;
$l16 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { continue 2; }
$t43 = namespace\__loadI3216U((($l16 + 32) & 0xFFFFFFFF));
if ((($l17 < $t43))) { goto B209; }
$t45 = namespace\__loadI3216U((($l16 + 34) & 0xFFFFFFFF));
if ((($l17 > $t45))) { goto B209; }
$l32 = (namespace\__loadI3216U((($l16 + 26) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI3216U((($l16 + 28) & 0xFFFFFFFF)));
$t49 = namespace\__loadI3216U($l7);
$t50 = namespace\__loadI328U($l31);
if (((F1930::run($l0, $l1, $l2, $l3, $l4, $l32, $l33, $t49, $t50)) & 1)) { goto B209; }
$l34 = (namespace\__loadI6432U((($l16 + 16) & 0xFFFFFFFF)));
$l35 = (namespace\__loadI6432U((($l16 + 12) & 0xFFFFFFFF)));
$l36 = (namespace\__loadI6416U((($l16 + 30) & 0xFFFFFFFF)));
$l37 = (namespace\__loadI6432U((($l16 + 20) & 0xFFFFFFFF)));
$l38 = (namespace\__loadI328U((($l16 + 40) & 0xFFFFFFFF)));
if (((($l38 & 254) === 4))) { goto B235; }
if ((($l13 === 0))) { goto B209; }
if ((($l38 !== 6))) { goto B209; }
F1936::run($l10, $l0, $l1, $l2, $l3, $l4, $l32, $l33, $l8, $l9, $l13);
if ((((namespace\__loadI64($l10)) !== 1))) { goto B209; }
$l39 = (namespace\__loadI64($l10 + 8));
if (((($l39 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B234; }
namespace\f48(1606234931, 557);
namespace\__trap();
B235:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B208; }
$l39 = (namespace\__loadI64($l30));
if ((($l39 === -1))) { goto B209; }
if ((!(($l39 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B121; }
$l32 = (namespace\__loadI3216U((($l8 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20));
$t70 = namespace\__loadI3216U((($l16 + 36) & 0xFFFFFFFF));
if ((($l32 < $t70))) { goto B209; }
$t72 = namespace\__loadI3216U((($l16 + 38) & 0xFFFFFFFF));
if ((($l32 > $t72))) { goto B209; }
$t74 = namespace\__loadI6432U((($l16 + 4) & 0xFFFFFFFF));
$l39 = (F1006::run($l1, $l2, $t74, $l37, $l17));
if (((($l39 & 255) !== 1))) { goto B209; }
$t77 = namespace\__loadI6432U((($l16 + 8) & 0xFFFFFFFF));
$l40 = (F1006::run($l1, $l2, $t77, $l37, $l32));
if (((($l40 & 255) !== 1))) { goto B209; }
$l39 = (F2584::run($l1, $l2, $l35, (($l39 >> 32) & 4294967295), $l37));
if (((($l39 & 255) !== 1))) { goto B209; }
$l41 = ((($l39 >> 16) & 281474976710655)) & 65535;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B209; }
$l40 = (($l40 >> 32) & 4294967295);
$l35 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
if ((($l38 !== 4))) { goto B291; }
if (((($l37 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B209; }
$t85 = namespace\f720($l1, $l2, $l34);
if ((!namespace\__ltu64($l40, ($t85 & 65535)))) { goto B209; }
$l35 = namespace\__add64(((namespace\__add64($l41, ((\is_int($v64 = $l40 * $l36) ? $v64 : namespace\__mul64($l40, $l36))))) << (1 & 63)), $l35);
if ((namespace\__ltu64($l37, ((\is_int($v64 = $l35 + 2) ? $v64 : namespace\__add64($l35, 2)))))) { goto B209; }
$l32 = (namespace\f720($l1, $l2, $l35));
if (((($l32 & 65535) === 0))) { goto B209; }
$l35 = namespace\__add64(($l32 & 65535), $l34);
goto B290;
B291:
if (((($l37 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B209; }
$t91 = namespace\f720($l1, $l2, $l34);
if ((!namespace\__ltu64($l40, ($t91 & 65535)))) { goto B209; }
$l40 = $l40 << (1 & 63);
if ((namespace\__ltu64($l37, (namespace\__add64(((\is_int($v64 = $l34 + $l40) ? $v64 : namespace\__add64($l34, $l40))), 4))))) { goto B209; }
$l35 = namespace\__add64(((namespace\f720($l1, $l2, (\is_int($v64 = $l40 + $l35) ? $v64 : namespace\__add64($l40, $l35)))) & 65535), $l34);
$l34 = (\is_int($v64 = $l35 + 2) ? $v64 : namespace\__add64($l35, 2));
if (((($l37 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B209; }
$l32 = (namespace\f720($l1, $l2, $l35));
if (((($l32 & 65535) === 0))) { goto B209; }
$l40 = (namespace\__loadI648U($l29 + 26));
$l42 = $l32 & 65535;
$l36 = namespace\__add64(((namespace\__add64((namespace\__mul64((((($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN))) ? $l40 : ((\is_int($v64 = $l42 + -1) ? $v64 : namespace\__add64($l42, -1)))), $l36)), $l41)) << (1 & 63)), $l34);
if ((namespace\__ltu64($l37, ((\is_int($v64 = $l36 + 2) ? $v64 : namespace\__add64($l36, 2)))))) { goto B209; }
$l32 = (namespace\f720($l1, $l2, $l36));
if (((($l32 & 65535) === 0))) { goto B209; }
$l35 = namespace\__add64($l35, ($l32 & 65535));
B290:
$l37 = (F2585::run($l1, $l2, $l35, $l37));
if (((($l37 & 255) !== 1))) { goto B209; }
namespace\__storeF32($l29 + 4, namespace\__f32(($l20 * ((float)namespace\__s32(((((namespace\__s32((($l37 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - (namespace\__s16_32(((((($l39 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 65535))) & 0xFFFFFFFF))))));
$l43 = namespace\__f32(($l20 * ((float)namespace\__s32(((((namespace\__s32(((((($l37 >> 16) & 281474976710655)) & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((($l39 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
goto B233;
B234:
$l32 = ($l8 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l32 + 22)) !== 1))) { goto B209; }
$l33 = (namespace\__loadI3216U($l32 + 20));
$t107 = namespace\__loadI3216U((($l16 + 36) & 0xFFFFFFFF));
if ((($l33 < $t107))) { goto B209; }
$t109 = namespace\__loadI3216U((($l16 + 38) & 0xFFFFFFFF));
if ((($l33 > $t109))) { goto B209; }
$t111 = namespace\__loadI6432U((($l16 + 4) & 0xFFFFFFFF));
$l39 = (F1006::run($l1, $l2, $t111, $l37, $l17));
if (((($l39 & 255) !== 1))) { goto B209; }
$t114 = namespace\__loadI6432U((($l16 + 8) & 0xFFFFFFFF));
$l40 = (F1006::run($l1, $l2, $t114, $l37, $l33));
if (((($l40 & 255) !== 1))) { goto B209; }
$l39 = (F2584::run($l1, $l2, $l35, (($l39 >> 32) & 4294967295), $l37));
if (((($l39 & 255) !== 1))) { goto B209; }
$l35 = ((($l39 >> 16) & 281474976710655)) & 65535;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B209; }
$l41 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
if (((($l37 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B209; }
$l40 = (($l40 >> 32) & 4294967295);
$t121 = namespace\f720($l1, $l2, $l34);
if ((!namespace\__ltu64($l40, ($t121 & 65535)))) { goto B209; }
$l35 = namespace\__add64(((namespace\__add64($l35, ((\is_int($v64 = $l40 * $l36) ? $v64 : namespace\__mul64($l40, $l36))))) << (1 & 63)), $l41);
if ((namespace\__ltu64($l37, ((\is_int($v64 = $l35 + 2) ? $v64 : namespace\__add64($l35, 2)))))) { goto B209; }
$l33 = (namespace\f720($l1, $l2, $l35));
if (((($l33 & 65535) === 0))) { goto B209; }
$l37 = (F2585::run($l1, $l2, namespace\__add64(($l33 & 65535), $l34), $l37));
if (((($l37 & 255) !== 1))) { goto B209; }
namespace\__storeF32($l29 + 4, namespace\__f32((namespace\__loadF32($l32 + 4)) + (namespace\__f32(($l20 * ((float)namespace\__s32(((((namespace\__s32((($l37 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - (namespace\__s16_32(((((($l39 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 65535))) & 0xFFFFFFFF))))))));
$l43 = namespace\__f32((namespace\__loadF32($l32 + 8)) + (namespace\__f32(($l20 * ((float)namespace\__s32((((namespace\__s16_32(((((($l37 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 65535)) - ((($l39 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))))));
B233:
namespace\__storeI328($l29 + 24, 1);
namespace\__storeF32($l29 + 8, $l43);
continue 2;
B209:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l16 = ($l16 + 44) & 0xFFFFFFFF;
continue 1;
B208:
break;
}
break;
}
break;
}
namespace\f48(1606234931, 257);
namespace\__trap();
B121:
namespace\f48(1606234931, 268);
namespace\__trap();
B101:
if ((((namespace\__loadI64($l10 + 32)) === 0))) { goto B418; }
namespace\f80((namespace\__loadI6432U($l10 + 16)));
B418:
if ((((namespace\__loadI64($l10 + 56)) === 0))) { goto B38; }
$l24 = (namespace\__loadI32($l10 + 40));
goto B61;
B62:
$l13 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l12 = $l14;
continue 1;
B61:
break;
}
break;
}
namespace\f80($l24);
B38:
$__bloodpdfEngineG0 = ($l10 + 64) & 0xFFFFFFFF;
}
}
