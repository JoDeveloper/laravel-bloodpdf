<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1184 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l4 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 3088));
if (((((int)(($l5 === 0))) === 0))) { goto B31; }
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
goto B30;
B31:
$l11 = 0;
$l10 = 0;
$l13 = (namespace\__loadI32($l0 + 3080));
$l14 = (namespace\__loadI64((($l13 + 2656) & 0xFFFFFFFF)));
if (((((int)(($l14 === 0))) === 0))) { goto B51; }
$l8 = 0;
$l15 = 0;
$l9 = 0;
goto B50;
B51:
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B63; }
namespace\__store24($l4 + 872, 0, $l5, $l13);
F767::run(($l4 + 872) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l13 = (namespace\__loadI32($l4 + 872));
$l5 = (namespace\__loadI64($l4 + 880));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 888)), $l5, $l13);
B63:
$l8 = (namespace\__loadI32($l13 + 2648));
namespace\__storeI64($l13 + 2648, 0);
$l15 = (namespace\__loadI64($l13 + 2656));
namespace\__storeI64($l13 + 2656, 0);
$l9 = (namespace\__loadI64($l13 + 2664));
namespace\__storeI64($l13 + 2664, 0);
namespace\f150(0, 0, 0);
$l5 = (namespace\__loadI64($l0 + 3088));
if ((($l5 === 0))) { goto B49; }
B50:
$l13 = (namespace\__loadI32($l0 + 3080));
if (((((int)(((namespace\__loadI64((($l13 + 2680) & 0xFFFFFFFF))) === 0))) === 0))) { goto B98; }
$l6 = (int)(($l14 !== 0));
$l12 = 0;
goto B97;
B98:
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B108; }
namespace\__store24($l4 + 872, 0, $l5, $l13);
F767::run(($l4 + 872) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l13 = (namespace\__loadI32($l4 + 872));
$l5 = (namespace\__loadI64($l4 + 880));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 888)), $l5, $l13);
B108:
$l10 = (namespace\__loadI32($l13 + 2672));
namespace\__storeI64($l13 + 2672, 0);
$l11 = (namespace\__loadI64($l13 + 2680));
namespace\__storeI64($l13 + 2680, 0);
$l12 = (namespace\__loadI64($l13 + 2688));
namespace\__storeI64($l13 + 2688, 0);
namespace\f150(0, 0, 0);
$l6 = 1;
$l5 = (namespace\__loadI64($l0 + 3088));
if ((($l5 === 0))) { goto B48; }
B97:
$l13 = (namespace\__loadI32($l0 + 3080));
$l16 = (namespace\__loadI64((($l13 + 2704) & 0xFFFFFFFF)));
if ((($l16 === 0))) { goto B143; }
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B150; }
namespace\__store24($l4 + 872, 0, $l5, $l13);
F767::run(($l4 + 872) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l13 = (namespace\__loadI32($l4 + 872));
$l5 = (namespace\__loadI64($l4 + 880));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 888)), $l5, $l13);
B150:
$l6 = (namespace\__loadI32($l13 + 2696));
namespace\__storeI64($l13 + 2696, 0);
$l17 = (namespace\__loadI64($l13 + 2704));
namespace\__storeI64($l13 + 2704, 0);
$l14 = (namespace\__loadI64($l13 + 2712));
namespace\__storeI64($l13 + 2712, 0);
$l18 = ($l0 + 3248) & 0xFFFFFFFF;
$l5 = $l17;
$l13 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B181; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 640) & 0xFFFFFFFF, $l13, 232);
if ((($l14 !== 0))) { goto B187; }
F432::run(($l4 + 640) & 0xFFFFFFFF);
B187:
$l19 = (namespace\f249($l18, 240, 1061456041));
namespace\__storeI328($l19, 1);
namespace\__copy($__bloodpdfEngineM, ($l19 + 8) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 232);
$t42 = namespace\__loadI64($l0 + 3256);
namespace\__storeI64($l0 + 3256, (\is_int($v64 = $t42 + 1) ? $v64 : namespace\__add64($t42, 1)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l13 = ($l13 + 232) & 0xFFFFFFFF;
continue 1;
}
B181:
$l5 = (namespace\__loadI64(0 + 1299352));
$l20 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l5 & -4294967296));
F433::run($l6, ($l6) ? ((($l14 === 0)) ? $l17 : 0) : $l17, $l14);
namespace\__storeI6432(0 + 1299352, $l5);
$l6 = 1;
$l5 = (namespace\__loadI64($l0 + 3088));
if ((($l5 === 0))) { goto B47; }
B143:
$l13 = (namespace\__loadI32($l0 + 3080));
if (((((int)(((namespace\__loadI64((($l13 + 2728) & 0xFFFFFFFF))) === 0))) === 0))) { goto B216; }
$l7 = (int)(($l16 !== 0));
goto B215;
B216:
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B225; }
namespace\__store24($l4 + 872, 0, $l5, $l13);
F767::run(($l4 + 872) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l13 = (namespace\__loadI32($l4 + 872));
$l5 = (namespace\__loadI64($l4 + 880));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 888)), $l5, $l13);
B225:
$l18 = (namespace\__loadI32($l13 + 2720));
namespace\__storeI64($l13 + 2720, 0);
$l17 = (namespace\__loadI64($l13 + 2728));
namespace\__storeI64($l13 + 2728, 0);
$l14 = (namespace\__loadI64($l13 + 2736));
namespace\__storeI64($l13 + 2736, 0);
$l19 = ($l0 + 3296) & 0xFFFFFFFF;
$l5 = $l17;
$l13 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B256; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 496) & 0xFFFFFFFF, $l13, 144);
if ((($l14 !== 0))) { goto B262; }
F1195::run(($l4 + 496) & 0xFFFFFFFF);
B262:
$t59 = namespace\f69($l19, 144, 1061456041);
namespace\__copy($__bloodpdfEngineM, $t59, ($l4 + 496) & 0xFFFFFFFF, 144);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l13 = ($l13 + 144) & 0xFFFFFFFF;
continue 1;
}
B256:
$l5 = (namespace\__loadI64(0 + 1299352));
$l16 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l5 & -4294967296));
F430::run($l18, ($l18) ? ((($l14 === 0)) ? $l17 : 0) : $l17, $l14);
namespace\__storeI6432(0 + 1299352, $l5);
$l7 = 1;
$l6 = 1;
B215:
if ((($l15 === 0))) { goto B30; }
$l13 = (namespace\__loadI32($l0 + 2864));
$l19 = (int)(((namespace\__loadI64($l0 + 2872)) === 0));
$l21 = (namespace\__loadF64((($l19) ? (($l0 + 1888) & 0xFFFFFFFF) : (($l13 + 472) & 0xFFFFFFFF))));
$l22 = (namespace\__loadF64((($l19) ? (($l0 + 1880) & 0xFFFFFFFF) : (($l13 + 464) & 0xFFFFFFFF))));
$l23 = ($l0 + 4768) & 0xFFFFFFFF;
$l24 = ($l0 + 2192) & 0xFFFFFFFF;
$l25 = ($l0 + 1328) & 0xFFFFFFFF;
$l26 = ($l0 + 1944) & 0xFFFFFFFF;
$l18 = ($l0 + 3032) & 0xFFFFFFFF;
$l27 = ($l0 + 2840) & 0xFFFFFFFF;
$l5 = $l15;
$l13 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B301; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 384) & 0xFFFFFFFF, $l13, 112);
if ((($l9 !== 0))) { goto B307; }
F424::run(($l4 + 384) & 0xFFFFFFFF);
B307:
$l19 = (namespace\__loadI32($l4 + 476));
F431::run($l0, ($l4 + 384) & 0xFFFFFFFF, $l1, 1);
$l28 = 2294967296;
if ((($l19 === 4294967295))) { goto B316; }
$t70 = namespace\__loadI64($l0 + 2848);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN)))) { goto B316; }
$l28 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2840)) + ((($l19 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B316:
F488::run($l18, 0);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 144, -4616189618054758400);
namespace\__storeI64($l4 + 136, -4616189618054758400);
$l14 = (namespace\__loadI64($l0 + 2848));
$l17 = (namespace\__loadI64($l0 + 2160));
F775::run($l18, ($l4 + 384) & 0xFFFFFFFF, $l25, $l24, $l26, $l27, $l1, $l2, $l3, ($l4 + 120) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l0 + 3112));
if ((($l16 === 0))) { goto B336; }
$l28 = ((int)(($l28 !== 2294967296))) & ((int)((($l28 >= 0x80000000 ? $l28 - 0x100000000 : $l28) < namespace\__s32(0))));
$l29 = (namespace\__loadI328U($l0 + 3501));
$l19 = (namespace\__loadI32($l0 + 3104));
if ((((namespace\__loadI64($l0 + 3120)) !== 0))) { goto B346; }
namespace\__store24($l4 + 872, 0, $l16, $l19);
F776::run(($l4 + 872) & 0xFFFFFFFF, $l16, $l16, 1061456041);
$l19 = (namespace\__loadI32($l4 + 872));
$l16 = (namespace\__loadI64($l4 + 880));
namespace\__store24($l0 + 3104, (namespace\__loadI64($l4 + 888)), $l16, $l19);
B346:
$l29 = (F777::run($l0, $l19, $l22, $l21, $l18, $l1, $l29));
$l19 = (namespace\f69($l23, 24, 1061456041));
namespace\__storeI328($l19 + 16, $l28);
namespace\__storeF64($l19 + 8, $l21);
namespace\__storeI32($l19, $l29);
B336:
F780::run($l26, $l17);
F494::run($l27, $l14);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
continue 1;
}
B301:
$l5 = (namespace\__loadI64(0 + 1299352));
$l14 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l5 & -4294967296));
namespace\f150($l8, ($l8) ? ((($l9 === 0)) ? $l15 : 0) : $l15, $l9);
namespace\__storeI6432(0 + 1299352, $l5);
goto B29;
B49:
namespace\f48(530728020, 41);
namespace\__trap();
B48:
namespace\f48(530728020, 64);
namespace\__trap();
B47:
namespace\f48(530728020, 97);
namespace\__trap();
B30:
namespace\f150($l8, 0, $l9);
B29:
$l19 = (($l4 + 152) & 0xFFFFFFFF) | 1;
$l18 = ($l4 + 8) & 0xFFFFFFFF;
$l9 = (F1196::run($l0));
$l5 = $l11;
$l13 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B405; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 272) & 0xFFFFFFFF, $l13, 112);
if ((($l12 !== 0))) { goto B411; }
F424::run(($l4 + 272) & 0xFFFFFFFF);
B411:
F1197::run($l0, ($l4 + 272) & 0xFFFFFFFF, 0, $l1);
namespace\__copy($__bloodpdfEngineM, $l18, ($l4 + 272) & 0xFFFFFFFF, 112);
namespace\__storeI328($l4 + 152, 1);
namespace\__copy($__bloodpdfEngineM, $l19, ($l4 + 1) & 0xFFFFFFFF, 119);
$t91 = namespace\__loadI32($l0 + 4624);
$l14 = (namespace\__loadI64($l0 + 4632));
F624::run($l0, ($l4 + 152) & 0xFFFFFFFF, 0.0, 0, 0.0, (($l14 === 0)) ? 1299584 : $t91, $l14, $l1, $l2, $l3);
if ((((namespace\__loadI328U($l4 + 152)) !== 1))) { goto B424; }
F634::run(($l4 + 152) & 0xFFFFFFFF);
B424:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
continue 1;
}
B405:
$l5 = (namespace\__loadI64(0 + 1299352));
$l14 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l5 & -4294967296));
namespace\f150($l10, ($l10) ? ((($l12 === 0)) ? $l11 : 0) : $l11, $l12);
namespace\__storeI6432(0 + 1299352, $l5);
if (($l7)) { goto B442; }
$t97 = F1196::run($l0);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN)))) { goto B441; }
B442:
F1198::run($l0);
B441:
$__bloodpdfEngineG0 = ($l4 + 896) & 0xFFFFFFFF;
return $l6;
}
}
