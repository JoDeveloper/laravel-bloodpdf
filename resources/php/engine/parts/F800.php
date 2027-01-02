<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F800 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l27 = ($__bloodpdfEngineG0 - 12048) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l27;
namespace\__fill($__bloodpdfEngineM, ($l27 + 7480) & 0xFFFFFFFF, 0, 240);
$l28 = ($l1 + 32) & 0xFFFFFFFF;
$l29 = (namespace\__loadI64($l1 + 40));
if ((($l29 !== 1))) { goto B64; }
if ((((namespace\__loadI32($l0 + 3460)) < 8))) { goto B63; }
B64:
$l30 = (namespace\__loadI32($l28));
goto B62;
B63:
$l31 = ($l0 + 1328) & 0xFFFFFFFF;
if (((F636::run($l1, $l31, ($l0 + 2912) & 0xFFFFFFFF)) & 1)) { goto B77; }
$l30 = (namespace\__loadI32($l28));
if (((((F801::run($l30, $l31, 0)) & 1) === 0))) { goto B62; }
B77:
if (((($l2 & 1) === 0))) { goto B88; }
$t11 = namespace\__loadI32($l0 + 1584);
$t12 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32($l1 + 32));
$t14 = namespace\__loadI32($l2 + 84);
F554::run(($l27 + 8392) & 0xFFFFFFFF, $t11, $t12, $t14);
namespace\__storeI328($l27 + 11498, 0);
$l32 = (F134::run($l31, ($l27 + 8392) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l1 + 48)) !== 0))) { goto B100; }
namespace\__store24($l27 + 11792, 0, 1, $l2);
namespace\f528(($l27 + 11792) & 0xFFFFFFFF, 1, 1, 1972117137);
$l2 = (namespace\__loadI32($l27 + 11792));
$l33 = (namespace\__loadI64($l27 + 11800));
namespace\__store24($l1 + 32, (namespace\__loadI64($l27 + 11808)), $l33, $l2);
B100:
namespace\__storeI32($l2 + 84, $l32);
F437::run($l2, $l31, 0);
B88:
namespace\__copy($__bloodpdfEngineM, ($l27 + 144) & 0xFFFFFFFF, $l1, 112);
$l15 = (namespace\__loadF64($l0 + 3368));
$l34 = (namespace\__loadI32($l0 + 3448));
$l30 = 1;
$t23 = namespace\__loadI32($l0 + 1584);
$t24 = namespace\__loadI64($l0 + 1592);
$t25 = namespace\__loadI32($l0 + 2320);
$t26 = namespace\__loadI64($l0 + 2328);
$t27 = namespace\__loadI32($l0 + 2840);
$l33 = (namespace\__loadI64($l0 + 2848));
if (((F438::run($l1, $t23, $t24, $t25, $t26, (($l33 === 0)) ? 1299584 : $t27, $l33)) & 1)) { goto B144; }
$t31 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32($l3 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B141; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3062)) !== 1))) { goto B143; }
B144:
$t37 = namespace\__loadI32($l0 + 2864);
$t38 = namespace\__loadI64($l0 + 2872);
F670::run(($l27 + 11768) & 0xFFFFFFFF, $t37, $t38, $l34);
goto B142;
B143:
namespace\__zero24($l27 + 11768);
$l30 = 0;
B142:
$t39 = namespace\__loadI64($l0 + 2328);
$l2 = (namespace\__loadI32($l3 + 88));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B140; }
$t42 = namespace\__loadI64($l0 + 1592);
$l32 = (namespace\__loadI32($l3 + 84));
if ((!(($l32 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B139; }
$l35 = (namespace\__loadF64($l0 + 3376));
$l32 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l32 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109));
$l2 = ((namespace\__loadI32($l0 + 2320)) + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadF64($l2 + 32));
$l37 = (namespace\__loadF64($l2 + 64));
$l38 = (namespace\__loadF64($l0 + 3384));
$l39 = $l12 + $l38;
namespace\__storeF64($l0 + 3384, (($l12 > (0.0))) ? (($l9 * (namespace\__u64tof($l7))) + $l39) : $l39);
$l40 = $l35 + (($l32) ? ($l9 + ($l37 + $l36)) : (0.0));
$l36 = $l10 + $l40;
namespace\__storeF64($l0 + 3376, (($l10 > (0.0))) ? (($l9 * (namespace\__u64tof($l5))) + $l36) : $l36);
$t52 = F443::run($l0);
F444::run($l0, $l1, $l34, $l15 + $t52);
$t53 = F443::run($l0);
F445::run($l0, $l1, $l34, $l8, $l15 + $t53);
$l32 = (namespace\__loadI32($l27 + 176));
namespace\__storeI64($l27 + 176, 0);
$l41 = (namespace\__loadI64($l27 + 184));
namespace\__storeI64($l27 + 184, 0);
$l29 = (namespace\__loadI64($l27 + 192));
namespace\__storeI64($l27 + 192, 0);
$l2 = ((namespace\__loadI32($l0 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B138; }
namespace\__storeI32($l0 + 3472, $l2);
$l2 = ((namespace\__loadI32($l0 + 3460)) + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B137; }
$l42 = ($l0 + 2192) & 0xFFFFFFFF;
$l43 = ($l0 + 2840) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 3460, $l2);
$l33 = $l41;
$l2 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B230; }
namespace\__copy($__bloodpdfEngineM, ($l27 + 11544) & 0xFFFFFFFF, $l2, 112);
if ((($l29 !== 0))) { goto B236; }
F424::run(($l27 + 11544) & 0xFFFFFFFF);
B236:
namespace\__copy($__bloodpdfEngineM, ($l27 + 11656) & 0xFFFFFFFF, ($l27 + 11544) & 0xFFFFFFFF, 112);
F802::run($l0, ($l27 + 11656) & 0xFFFFFFFF, $l24);
F441::run($l0, ($l27 + 11656) & 0xFFFFFFFF, $l8, $l22, $l23, $l24, $l25, $l26);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
B230:
$l33 = (namespace\__loadI64(0 + 1299352));
$l44 = $l33 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l44 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l44 + 1) ? $v64 : namespace\__add64($l44, 1)))) | ($l33 & -4294967296));
namespace\f150($l32, ($l32) ? ((($l29 === 0)) ? $l41 : 0) : $l41, $l29);
namespace\__storeI6432(0 + 1299352, $l33);
$l2 = (namespace\__loadI32($l0 + 3460));
$l32 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l32 > $l2))) { goto B136; }
namespace\__storeI32($l0 + 3460, $l32);
$l2 = (namespace\__loadI32($l0 + 3472));
$l32 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l32 > $l2))) { goto B135; }
namespace\__storeI32($l0 + 3472, $l32);
$l2 = 4294967295;
$t68 = namespace\__loadI64($l0 + 2352);
$l32 = (namespace\__loadI32($l27 + 240));
if ((!(($l32 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B268; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l32 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B268:
$t73 = namespace\__loadF64($l27 + 144);
F682::run($l0, $l2, $l8 + $t73, $l34, $l15);
if ((($l30 === 0))) { goto B282; }
$l30 = (namespace\__loadI32($l27 + 11768));
$l45 = (namespace\__loadI64($l27 + 11776));
$t77 = namespace\__loadI32($l0 + 2840);
$l33 = (namespace\__loadI64($l0 + 2848));
F446::run(($l27 + 11992) & 0xFFFFFFFF, ($l27 + 144) & 0xFFFFFFFF, $l42, (($l33 === 0)) ? 1299584 : $t77, $l33);
$l32 = ((namespace\__loadI32($l0 + 3448)) + 1) & 0xFFFFFFFF;
if ((($l32 === 0))) { goto B134; }
$l36 = (namespace\__loadF64($l27 + 12000));
$l37 = (namespace\__loadF64($l27 + 152));
$l46 = $l36 - $l37;
$l2 = (((($l34 * 920) & 0xFFFFFFFF)) + 592) & 0xFFFFFFFF;
$t83 = namespace\__loadF64($l27 + 168);
$t84 = namespace\__loadF64($l27 + 12016);
$l47 = (($l37 + $t83) - $l36) - $t84;
$l48 = $l34;
$l44 = namespace\__sub64($l48, (((($l34 > $l32)) ? $l34 : $l32)));
$l49 = (namespace\__loadF64($l27 + 12008));
$l50 = (namespace\__loadF64($l27 + 160));
$l32 = $l34;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l44 + $l33) ? $v64 : namespace\__add64($l44, $l33))) === 0))) { goto B314; }
$t88 = namespace\__loadI64($l0 + 2872);
$l29 = (\is_int($v64 = $l48 + $l33) ? $v64 : namespace\__add64($l48, $l33));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN)))) { goto B133; }
$l51 = ((namespace\__loadI32($l0 + 2864)) + $l2) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l51 + 324) & 0xFFFFFFFF))))) { goto B323; }
$t93 = namespace\__loadF64($l0 + 3376);
$l52 = (int)(($l33 === 0));
$l37 = ($l52) ? $l15 : $t93;
$l53 = ($l51 + 224) & 0xFFFFFFFF;
$l54 = ($l51 + 216) & 0xFFFFFFFF;
$l55 = (namespace\__loadI6432U($l0 + 3448));
if ((($l29 !== $l55))) { goto B335; }
$l36 = (namespace\__loadF64($l0 + 3368));
goto B334;
B335:
$t97 = namespace\__loadF64((($l51 + 264) & 0xFFFFFFFF));
$t98 = namespace\__loadF64($l0 + 3384);
$l36 = $t97 - $t98;
B334:
$l39 = (namespace\__loadF64($l53));
$l56 = (namespace\__loadF64($l54));
$l36 = $l36 - $l37;
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B353; }
if ((($l36 != (0.0)))) { goto B352; }
B353:
$l36 = 0.0;
B352:
$l37 = $l39 + $l37;
$l39 = $l8 + $l56;
$l41 = 0;
if ((!(($l33 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B365; }
$l41 = (namespace\__loadI64($l30));
B365:
F683::run(($l27 + 11968) & 0xFFFFFFFF, $l0, $l32, $l41);
namespace\__storeF64($l27 + 11952, $l50);
$t105 = namespace\__loadF64($l27 + 144);
namespace\__storeF64($l27 + 11936, $l39 + $t105);
namespace\__storeF64($l27 + 11944, $l37);
$l56 = ($l52) ? $l46 : (0.0);
$l37 = $l37 + $l56;
namespace\__storeF64($l27 + 11960, $l36);
$t106 = namespace\__loadF64($l27 + 11992);
$l39 = $l39 + $t106;
$l51 = (int)(($l29 === $l55));
$l36 = ($l36 - $l56) - (($l51) ? $l47 : (0.0));
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B382; }
if ((($l36 != (0.0)))) { goto B381; }
B382:
$l36 = 0.0;
B381:
namespace\__storeF64($l27 + 11928, $l36);
namespace\__storeF64($l27 + 11920, $l49);
namespace\__storeF64($l27 + 11912, $l37);
namespace\__storeF64($l27 + 11904, $l39);
F661::run(($l27 + 11792) & 0xFFFFFFFF, ($l27 + 144) & 0xFFFFFFFF, ($l27 + 11936) & 0xFFFFFFFF, ($l27 + 11904) & 0xFFFFFFFF, $l52, $l51, ($l27 + 11968) & 0xFFFFFFFF, $l31, $l42, $l43);
$l41 = (namespace\__loadI64($l0 + 2872));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B132; }
$l51 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B403; }
namespace\__store24($l27 + 12024, 0, $l41, $l51);
F619::run(($l27 + 12024) & 0xFFFFFFFF, $l41, $l41, 3101298277);
$l51 = (namespace\__loadI32($l27 + 12024));
$l29 = (namespace\__loadI64($l27 + 12032));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l27 + 12040)), $l29, $l51);
B403:
namespace\f439(($l51 + $l2) & 0xFFFFFFFF, ($l27 + 11792) & 0xFFFFFFFF);
B323:
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 920) & 0xFFFFFFFF;
$l30 = ($l30 + 8) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
}
B314:
if (((((int)(((namespace\__loadI64($l27 + 11784)) === 0))) === 0))) { goto B281; }
goto B280;
B282:
if ((((namespace\__loadI64($l27 + 11784)) === 0))) { goto B280; }
B281:
namespace\f80((namespace\__loadI6432U($l27 + 11768)));
B280:
namespace\f442(0, 0, 0);
namespace\__storeF64($l0 + 3376, $l35);
$l37 = (namespace\__loadF64($l0 + 3384));
namespace\__storeF64($l0 + 3384, $l38);
$l32 = (namespace\__loadI32($l0 + 3448));
$l2 = ($l32 + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B131; }
$l41 = ((($l34 > $l2)) ? $l34 : $l2);
$l48 = $l32;
$l51 = (namespace\__loadI328U($l19));
$l45 = (namespace\__loadI64($l18));
$l36 = (namespace\__loadF64($l17));
$l55 = $l34;
$l29 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = (namespace\__loadI64($l0 + 2872));
$l44 = ((($l33 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l33;
$l2 = ($l29 & 0xFFFFFFFF);
$l32 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = ((((namespace\__loadI32($l0 + 2864)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 916) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = $l29;
if ((($l41 === $l33))) { goto B472; }
if ((($l44 === $l33))) { goto B130; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l30 = (namespace\__loadI328U($l2));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
if (($l30)) { continue 1; }
break;
}
if ((($l33 === $l55))) { goto B489; }
namespace\__storeF64($l17, $l35);
namespace\__storeI32($l16, $l32);
$l45 = 0;
namespace\__storeI64($l18, 0);
$l51 = 0;
namespace\__storeI328($l19, 0);
namespace\__storeI328($l21, 1);
namespace\__storeI64($l20, 0);
if (((((int)(($l10 > (0.0)))) === 0))) { goto B500; }
$l51 = 0;
$t136 = F797::run($l0, $l4, $l5, $l8, $l9, 0, $l32, $l40, 0);
B500:
$l36 = $l35;
B489:
if ((($l33 === $l48))) { continue 1; }
$t138 = namespace\__loadI64($l0 + 2872);
if ((!(($l33 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN)))) { goto B129; }
$l39 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l32 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856));
if (((((int)(($l12 > (0.0)))) === 0))) { goto B516; }
$t143 = F797::run($l0, $l6, $l7, $l8, $l9, 0, $l32, $l39 - $l37, 0);
B516:
if (((($l13 & 1) === 0))) { continue 1; }
F685::run($l0, $l3, $l8, $l32, $l36, $l39 - $l38, $l45, $l51, 0);
continue 1;
B472:
break;
}
$t145 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l9 + $t145);
$t146 = namespace\__loadI64($l20);
$l33 = (\is_int($v64 = $t146 + 1) ? $v64 : namespace\__add64($t146, 1));
if ((($l33 === 0))) { goto B128; }
namespace\__storeI64($l20, $l33);
goto B61;
B141:
namespace\f48(1023724436, 18);
namespace\__trap();
B140:
namespace\f48(1023724436, 41);
namespace\__trap();
B139:
namespace\f48(1023724436, 52);
namespace\__trap();
B138:
namespace\f45(1023724436, 140);
namespace\__trap();
B137:
namespace\f45(1023724436, 147);
namespace\__trap();
B136:
namespace\f45(1023724436, 168);
namespace\__trap();
B135:
namespace\f45(1023724436, 175);
namespace\__trap();
B134:
namespace\f45(1550649138, 10);
namespace\__trap();
B133:
namespace\f48(1550649138, 19);
namespace\__trap();
B132:
namespace\f48(1550649138, 170);
namespace\__trap();
B131:
namespace\f45(1023724436, 221);
namespace\__trap();
B130:
namespace\f48(1023724436, 226);
namespace\__trap();
B129:
namespace\f48(1023724436, 278);
namespace\__trap();
B128:
namespace\f45(1023724436, 327);
namespace\__trap();
B62:
$l33 = 0;
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
$l44 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l28 + 16, 0);
$l2 = 0;
$l32 = 0;
$l41 = 0;
$l57 = (int)(($l29 === 0));
if (($l57)) { goto B588; }
namespace\f73(($l27 + 72) & 0xFFFFFFFF, 0, 0, 0, 112, $l29, 0, 1972117137);
$l32 = (namespace\__loadI32($l27 + 72));
$l41 = (namespace\__loadI64($l27 + 88));
B588:
namespace\__store24($l27 + 8368, $l41, 0, $l32);
if (($l57)) { goto B602; }
namespace\f73(($l27 + 48) & 0xFFFFFFFF, 0, 0, 0, 120, $l29, 0, 1972117137);
$l2 = (namespace\__loadI32($l27 + 48));
$l33 = (namespace\__loadI64($l27 + 64));
B602:
namespace\__storeI64($l27 + 8360, $l33);
namespace\__storeI64($l27 + 8352, 0);
$l58 = 0;
namespace\__storeI32($l27 + 8348, 0);
namespace\__storeI32($l27 + 8344, $l2);
if (($l57)) { goto B616; }
$l58 = ((namespace\f266($l29, 1, 1972117137)) & 0xFFFFFFFF);
B616:
$l42 = ($l0 + 1328) & 0xFFFFFFFF;
$l59 = ($l0 + 2192) & 0xFFFFFFFF;
$l60 = ($l0 + 2840) & 0xFFFFFFFF;
$l33 = $l29;
$l2 = $l30;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B628; }
namespace\__copy($__bloodpdfEngineM, ($l27 + 8120) & 0xFFFFFFFF, $l2, 112);
if ((($l44 !== 0))) { goto B634; }
F424::run(($l27 + 8120) & 0xFFFFFFFF);
B634:
namespace\__copy($__bloodpdfEngineM, ($l27 + 8232) & 0xFFFFFFFF, ($l27 + 8120) & 0xFFFFFFFF, 112);
F802::run($l0, ($l27 + 8232) & 0xFFFFFFFF, $l24);
$t159 = namespace\__loadI32($l0 + 2840);
$l41 = (namespace\__loadI64($l0 + 2848));
F446::run(($l27 + 8088) & 0xFFFFFFFF, ($l27 + 8232) & 0xFFFFFFFF, $l59, (($l41 === 0)) ? 1299584 : $t159, $l41);
namespace\__zero24($l27 + 120);
F661::run(($l27 + 7976) & 0xFFFFFFFF, ($l27 + 8232) & 0xFFFFFFFF, ($l27 + 8232) & 0xFFFFFFFF, ($l27 + 8088) & 0xFFFFFFFF, 1, 1, ($l27 + 120) & 0xFFFFFFFF, $l42, $l59, $l60);
namespace\f439(($l27 + 8368) & 0xFFFFFFFF, ($l27 + 7976) & 0xFFFFFFFF);
$l32 = (namespace\f249(($l27 + 8344) & 0xFFFFFFFF, 120, 1972117137));
namespace\__copy($__bloodpdfEngineM, ($l32 + 8) & 0xFFFFFFFF, ($l27 + 8232) & 0xFFFFFFFF, 112);
namespace\__storeI328($l32, 1);
$t162 = namespace\__loadI64($l27 + 8352);
$l41 = (\is_int($v64 = $t162 + 1) ? $v64 : namespace\__add64($t162, 1));
namespace\__storeI64($l27 + 8352, $l41);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
B628:
$l33 = (namespace\__loadI64(0 + 1299352));
$l48 = $l33 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1)))) | ($l33 & -4294967296));
namespace\f150($l30, ($l30) ? ((($l44 === 0)) ? $l29 : 0) : $l29, $l44);
namespace\__storeI6432(0 + 1299352, $l33);
$l2 = (int)(($l10 > (0.0)));
$l61 = ((int)((($l14 & 255) !== 0))) & $l2;
$l56 = ($l2) ? $l15 : (0.0);
$l62 = ($l0 + 1944) & 0xFFFFFFFF;
$l63 = ($l0 + 2912) & 0xFFFFFFFF;
$l64 = ((($l27 + 6985) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ($l27 + 7601) & 0xFFFFFFFF;
$l66 = (($l27 + 7480) & 0xFFFFFFFF) | 1;
$l67 = ((($l27 + 7721) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l68 = ($l27 + 3133) & 0xFFFFFFFF;
$l69 = ($l27 + 3120) & 0xFFFFFFFF;
$l70 = ($l27 + 6220) & 0xFFFFFFFF;
$l71 = ($l27 + 6216) & 0xFFFFFFFF;
$l72 = ($l27 + 3864) & 0xFFFFFFFF;
$l73 = ($l27 + 4288) & 0xFFFFFFFF;
$l74 = ((($l27 + 7480) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l44 = (namespace\__loadI64($l27 + 8360));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l75 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((511 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN)))) { goto B699; }
if (((namespace\__loadI328U($l0 + 3495)))) { goto B698; }
$l36 = (namespace\f440($l0)) - $l12;
if ((($l36 < (1.0)))) { goto B706; }
if ((($l36 != $l36))) { goto B706; }
if ((($l36 != (1.0)))) { goto B705; }
B706:
$l36 = 1.0;
B705:
$l48 = 0;
$l32 = (int)(((namespace\__loadI64($l20)) !== 0));
$t173 = namespace\__loadI328U($l0 + 3494);
$t174 = namespace\__loadI328U($l21);
$l30 = ($t173 | $t174) ^ 1;
$l2 = 0;
$l33 = 0;
if (($l57)) { goto B726; }
namespace\f73(($l27 + 24) & 0xFFFFFFFF, 0, 0, 0, 120, $l29, 0, 1972117137);
$l2 = (namespace\__loadI32($l27 + 24));
$l33 = (namespace\__loadI64($l27 + 40));
B726:
$l32 = $l32 | $l30;
namespace\__store24($l27 + 7952, $l33, 0, $l2);
$l33 = $l29;
goto B697;
B699:
if (($l57)) { goto B743; }
namespace\f80($l58);
B743:
F660::run((namespace\__loadI32($l27 + 8344)), $l41, $l44);
$t180 = namespace\__loadI32($l27 + 8368);
$t181 = namespace\__loadI64($l27 + 8376);
$t182 = namespace\__loadI64($l27 + 8384);
namespace\f150($t180, $t181, $t182);
$t183 = namespace\__loadI32($l28);
$t184 = namespace\__loadI64($l28 + 8);
$t185 = namespace\__loadI64($l28 + 16);
namespace\f442($t183, $t184, $t185);
goto B61;
B698:
if (($l57)) { goto B760; }
namespace\f80($l58);
B760:
F660::run((namespace\__loadI32($l27 + 8344)), $l41, $l44);
$t188 = namespace\__loadI32($l27 + 8368);
$t189 = namespace\__loadI64($l27 + 8376);
$t190 = namespace\__loadI64($l27 + 8384);
namespace\f150($t188, $t189, $t190);
$t191 = namespace\__loadI32($l28);
$t192 = namespace\__loadI64($l28 + 8);
$t193 = namespace\__loadI64($l28 + 16);
namespace\f442($t191, $t192, $t193);
goto B61;
B697:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B777; }
namespace\__storeI328((namespace\f249(($l27 + 7952) & 0xFFFFFFFF, 120, 1972117137)), 0);
$t196 = namespace\__loadI64($l27 + 7960);
$l48 = (\is_int($v64 = $t196 + 1) ? $v64 : namespace\__add64($t196, 1));
namespace\__storeI64($l27 + 7960, $l48);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
continue 1;
}
B777:
$l37 = $l36 + (0.05);
$l76 = (int)(($l75 === 0));
$l77 = $l76 & $l32;
$l53 = 0;
$l78 = (namespace\__loadI32($l27 + 7956));
$l55 = (namespace\__loadI64($l27 + 7968));
$l31 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === 2))) { goto B801; }
$l79 = ($l53 + 1) & 0xFFFFFFFF;
$l34 = 0;
$l33 = 0;
$l52 = (namespace\__loadI32($l27 + 8344));
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = ($l33 & 0xFFFFFFFF);
$l2 = (($l32 * 120) & 0xFFFFFFFF);
$l30 = ($l32 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l33))) { goto B817; }
if ((!(($l33 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B686; }
if ((($l44 !== 0))) { goto B824; }
namespace\__store24($l27 + 11792, 0, $l41, $l52);
F646::run(($l27 + 11792) & 0xFFFFFFFF, $l41, $l41, 1972117137);
$l44 = (namespace\__loadI64($l27 + 11808));
$l41 = (namespace\__loadI64($l27 + 11800));
$l52 = (namespace\__loadI32($l27 + 11792));
B824:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l32 = ($l52 + $l2) & 0xFFFFFFFF;
$l51 = (namespace\__loadI328U($l32));
namespace\__copy($__bloodpdfEngineM, ($l27 + 7721) & 0xFFFFFFFF, ($l32 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l32, 0);
$l2 = ($l2 + 120) & 0xFFFFFFFF;
$l30 = ($l30 + 1) & 0xFFFFFFFF;
if ((($l51 === 0))) { continue 1; }
break;
}
namespace\__storeI32($l27 + 8344, $l52);
namespace\__copy($__bloodpdfEngineM, ($l27 + 7840) & 0xFFFFFFFF, $l67, 112);
$l43 = $l31;
if (((((int)(((namespace\__loadF64($l27 + 7864)) <= $l37))) === 0))) { goto B854; }
$l43 = (F636::run(($l27 + 7840) & 0xFFFFFFFF, $l42, $l63)) | $l31;
B854:
namespace\__copy($__bloodpdfEngineM, ($l27 + 11792) & 0xFFFFFFFF, $l67, 112);
F803::run(($l27 + 7480) & 0xFFFFFFFF, $l0, ($l27 + 11792) & 0xFFFFFFFF, $l36, 0.0, (int)(($l53 === 1)), 0, 0);
$l51 = (namespace\__loadI328U($l27 + 7480));
namespace\__copy($__bloodpdfEngineM, ($l27 + 7361) & 0xFFFFFFFF, $l66, 119);
namespace\__fill($__bloodpdfEngineM, ($l27 + 7480) & 0xFFFFFFFF, 0, 120);
$l2 = (namespace\__loadI328U($l27 + 7600));
namespace\__copy($__bloodpdfEngineM, ($l27 + 7242) & 0xFFFFFFFF, $l65, 119);
namespace\__fill($__bloodpdfEngineM, $l74, 0, 120);
$l45 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
if ((!(($l45 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B687; }
$l32 = (namespace\__loadI32($l27 + 7952));
if ((($l55 !== 0))) { goto B876; }
namespace\__storeI64($l27 + 11808, 0);
namespace\__storeI64($l27 + 11800, $l48);
$l78 = 0;
namespace\__storeI32($l27 + 11796, 0);
namespace\__storeI32($l27 + 11792, $l32);
F646::run(($l27 + 11792) & 0xFFFFFFFF, $l48, $l48, 1972117137);
$l32 = (namespace\__loadI32($l27 + 11792));
namespace\__storeI32($l27 + 7952, $l32);
$l55 = (namespace\__loadI64($l27 + 11808));
$l48 = (namespace\__loadI64($l27 + 11800));
B876:
$l30 = (($l30 * 120) & 0xFFFFFFFF);
$l32 = ($l32 + $l30) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l32)) !== 1))) { goto B893; }
F634::run($l32);
B893:
namespace\__storeI328($l32, $l51);
namespace\__copy($__bloodpdfEngineM, ($l32 + 1) & 0xFFFFFFFF, ($l27 + 7361) & 0xFFFFFFFF, 119);
if ((!(($l45 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B688; }
if ((($l44 !== 0))) { goto B905; }
namespace\__store24($l27 + 11792, 0, $l41, $l52);
F646::run(($l27 + 11792) & 0xFFFFFFFF, $l41, $l41, 1972117137);
$l52 = (namespace\__loadI32($l27 + 11792));
namespace\__storeI32($l27 + 8344, $l52);
$l44 = (namespace\__loadI64($l27 + 11808));
$l41 = (namespace\__loadI64($l27 + 11800));
B905:
$l51 = (int)(($l51 !== 0));
$l80 = (int)(($l2 !== 0));
$l32 = ($l52 + $l30) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l32)) !== 1))) { goto B923; }
F634::run($l32);
B923:
$l31 = ($l2) ? $l43 : $l31;
$l54 = $l51 | $l54;
$l34 = $l80 | $l34;
namespace\__storeI328($l32, $l2);
namespace\__copy($__bloodpdfEngineM, ($l32 + 1) & 0xFFFFFFFF, ($l27 + 7242) & 0xFFFFFFFF, 119);
continue 1;
B817:
break;
}
namespace\__storeI32($l27 + 8344, $l52);
if (($l54 & 1)) { goto B801; }
$l53 = $l79;
if ((($l77 === 0))) { continue 1; }
break;
}
namespace\__storeI64($l27 + 7968, $l55);
namespace\__storeI64($l27 + 7960, $l48);
namespace\__storeI32($l27 + 7956, $l78);
F804::run($l0, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, 0, $l22, $l23, $l24, $l25, $l26);
namespace\__storeI328($l21, 1);
F660::run((namespace\__loadI32($l27 + 7952)), $l48, $l55);
continue 2;
B801:
$l53 = (namespace\__loadI32($l27 + 7952));
$l32 = ($l53 + 4294967176) & 0xFFFFFFFF;
$l54 = $l34 ^ 1;
$l37 = 0.0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l32 + (namespace\__mul32((($l33 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l33))) { goto B965; }
if ((($l48 === $l33))) { goto B689; }
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l2 = ($l2 + 120) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) === 0))) { continue 1; }
break;
}
$l39 = (namespace\__loadF64($l2 + 32));
if ((($l37 > $l39))) { continue 1; }
if ((($l39 != $l39))) { continue 1; }
$l37 = (($l37 == $l39)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l39))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1]) : $l39;
continue 1;
B965:
break;
}
$l79 = $l34 & 1;
if (((($l79 & $l31) !== 1))) { goto B990; }
$l2 = (namespace\__loadI32($l27 + 8344));
$l33 = $l29;
$l45 = $l41;
$l32 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B990; }
if ((($l45 === 0))) { goto B690; }
if (((namespace\__loadI328U($l2)))) { goto B1005; }
namespace\__storeI328($l32, 1);
B1005:
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l45 = (\is_int($v64 = $l45 + -1) ? $v64 : namespace\__add64($l45, -1));
$l2 = ($l2 + 120) & 0xFFFFFFFF;
$l32 = ($l32 + 1) & 0xFFFFFFFF;
continue 1;
}
B990:
$l33 = 0;
$l30 = ((int)(($l75 !== 0))) & $l61;
$l32 = 0;
$l2 = 0;
$l45 = 0;
if (($l57)) { goto B1023; }
namespace\f73($l27, 0, 0, 0, 112, $l29, 0, 1972117137);
$l2 = (namespace\__loadI32($l27));
$l45 = (namespace\__loadI64($l27 + 16));
B1023:
$l36 = ($l79) ? $l36 : $l37;
namespace\__store24($l27 + 7216, $l45, 0, $l2);
$t249 = namespace\__loadI32($l1 + 92);
$l31 = $l30 & ((int)(($t249 === 4294967295)));
$l2 = (namespace\__loadI32($l27 + 8368));
$l45 = (namespace\__loadI64($l27 + 8376));
$l51 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l33))) { goto B1050; }
if ((!(($l33 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B1049; }
if ((($l55 !== 0))) { goto B1055; }
namespace\__storeI64($l27 + 11808, 0);
namespace\__storeI64($l27 + 11800, $l48);
$l78 = 0;
namespace\__storeI32($l27 + 11796, 0);
namespace\__storeI32($l27 + 11792, $l53);
F646::run(($l27 + 11792) & 0xFFFFFFFF, $l48, $l48, 1972117137);
$l55 = (namespace\__loadI64($l27 + 11808));
$l48 = (namespace\__loadI64($l27 + 11800));
$l53 = (namespace\__loadI32($l27 + 11792));
B1055:
$l30 = ($l53 + $l32) & 0xFFFFFFFF;
$l52 = (namespace\__loadI328U($l30));
namespace\__copy($__bloodpdfEngineM, ($l27 + 6985) & 0xFFFFFFFF, ($l30 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l30, 0);
if ((($l52 === 0))) { goto B1076; }
namespace\__copy($__bloodpdfEngineM, ($l27 + 7104) & 0xFFFFFFFF, $l64, 112);
F805::run($l0, ($l27 + 7104) & 0xFFFFFFFF, $l76, $l54, $l36);
$l30 = ($l27 + 7104) & 0xFFFFFFFF;
goto B1046;
B1076:
if (((($l33 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B1047; }
namespace\f48(986058568, 411);
namespace\__trap();
B1050:
namespace\__storeI64($l27 + 7968, $l55);
namespace\__storeI64($l27 + 7960, $l48);
namespace\__storeI32($l27 + 7952, $l53);
namespace\__storeI32($l27 + 7956, $l78);
F660::run($l53, $l48, $l55);
namespace\__storeF64($l27 + 392, $l36);
namespace\__storeF64($l27 + 384, (namespace\__loadF64($l1 + 16)));
namespace\__storeF64($l27 + 376, (namespace\__loadF64($l1 + 8)));
namespace\__storeF64($l27 + 368, (namespace\__loadF64($l1)));
F661::run(($l27 + 256) & 0xFFFFFFFF, $l1, ($l27 + 368) & 0xFFFFFFFF, ($l27 + 368) & 0xFFFFFFFF, $l76, $l54, ($l27 + 7216) & 0xFFFFFFFF, $l42, $l59, $l60);
$l33 = (namespace\__loadI64($l20));
if ((($l76 === 0))) { goto B1104; }
$t266 = namespace\__loadI328U($l19);
F806::run($l0, ($l27 + 256) & 0xFFFFFFFF, $t266, $l33, $l14, $l10);
B1104:
$l2 = (namespace\__loadI32($l0 + 3448));
$t268 = F611::run($l0);
$t269 = F443::run($l0);
$t270 = namespace\__loadF64($l0 + 3368);
$t271 = namespace\__loadF64($l27 + 264);
F612::run(($l27 + 256) & 0xFFFFFFFF, $l8 + $t268, ($t269 + $t270) - $t271, $l62, $l60);
F613::run($l0, ($l27 + 256) & 0xFFFFFFFF, $l2);
F614::run($l0, $l2, ($l27 + 256) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3494, 0);
$t272 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, (($l79) ? (0.0) : $l9) + ($l36 + $t272));
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if ((($l33 === 0))) { goto B1048; }
namespace\__storeI64($l20, $l33);
if (($l79)) { goto B1126; }
if (($l57)) { goto B1129; }
namespace\f80($l58);
B1129:
F660::run((namespace\__loadI32($l27 + 8344)), $l41, $l44);
$t277 = namespace\__loadI32($l27 + 8368);
$t278 = namespace\__loadI64($l27 + 8376);
$t279 = namespace\__loadI64($l27 + 8384);
namespace\f150($t277, $t278, $t279);
$t280 = namespace\__loadI32($l28);
$t281 = namespace\__loadI64($l28 + 8);
$t282 = namespace\__loadI64($l28 + 16);
namespace\f442($t280, $t281, $t282);
goto B61;
B1126:
F804::run($l0, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l56, $l16, $l17, $l18, $l19, $l20, 0, $l22, $l23, $l24, $l25, $l26);
namespace\__storeI328($l21, 1);
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : namespace\__add64($l75, 1));
continue 2;
B1049:
namespace\f48(986058568, 393);
namespace\__trap();
B1048:
namespace\f45(986058568, 635);
namespace\__trap();
B1047:
namespace\__storeF64($l27 + 6976, $l36);
namespace\__storeI64($l27 + 96, 0);
namespace\__storeI64($l27 + 104, 0);
namespace\__storeI64($l27 + 112, 0);
namespace\__storeF64($l27 + 6952, (namespace\__loadF64($l2)));
namespace\__storeF64($l27 + 6968, (namespace\__loadF64((($l2 + 16) & 0xFFFFFFFF))));
namespace\__storeF64($l27 + 6960, (namespace\__loadF64((($l2 + 8) & 0xFFFFFFFF))));
F661::run(($l27 + 6840) & 0xFFFFFFFF, $l2, ($l27 + 6952) & 0xFFFFFFFF, ($l27 + 6952) & 0xFFFFFFFF, $l76, $l54, ($l27 + 96) & 0xFFFFFFFF, $l42, $l59, $l60);
$l30 = ($l27 + 6840) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l51)) === 0))) { goto B1046; }
$t288 = namespace\__loadI32($l0 + 1584);
$t289 = namespace\__loadI64($l0 + 1592);
$t290 = namespace\__loadI32($l27 + 6924);
F554::run(($l27 + 3688) & 0xFFFFFFFF, $t288, $t289, $t290);
namespace\__storeI32($l27 + 6736, 0);
if ((((namespace\__loadI328U($l27 + 4288)) !== 1))) { goto B1177; }
F131::run($l73);
B1177:
namespace\__storeI328($l27 + 4288, 0);
if ((((namespace\__loadI328U($l27 + 3864)) !== 1))) { goto B1184; }
F132::run($l72);
B1184:
namespace\__storeI328($l27 + 3864, 0);
if ((((namespace\__loadI64($l27 + 6232)) < 1))) { goto B1191; }
namespace\f64($l71);
B1191:
namespace\__storeI64($l70, 0);
namespace\__storeI64($l70 + 8, 0);
namespace\__storeI32($l70 + 16, 0);
namespace\__storeI32($l27 + 6216, 1098293);
namespace\__storeI32($l27 + 6924, (F134::run($l42, ($l27 + 3688) & 0xFFFFFFFF)));
B1046:
namespace\__copy($__bloodpdfEngineM, ($l27 + 3576) & 0xFFFFFFFF, $l30, 112);
if ((($l31 === 0))) { goto B1206; }
if ((!(($l33 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B1205; }
$l81 = (namespace\__loadI64($l0 + 1592));
$l30 = (namespace\__loadI32((($l2 + 84) & 0xFFFFFFFF)));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B691; }
$l43 = (namespace\__loadI32($l0 + 1584));
$l30 = ($l43 + ((($l30 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l52 = (namespace\__loadI328U($l30 + 2732));
if ((($l52 > 1))) { goto B1218; }
namespace\__storeI32($l27 + 3568, (namespace\__loadI32($l30 + 2760)));
namespace\__storeI64($l27 + 3560, (namespace\__loadI64($l30 + 2752)));
$l52 = (namespace\__loadI328U($l30 + 2764));
$l34 = 2765;
goto B1217;
B1218:
namespace\__storeI32($l27 + 3568, (namespace\__loadI32($l30 + 2728)));
namespace\__storeI64($l27 + 3560, (namespace\__loadI64($l30 + 2720)));
$l34 = 2733;
B1217:
$l30 = ($l30 + $l34) & 0xFFFFFFFF;
namespace\__storeI328($l27 + 3558, (namespace\__loadI328U($l30 + 2)));
namespace\__storeI3216($l27 + 3556, (namespace\__loadI3216U($l30)));
if (((($l52 & 255) < 2))) { goto B1206; }
$t314 = namespace\__loadI32($l27 + 3660);
F554::run(($l27 + 400) & 0xFFFFFFFF, $l43, $l81, $t314);
namespace\__storeI32($l69 + 8, (namespace\__loadI32($l27 + 3568)));
namespace\__storeI64($l69, (namespace\__loadI64($l27 + 3560)));
namespace\__storeI3216($l68, (namespace\__loadI3216U($l27 + 3556)));
namespace\__storeI328($l68 + 2, (namespace\__loadI328U($l27 + 3558)));
namespace\__storeI328($l27 + 3132, $l52);
namespace\__storeI32($l27 + 3660, (F134::run($l42, ($l27 + 400) & 0xFFFFFFFF)));
B1206:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l32 = ($l32 + 120) & 0xFFFFFFFF;
$l51 = ($l51 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 112) & 0xFFFFFFFF;
namespace\f439(($l27 + 7216) & 0xFFFFFFFF, ($l27 + 3576) & 0xFFFFFFFF);
continue 1;
B1205:
break;
}
break;
}
break;
}
namespace\f48(986058568, 489);
namespace\__trap();
B691:
namespace\f48(986058568, 484);
namespace\__trap();
B690:
namespace\f48(986058568, 358);
namespace\__trap();
B689:
namespace\f48(986058568, 331);
namespace\__trap();
B688:
namespace\f48(986058568, 263);
namespace\__trap();
B687:
namespace\f48(986058568, 257);
namespace\__trap();
B686:
namespace\f48(986058568, 210);
namespace\__trap();
B61:
$__bloodpdfEngineG0 = ($l27 + 12048) & 0xFFFFFFFF;
}
}
