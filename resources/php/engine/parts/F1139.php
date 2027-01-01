<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1139 {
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
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l4 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 2864));
if (((((int)(($l5 === 0))) === 0))) { goto B29; }
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
goto B28;
B29:
$l10 = 0;
$l9 = 0;
$l12 = (namespace\__loadI32($l0 + 2856));
$l13 = (namespace\__loadI64((($l12 + 2632) & 0xFFFFFFFF)));
if (((((int)(($l13 === 0))) === 0))) { goto B48; }
$l7 = 0;
$l14 = 0;
$l8 = 0;
goto B47;
B48:
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B60; }
namespace\__store24($l4 + 8, 0, $l5, $l12);
F744::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l12 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 24)), $l5, $l12);
B60:
$l7 = (namespace\__loadI32($l12 + 2624));
namespace\__storeI64($l12 + 2624, 0);
$l14 = (namespace\__loadI64($l12 + 2632));
namespace\__storeI64($l12 + 2632, 0);
$l8 = (namespace\__loadI64($l12 + 2640));
namespace\__storeI64($l12 + 2640, 0);
namespace\f154(0, 0, 0);
$l5 = (namespace\__loadI64($l0 + 2864));
if ((($l5 === 0))) { goto B46; }
B47:
$l12 = (namespace\__loadI32($l0 + 2856));
if (((((int)(((namespace\__loadI64((($l12 + 2656) & 0xFFFFFFFF))) === 0))) === 0))) { goto B95; }
$l6 = (int)(($l13 !== 0));
$l11 = 0;
goto B94;
B95:
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B105; }
namespace\__store24($l4 + 8, 0, $l5, $l12);
F744::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l12 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 24)), $l5, $l12);
B105:
$l9 = (namespace\__loadI32($l12 + 2648));
namespace\__storeI64($l12 + 2648, 0);
$l10 = (namespace\__loadI64($l12 + 2656));
namespace\__storeI64($l12 + 2656, 0);
$l11 = (namespace\__loadI64($l12 + 2664));
namespace\__storeI64($l12 + 2664, 0);
namespace\f154(0, 0, 0);
$l6 = 1;
$l5 = (namespace\__loadI64($l0 + 2864));
if ((($l5 === 0))) { goto B45; }
B94:
$l12 = (namespace\__loadI32($l0 + 2856));
$l15 = (int)(((namespace\__loadI64((($l12 + 2680) & 0xFFFFFFFF))) === 0));
if (($l15)) { goto B144; }
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B151; }
namespace\__store24($l4 + 8, 0, $l5, $l12);
F744::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l12 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 24)), $l5, $l12);
B151:
$l6 = (namespace\__loadI32($l12 + 2672));
namespace\__storeI64($l12 + 2672, 0);
$l16 = (namespace\__loadI64($l12 + 2680));
namespace\__storeI64($l12 + 2680, 0);
$l13 = (namespace\__loadI64($l12 + 2688));
namespace\__storeI64($l12 + 2688, 0);
$l17 = ($l0 + 3024) & 0xFFFFFFFF;
$l5 = $l16;
$l12 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B182; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 608) & 0xFFFFFFFF, $l12, 224);
if ((($l13 !== 0))) { goto B188; }
F468::run(($l4 + 608) & 0xFFFFFFFF);
B188:
$l18 = (namespace\f281($l17, 232, 1061456041));
namespace\__storeI328($l18, 1);
namespace\__copy($__bloodpdfEngineM, ($l18 + 8) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 224);
$t42 = namespace\__loadI64($l0 + 3032);
namespace\__storeI64($l0 + 3032, (\is_int($v64 = $t42 + 1) ? $v64 : namespace\__add64($t42, 1)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l12 = ($l12 + 224) & 0xFFFFFFFF;
continue 1;
}
B182:
$l5 = (namespace\__loadI64(0 + 1298840));
$l19 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1)))) | ($l5 & -4294967296));
F327::run($l6, ($l6) ? ((($l13 === 0)) ? $l16 : 0) : $l16, $l13);
namespace\__storeI6432(0 + 1298840, $l5);
$l5 = (namespace\__loadI64($l0 + 2864));
if ((($l5 === 0))) { goto B44; }
$l12 = (namespace\__loadI32($l0 + 2856));
if (((((int)(((namespace\__loadI64((($l12 + 2704) & 0xFFFFFFFF))) === 0))) === 0))) { goto B143; }
if ((($l15 === 0))) { goto B142; }
goto B141;
B144:
$l12 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64((($l12 + 2704) & 0xFFFFFFFF))) === 0))) { goto B140; }
B143:
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B229; }
namespace\__store24($l4 + 8, 0, $l5, $l12);
F744::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
$l12 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 24)), $l5, $l12);
B229:
$l17 = (namespace\__loadI32($l12 + 2696));
namespace\__storeI64($l12 + 2696, 0);
$l16 = (namespace\__loadI64($l12 + 2704));
namespace\__storeI64($l12 + 2704, 0);
$l13 = (namespace\__loadI64($l12 + 2712));
namespace\__storeI64($l12 + 2712, 0);
$l18 = ($l0 + 3072) & 0xFFFFFFFF;
$l5 = $l16;
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B260; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 472) & 0xFFFFFFFF, $l12, 136);
if ((($l13 !== 0))) { goto B266; }
F1150::run(($l4 + 472) & 0xFFFFFFFF);
B266:
$t63 = namespace\f74($l18, 136, 1061456041);
namespace\__copy($__bloodpdfEngineM, $t63, ($l4 + 472) & 0xFFFFFFFF, 136);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l12 = ($l12 + 136) & 0xFFFFFFFF;
continue 1;
}
B260:
$l5 = (namespace\__loadI64(0 + 1298840));
$l19 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1)))) | ($l5 & -4294967296));
F328::run($l17, ($l17) ? ((($l13 === 0)) ? $l16 : 0) : $l16, $l13);
namespace\__storeI6432(0 + 1298840, $l5);
B142:
namespace\__storeI64($l0 + 4352, (namespace\__loadI64($l0 + 2048)));
namespace\__storeI64($l0 + 4344, (namespace\__loadI64($l0 + 2024)));
namespace\__storeI64($l0 + 4336, (namespace\__loadI64($l0 + 2000)));
namespace\__storeI64($l0 + 4328, (namespace\__loadI64($l0 + 1976)));
namespace\__storeI64($l0 + 4320, (namespace\__loadI64($l0 + 2128)));
namespace\__storeI64($l0 + 4312, (namespace\__loadI64($l0 + 2120)));
namespace\__storeI64($l0 + 4304, (namespace\__loadI64($l0 + 2112)));
namespace\__storeI64($l0 + 4664, (namespace\__loadI64($l0 + 2624)));
B141:
$l6 = 1;
B140:
if ((($l14 === 0))) { goto B28; }
$l12 = (namespace\__loadI32($l0 + 2640));
$l18 = (int)(((namespace\__loadI64($l0 + 2648)) === 0));
$l20 = (namespace\__loadF64((($l18) ? (($l0 + 1840) & 0xFFFFFFFF) : (($l12 + 472) & 0xFFFFFFFF))));
$l21 = (namespace\__loadF64((($l18) ? (($l0 + 1832) & 0xFFFFFFFF) : (($l12 + 464) & 0xFFFFFFFF))));
$l22 = ($l0 + 4504) & 0xFFFFFFFF;
$l23 = ($l0 + 2144) & 0xFFFFFFFF;
$l24 = ($l0 + 1304) & 0xFFFFFFFF;
$l25 = ($l0 + 1896) & 0xFFFFFFFF;
$l18 = ($l0 + 2808) & 0xFFFFFFFF;
$l17 = ($l0 + 2616) & 0xFFFFFFFF;
$l5 = $l14;
$l12 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B322; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 368) & 0xFFFFFFFF, $l12, 104);
if ((($l8 !== 0))) { goto B328; }
F331::run(($l4 + 368) & 0xFFFFFFFF);
B328:
$l15 = 2294967296;
$l26 = (namespace\__loadI32($l4 + 460));
if ((($l26 === 4294967295))) { goto B334; }
$t82 = namespace\__loadI64($l0 + 2624);
if ((!(($l26 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B334; }
$l15 = (namespace\__loadI32((((((namespace\__loadI32($l17)) + ((($l26 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B334:
F517::run($l18, 0);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 144, -4616189618054758400);
namespace\__storeI64($l4 + 136, -4616189618054758400);
$l13 = (namespace\__loadI64($l0 + 2624));
$l16 = (namespace\__loadI64($l0 + 2112));
F751::run($l18, ($l4 + 368) & 0xFFFFFFFF, $l24, $l23, $l25, $l17, $l1, $l2, $l3, ($l4 + 120) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l0 + 2888));
if ((($l19 === 0))) { goto B356; }
$l26 = ((int)(($l15 !== 2294967296))) & ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0))));
$l27 = (namespace\__loadI328U($l0 + 3276));
$l15 = (namespace\__loadI32($l0 + 2880));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B366; }
namespace\__store24($l4 + 8, 0, $l19, $l15);
F752::run(($l4 + 8) & 0xFFFFFFFF, $l19, $l19, 1061456041);
$l15 = (namespace\__loadI32($l4 + 8));
$l19 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l4 + 24)), $l19, $l15);
B366:
$l27 = (F753::run($l0, $l15, $l21, $l20, $l18, $l1, $l27));
$l15 = (namespace\f74($l22, 24, 1061456041));
namespace\__storeI328($l15 + 16, $l26);
namespace\__storeF64($l15 + 8, $l20);
namespace\__storeI32($l15, $l27);
B356:
F756::run($l25, $l16);
F523::run($l17, $l13);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
B322:
$l5 = (namespace\__loadI64(0 + 1298840));
$l13 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l5 & -4294967296));
namespace\f154($l7, ($l7) ? ((($l8 === 0)) ? $l14 : 0) : $l14, $l8);
namespace\__storeI6432(0 + 1298840, $l5);
goto B27;
B46:
namespace\f48(530728020, 41);
namespace\__trap();
B45:
namespace\f48(530728020, 64);
namespace\__trap();
B44:
namespace\f48(530728020, 97);
namespace\__trap();
B28:
namespace\f154($l7, 0, $l8);
B27:
$l18 = (($l4 + 152) & 0xFFFFFFFF) | 1;
$l17 = ($l4 + 15) & 0xFFFFFFFF;
$l5 = $l10;
$l12 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B423; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, $l12, 104);
if ((($l11 !== 0))) { goto B429; }
F331::run(($l4 + 264) & 0xFFFFFFFF);
B429:
namespace\__copy($__bloodpdfEngineM, $l17, ($l4 + 264) & 0xFFFFFFFF, 104);
namespace\__storeI328($l4 + 152, 1);
namespace\__copy($__bloodpdfEngineM, $l18, ($l4 + 8) & 0xFFFFFFFF, 111);
$t102 = namespace\__loadI32($l0 + 4360);
$l13 = (namespace\__loadI64($l0 + 4368));
F620::run($l0, ($l4 + 152) & 0xFFFFFFFF, 0.0, 0, 0.0, (($l13 === 0)) ? 1299072 : $t102, $l13, $l1, $l2, $l3);
if ((((namespace\__loadI328U($l4 + 152)) !== 1))) { goto B441; }
F630::run(($l4 + 152) & 0xFFFFFFFF);
B441:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
B423:
$l5 = (namespace\__loadI64(0 + 1298840));
$l13 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l5 & -4294967296));
namespace\f154($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
namespace\__storeI6432(0 + 1298840, $l5);
$__bloodpdfEngineG0 = ($l4 + 832) & 0xFFFFFFFF;
return $l6;
}
}
