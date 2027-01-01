<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F386 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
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
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l19 = ($__bloodpdfEngineG0 - 12672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
namespace\__fill($__bloodpdfEngineM, ($l19 + 2648) & 0xFFFFFFFF, 0, 1744);
$t0 = namespace\__loadI32($l7);
$l20 = (namespace\__loadI64($l7 + 8));
$l21 = (($l20 === 0)) ? 1299392 : $t0;
$l22 = ($l0 + 176) & 0xFFFFFFFF;
$l23 = ($l0 + 152) & 0xFFFFFFFF;
$l24 = ($l0 + 128) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l17));
$l26 = (namespace\__loadI64($l17 + 8));
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 !== $l27))) { goto B61; }
$l27 = $l26;
goto B58;
B61:
namespace\__copy($__bloodpdfEngineM, ($l19 + 192) & 0xFFFFFFFF, $l25, 104);
F310::run(($l19 + 192) & 0xFFFFFFFF);
namespace\f75(($l19 + 72) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$l28 = (namespace\__loadI64($l19 + 80));
$l29 = (namespace\__loadI32($l19 + 72));
namespace\__copy($__bloodpdfEngineM, $l29, ($l19 + 192) & 0xFFFFFFFF, 104);
$l30 = (F443::run($l29, 1, $l4, $l21, $l20, 0));
namespace\f154($l29, 1, $l28);
$l25 = ($l25 + 136) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
if (((($l30 & 1) === 0))) { continue 1; }
break;
}
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
B58:
namespace\__copy($__bloodpdfEngineM, ($l19 + 88) & 0xFFFFFFFF, $l1, 104);
$l29 = 1;
if (((F444::run(($l9 + 168) & 0xFFFFFFFF)) & 1)) { goto B88; }
$t11 = F444::run(($l9 + 192) & 0xFFFFFFFF);
$l29 = ((int)((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) | $t11;
B88:
$t12 = namespace\__loadI32($l14 + 3024);
$t13 = namespace\__loadI64($l14 + 3032);
$l27 = (F445::run($t12, $t13));
$l25 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, 0, 3280);
$t15 = namespace\__loadI64($l4 + 264);
$l30 = (namespace\__loadI32($l19 + 172));
if ((!(($l30 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B101; }
$l25 = (namespace\__loadI328U((((((namespace\__loadI32($l4 + 256)) + ((($l30 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
B101:
$t20 = namespace\__loadI32($l19 + 180);
F446::run(($l19 + 4440) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l25, $t20);
namespace\__copy($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, ($l19 + 4440) & 0xFFFFFFFF, 3280);
namespace\__storeI64($l19 + 12608, $l27);
$l6 = ($l19 + 10056) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 10056)) !== 1))) { goto B116; }
F447::run($l6);
B116:
namespace\__copy($__bloodpdfEngineM, $l6, $l15, 640);
$t23 = namespace\__loadI32($l19 + 12464);
$t24 = namespace\__loadI64($l19 + 12472);
$t25 = namespace\__loadI64($l19 + 12480);
F307::run($t23, $t24, $t25);
namespace\__storeI64($l19 + 12480, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l19 + 12472, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l19 + 12464, (namespace\__loadI64($l17)));
$l28 = (namespace\__loadI64($l16 + 8));
if ((($l28 === 0))) { goto B134; }
namespace\f78(($l19 + 48) & 0xFFFFFFFF, 0, 0, 0, 232, $l28, 0, 2089719357);
namespace\__storeI64($l19 + 9376, 0);
namespace\__storeI32($l19 + 9372, 0);
namespace\__storeI64($l19 + 9384, (namespace\__loadI64($l19 + 64)));
namespace\__storeI6432($l19 + 9368, (namespace\__loadI64($l19 + 48)));
$l26 = (namespace\__loadI64($l16 + 16));
$l27 = $l28;
$l4 = (namespace\__loadI32($l16));
$l25 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B152; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 9144) & 0xFFFFFFFF, $l25, 224);
if ((($l26 !== 0))) { goto B158; }
F448::run(($l19 + 9144) & 0xFFFFFFFF);
B158:
$l17 = (namespace\f255(($l19 + 9368) & 0xFFFFFFFF, 232, 2089719357));
namespace\__storeI328($l17, 1);
namespace\__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 9144) & 0xFFFFFFFF, 224);
$t38 = namespace\__loadI64($l19 + 9376);
namespace\__storeI64($l19 + 9376, (\is_int($v64 = $t38 + 1) ? $v64 : namespace\__add64($t38, 1)));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 224) & 0xFFFFFFFF;
continue 1;
}
B152:
$l27 = (namespace\__loadI64(0 + 1299160));
$l20 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l27 & -4294967296));
F306::run($l4, ($l4) ? ((($l26 === 0)) ? $l28 : 0) : $l28, $l26);
namespace\__storeI6432(0 + 1299160, $l27);
$t40 = namespace\__loadI32($l19 + 12416);
$t41 = namespace\__loadI64($l19 + 12424);
$t42 = namespace\__loadI64($l19 + 12432);
F449::run($t40, $t41, $t42);
namespace\__storeI64($l19 + 12432, (namespace\__loadI64($l19 + 9384)));
namespace\__storeI64($l19 + 12424, (namespace\__loadI64($l19 + 9376)));
namespace\__storeI64($l19 + 12416, (namespace\__loadI64($l19 + 9368)));
goto B133;
B134:
$t46 = namespace\__loadI32($l16);
$t47 = namespace\__loadI64($l16 + 8);
$t48 = namespace\__loadI64($l16 + 16);
F306::run($t46, $t47, $t48);
B133:
F450::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF);
namespace\__storeI328($l19 + 12668, 1);
namespace\__storeI328($l19 + 12669, (namespace\__loadI328U($l9 + 277)));
$l25 = 1;
if (($l29 & 1)) { goto B202; }
$t51 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
$l25 = (F443::run($l2, $l3, ($l19 + 10696) & 0xFFFFFFFF, (($l27 === 0)) ? 1299392 : $t51, $l27, 0));
B202:
$l30 = ($l19 + 12464) & 0xFFFFFFFF;
namespace\__storeI328($l19 + 12670, $l25 & 1);
$t54 = namespace\__loadI64($l19 + 128);
$l27 = (\is_int($v64 = $t54 + 1) ? $v64 : namespace\__add64($t54, 1));
$l25 = ((namespace\__loadI32($l19 + 120)) + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 120) & 0xFFFFFFFF;
$l29 = (namespace\__loadI32($l19 + 10960));
$l4 = (namespace\__loadI32($l19 + 10952));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if ((($l27 === 0))) { goto B225; }
$l17 = (namespace\__loadI32($l25));
if ((($l17 >= $l29))) { goto B224; }
$l25 = ($l25 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l4 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) !== 2))) { continue 1; }
break;
}
namespace\__storeI32($l19 + 12640, 1);
B225:
$t63 = namespace\__loadI64($l19 + 11672);
$l25 = (namespace\__loadI32($l19 + 176));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B243; }
$l25 = ((namespace\__loadI32($l19 + 11664)) + ((($l25 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = (namespace\__loadF64($l25 + 24));
$l32 = (namespace\__loadF64($l25 + 64));
$l33 = (namespace\__loadF64($l25 + 32));
$l34 = (namespace\__loadF64($l25));
$l35 = (F451::run(($l19 + 9392) & 0xFFFFFFFF));
$l5 = ($l19 + 10696) & 0xFFFFFFFF;
F452::run(($l19 + 88) & 0xFFFFFFFF, $l5, 0);
$l36 = (($l34 < ($l35 * (0.5)))) ? $l34 : (0.0);
$l1 = ($l19 + 11536) & 0xFFFFFFFF;
$t72 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
if (((F453::run(($l19 + 88) & 0xFFFFFFFF, $l5, $l1, (($l27 === 0)) ? 1299392 : $t72, $l27)) & 1)) { goto B266; }
if (((namespace\__loadI3216U($l19 + 188)) & 65535)) { goto B266; }
$t78 = namespace\__loadI64($l19 + 10960);
$l25 = (namespace\__loadI32($l19 + 172));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B264; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l19 + 10952)) + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B265; }
B266:
namespace\__zero24($l19 + 9120);
namespace\__storeI64($l19 + 9096, 0);
namespace\__storeI64($l19 + 9104, 0);
namespace\__storeI64($l19 + 9112, 0);
$l26 = (namespace\__loadI64($l19 + 136));
$l28 = (namespace\__loadI64($l19 + 128));
$l27 = $l28;
$l17 = (namespace\__loadI32($l19 + 120));
$l25 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B301; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8848) & 0xFFFFFFFF, $l25, 104);
if ((($l26 !== 0))) { goto B307; }
F310::run(($l19 + 8848) & 0xFFFFFFFF);
B307:
namespace\f454(((namespace\__loadI328U($l19 + 8951)) & 16) ? (($l19 + 9120) & 0xFFFFFFFF) : (($l19 + 9096) & 0xFFFFFFFF), ($l19 + 8848) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B301:
$l20 = (namespace\__loadI64(0 + 1299160));
$l27 = $l20 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l20 & -4294967296));
$l27 = 0;
namespace\f154($l17, ($l17) ? ((($l26 === 0)) ? $l28 : 0) : $l28, $l26);
namespace\__storeI6432(0 + 1299160, $l20);
namespace\__storeI64($l16, (namespace\__loadI64($l19 + 9096)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l19 + 9104)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l19 + 9112)));
namespace\f154(0, 0, 0);
$t94 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l36 + $t94);
namespace\__copy($__bloodpdfEngineM, ($l19 + 4440) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l19 + 88) & 0xFFFFFFFF, 0, 104);
F455::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 4440) & 0xFFFFFFFF, $l31, $l2, $l3, $l11, $l12, $l13);
$l37 = (namespace\__loadI64($l19 + 9136));
$l28 = (namespace\__loadI64($l19 + 9128));
$l17 = (namespace\__loadI32($l19 + 9120));
$l25 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 !== $l27))) { goto B349; }
$l27 = $l28;
goto B348;
B349:
namespace\__copy($__bloodpdfEngineM, ($l19 + 8992) & 0xFFFFFFFF, $l25, 104);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
if ((((namespace\__loadI328U($l19 + 12663)) !== 1))) { goto B347; }
$t101 = namespace\__loadI32($l19 + 9024);
$t102 = namespace\__loadI64($l19 + 9032);
$t103 = namespace\__loadI64($l19 + 9040);
namespace\f456($t101, $t102, $t103);
B348:
$l26 = (namespace\__loadI64(0 + 1299160));
$l20 = $l26 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l26 & -4294967296));
if ((($l17 === 0))) { goto B369; }
if ((($l37 === 0))) { goto B369; }
$l26 = (\is_int($v64 = $l28 - $l27) ? $v64 : namespace\__sub64($l28, $l27));
$l25 = (int)((($l28 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)));
$l28 = 0;
$l26 = ($l25) ? 0 : $l26;
$l25 = ((((namespace\__mul32((($l27 & 0xFFFFFFFF)), 104)) + $l17) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === 0))) { goto B369; }
$t108 = namespace\__loadI32($l25);
$t109 = namespace\__loadI64($l25 + 8);
$t110 = namespace\__loadI64($l25 + 16);
namespace\f456($t108, $t109, $t110);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B369:
namespace\f154($l17, $l28, $l37);
namespace\__storeI6432(0 + 1299160, $l20);
goto B222;
B347:
F455::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8992) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B265:
$l38 = ((int)(($l33 == (0.0)))) & ((int)(($l32 == (0.0))));
$t111 = F457::run(($l19 + 9392) & 0xFFFFFFFF);
F458::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, 0, $l36 + $t111);
$t112 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
F459::run(($l19 + 4440) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, $l1, (($l27 === 0)) ? 1299392 : $t112, $l27);
$l39 = (namespace\__loadF64($l19 + 4448));
$l20 = (namespace\__loadI64($l19 + 136));
$l40 = (namespace\__loadI32($l19 + 120));
$l28 = (namespace\__loadI64($l19 + 128));
namespace\f154(0, 0, 0);
namespace\__zero24($l16);
F460::run(($l19 + 8848) & 0xFFFFFFFF, (($l28 === 0)) ? 1299392 : $l40, $l28, ($l19 + 9392) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l19 + 8992) & 0xFFFFFFFF, 0, 48);
$l41 = (namespace\__loadI32($l19 + 8968));
$l42 = (namespace\__loadI64($l19 + 8976));
$l43 = (($l42 === 0)) ? 1299392 : $l41;
$t120 = namespace\__loadI32($l19 + 8944);
$l44 = (namespace\__loadI64($l19 + 8952));
$l45 = (($l44 === 0)) ? 1299392 : $t120;
$l21 = (namespace\__loadI32($l19 + 8920));
$l46 = (namespace\__loadI64($l19 + 8928));
$l47 = (($l46 === 0)) ? 1299392 : $l21;
$t124 = namespace\__loadI32($l19 + 8896);
$l48 = (namespace\__loadI64($l19 + 8904));
$l49 = (($l48 === 0)) ? 1299392 : $t124;
$t126 = namespace\__loadI32($l19 + 8872);
$l50 = (namespace\__loadI64($l19 + 8880));
$l51 = (($l50 === 0)) ? 1299392 : $t126;
$t128 = namespace\__loadI32($l19 + 8848);
$l52 = (namespace\__loadI64($l19 + 8856));
$l53 = (($l52 === 0)) ? 1299392 : $t128;
$l32 = $l32 + ($l33 + $l36);
$l26 = 0;
$l54 = 0;
goto B223;
B264:
namespace\f48(1044859678, 184);
namespace\__trap();
B243:
namespace\f48(1044859678, 125);
namespace\__trap();
B224:
namespace\f48(1044859678, 104);
namespace\__trap();
B223:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l37 = ((($l46 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l26 : $l46;
$l7 = $l54 ^ 1;
$l17 = ($l26 & 0xFFFFFFFF);
$l25 = ($l40 + ((($l17 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 !== $l27))) { goto B480; }
$l26 = $l28;
goto B479;
B480:
namespace\__copy($__bloodpdfEngineM, ($l19 + 8744) & 0xFFFFFFFF, $l25, 104);
if ((($l20 !== 0))) { goto B487; }
F310::run(($l19 + 8744) & 0xFFFFFFFF);
B487:
$l26 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
if ((((namespace\__loadI328U($l19 + 12663)) !== 1))) { goto B478; }
$t134 = namespace\__loadI32($l19 + 8776);
$t135 = namespace\__loadI64($l19 + 8784);
$t136 = namespace\__loadI64($l19 + 8792);
namespace\f456($t134, $t135, $t136);
B479:
F461::run(($l19 + 8848) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64(0 + 1299160));
$l37 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l37 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1)))) | ($l27 & -4294967296));
if ((($l40 === 0))) { goto B474; }
if ((($l20 === 0))) { goto B474; }
$l27 = (\is_int($v64 = $l28 - $l26) ? $v64 : namespace\__sub64($l28, $l26));
$l25 = (int)((($l28 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)));
$l28 = 0;
$l27 = ($l25) ? 0 : $l27;
$l25 = ((((namespace\__mul32((($l26 & 0xFFFFFFFF)), 104)) + $l40) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B474; }
$t141 = namespace\__loadI32($l25);
$t142 = namespace\__loadI64($l25 + 8);
$t143 = namespace\__loadI64($l25 + 16);
namespace\f456($t141, $t142, $t143);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B478:
$t144 = namespace\__loadI64($l19 + 10960);
$l29 = (namespace\__loadI32($l19 + 8828));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t144 ^ \PHP_INT_MIN)))) { goto B473; }
if ((($l37 === $l27))) { goto B472; }
$l4 = (namespace\__loadI328U((($l21 + $l17) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U($l19 + 8847));
$l29 = ((namespace\__loadI32($l19 + 10952)) + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l29 + 3036)) & 6) === 2))) { goto B469; }
$l16 = (namespace\__loadI328U($l29 + 3088));
$l34 = (namespace\__loadF64($l19 + 8752));
$l29 = (namespace\__loadI328U($l29 + 3087));
if (((($l29 & 255) === 0))) { goto B475; }
$l35 = (namespace\__loadF64($l19 + 8768));
$t158 = namespace\__loadI32($l19 + 12616);
if (((($l7 & ((int)(($t158 === 0)))) !== 1))) { goto B555; }
if (((namespace\__loadI328U($l19 + 12662)) & 1)) { goto B554; }
B555:
F462::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, $l31, $l29, $l16, $l34, $l35, $l4, $l39, 0, ($l19 + 8992) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l25 = ($l25 + 104) & 0xFFFFFFFF;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l27 = $l26;
continue 1;
B554:
break;
}
$l33 = $l34 - $l39;
if ((($l38 === 0))) { goto B573; }
$l33 = (F463::run($l36, $l33));
goto B572;
B573:
$l33 = $l32 + $l33;
B572:
$t164 = namespace\f464(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l33 <= $t164))) === 0))) { goto B582; }
$t166 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l33 + $t166);
B582:
F462::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, $l31, $l29, $l16, $l34, $l35, $l4, $l34, 0, ($l19 + 8992) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l54 = 1;
continue 1;
B475:
if (((F465::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8992) & 0xFFFFFFFF, $l16, $l34, $l4)) & 1)) { goto B471; }
$l35 = $l34 - $l39;
$l25 = (namespace\__loadI328U($l19 + 12662));
$t170 = namespace\__loadI32($l19 + 12616);
if (((($l7 & ((int)(($t170 === 0)))) !== 1))) { goto B601; }
if (($l25 & 1)) { goto B600; }
B601:
if (($l25 & 1)) { goto B470; }
if (((F466::run($l4)) & 1)) { goto B470; }
$t176 = namespace\f464(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l35 > ($t176 + (0.02))))) === 0))) { goto B599; }
F467::run(($l19 + 9392) & 0xFFFFFFFF);
goto B470;
B600:
if ((($l38 === 0))) { goto B620; }
$l35 = (F463::run($l36, $l35));
goto B619;
B620:
$l35 = $l32 + $l35;
B619:
$t180 = namespace\f464(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l35 <= $t180))) === 0))) { goto B471; }
$t182 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l35 + $t182);
goto B471;
B599:
if (((((int)(($l35 > (0.0)))) === 0))) { goto B636; }
$t184 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l35 + $t184);
goto B470;
B636:
if (((((int)(($l35 < (0.0)))) === 0))) { goto B470; }
$l39 = (namespace\__loadF64($l19 + 12536));
$l35 = $l35 + $l39;
if ((($l39 < (0.0)))) { goto B648; }
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B651; }
if ((($l35 != (0.0)))) { goto B648; }
B651:
$l35 = 0.0;
B648:
namespace\__storeF64($l19 + 12536, $l35);
goto B470;
B474:
namespace\f154($l40, $l28, $l20);
namespace\__storeI6432(0 + 1299160, $l37);
goto B222;
B473:
namespace\f48(1044859678, 301);
namespace\__trap();
B472:
namespace\f48(1044859678, 316);
namespace\__trap();
B471:
$l54 = 1;
B470:
$t190 = namespace\__loadF64($l19 + 8768);
$l39 = $l34 + $t190;
B469:
if (((namespace\__loadI328U($l19 + 12662)))) { goto B678; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B677; }
if ((((namespace\__loadI328U((($l41 + $l17) & 0xFFFFFFFF))) !== 1))) { goto B678; }
if (((F466::run($l4)) & 1)) { goto B678; }
$l34 = (F468::run($l27, $l28, $l53, $l52, $l51, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42));
if (((((int)(($l34 > (0.0)))) === 0))) { goto B678; }
$t200 = namespace\f464(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l34 > ($t200 + (0.02))))) === 0))) { goto B678; }
$t202 = F451::run(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l34 <= ($t202 + (0.02))))) === 0))) { goto B678; }
F467::run(($l19 + 9392) & 0xFFFFFFFF);
B678:
F455::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, ($l15 & 16) ? (0.0) : $l31, $l2, $l3, $l11, $l12, $l13);
$t204 = namespace\__loadI6432U($l19 + 12616);
F469::run(($l19 + 9392) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t204);
continue 1;
B677:
break;
}
namespace\f48(1044859678, 579);
namespace\__trap();
B222:
$l21 = ($l19 + 12008) & 0xFFFFFFFF;
F470::run(($l19 + 9392) & 0xFFFFFFFF);
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l19 + 12448)) === 0))) { goto B715; }
if (((namespace\__loadI328U($l19 + 12663)) & 1)) { goto B715; }
if ((($l25 > 999))) { goto B715; }
$l25 = ($l25 + 1) & 0xFFFFFFFF;
F467::run(($l19 + 9392) & 0xFFFFFFFF);
continue 1;
}
B715:
$l27 = (namespace\__loadI64($l19 + 12040));
$l26 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B736; }
$l7 = ($l19 + 12032) & 0xFFFFFFFF;
if (((($l27 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B743; }
$t213 = namespace\__loadI328U($l19 + 12668);
$t214 = namespace\__loadI64($l19 + 12584);
if (((((($t213 ^ 1) | ((int)(!(($l26 ^ \PHP_INT_MIN) < ($t214 ^ \PHP_INT_MIN))))) & 1) === 0))) { goto B743; }
$l25 = ((namespace\__loadI32($l19 + 12032)) + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l25 + 600) & 0xFFFFFFFF))) !== 0))) { goto B743; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B735; }
if ((((namespace\__loadI64((($l25 + 744) & 0xFFFFFFFF))) !== 0))) { goto B743; }
if (((namespace\__loadI328U((($l25 + 916) & 0xFFFFFFFF))))) { goto B743; }
F471::run(($l19 + 4440) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l19 + 4440)))) { goto B765; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 7824) & 0xFFFFFFFF, ($l19 + 4448) & 0xFFFFFFFF, 920);
goto B764;
B765:
F472::run(($l19 + 7824) & 0xFFFFFFFF, $l8, $l9);
B764:
F473::run(($l19 + 7824) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l19 + 12040));
B743:
namespace\__storeI32($l19 + 12640, 0);
F469::run(($l19 + 9392) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l27);
$l25 = ($l19 + 11712) & 0xFFFFFFFF;
F340::run($l25);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 168);
$t227 = namespace\__loadI32($l19 + 12056);
$t228 = namespace\__loadI64($l19 + 12064);
$t229 = namespace\__loadI64($l19 + 12072);
F474::run($t227, $t228, $t229);
namespace\__zero24($l19 + 12056);
$l25 = ($l19 + 12080) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12096)) < 1))) { goto B791; }
namespace\f64($l25);
B791:
namespace\__zero24($l25);
$t232 = namespace\__loadI32($l19 + 12104);
$t233 = namespace\__loadI64($l19 + 12112);
$t234 = namespace\__loadI64($l19 + 12120);
F475::run($t232, $t233, $t234);
namespace\__zero24($l19 + 12104);
$t235 = namespace\__loadI32($l19 + 12248);
$t236 = namespace\__loadI64($l19 + 12256);
$t237 = namespace\__loadI64($l19 + 12264);
F476::run($t235, $t236, $t237);
namespace\__zero24($l19 + 12248);
if ((((namespace\__loadI328U($l19 + 10056)) !== 1))) { goto B814; }
F447::run($l6);
B814:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 640);
$t240 = namespace\__loadI32($l19 + 12272);
$t241 = namespace\__loadI64($l19 + 12280);
$t242 = namespace\__loadI64($l19 + 12288);
F477::run($t240, $t241, $t242);
namespace\__zero24($l19 + 12272);
$t243 = namespace\__loadI32($l19 + 12296);
$t244 = namespace\__loadI64($l19 + 12304);
$t245 = namespace\__loadI64($l19 + 12312);
F478::run($t243, $t244, $t245);
namespace\__zero24($l19 + 12296);
$t246 = namespace\__loadI32($l19 + 12320);
$t247 = namespace\__loadI64($l19 + 12328);
$t248 = namespace\__loadI64($l19 + 12336);
F479::run($t246, $t247, $t248);
namespace\__zero24($l19 + 12320);
$t249 = namespace\__loadI32($l19 + 12344);
$t250 = namespace\__loadI64($l19 + 12352);
$t251 = namespace\__loadI64($l19 + 12360);
F480::run($t249, $t250, $t251);
namespace\__zero24($l19 + 12344);
$l25 = ($l19 + 12368) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12384)) === 0))) { goto B850; }
namespace\f85((namespace\__loadI6432U($l19 + 12368)));
B850:
$l17 = ($l19 + 12440) & 0xFFFFFFFF;
namespace\__zero24($l25);
$t255 = namespace\__loadI32($l19 + 12392);
$t256 = namespace\__loadI64($l19 + 12400);
$t257 = namespace\__loadI64($l19 + 12408);
F481::run($t255, $t256, $t257);
namespace\__zero24($l19 + 12392);
$t258 = namespace\__loadI32($l19 + 12416);
$t259 = namespace\__loadI64($l19 + 12424);
$t260 = namespace\__loadI64($l19 + 12432);
F449::run($t258, $t259, $t260);
namespace\__zero24($l19 + 12416);
if ((((namespace\__loadI64($l19 + 12456)) === 0))) { goto B875; }
namespace\f85((namespace\__loadI6432U($l19 + 12440)));
B875:
$l27 = 0;
namespace\__zero24($l17);
$l25 = ($l19 + 12512) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12528)) === 0))) { goto B887; }
namespace\f85((namespace\__loadI6432U($l19 + 12512)));
B887:
namespace\__zero24($l25);
$l25 = 0;
$l26 = 0;
$l3 = (namespace\__loadI64($l19 + 12040));
if ((($l3 === 0))) { goto B899; }
namespace\f78(($l19 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, $l3, 0, 2089719357);
$l27 = (namespace\__loadI64($l19 + 12040));
$l25 = (namespace\__loadI32($l19 + 24));
$l26 = (namespace\__loadI64($l19 + 40));
B899:
namespace\__store24($l19 + 7800, $l26, 0, $l25);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B916; }
$l25 = (namespace\f74(($l19 + 7800) & 0xFFFFFFFF, 24, 2089719357));
namespace\__zero24($l25);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
continue 1;
}
B916:
$l4 = ($l19 + 7728) & 0xFFFFFFFF;
$l29 = ($l19 + 11880) & 0xFFFFFFFF;
$l6 = ($l19 + 12128) & 0xFFFFFFFF;
$l15 = ($l19 + 12176) & 0xFFFFFFFF;
$l27 = 0;
$l25 = 0;
$l16 = (namespace\__loadI32($l19 + 7800));
$l3 = (namespace\__loadI64($l19 + 7808));
$l26 = (namespace\__loadI64($l19 + 12184));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l27))) { goto B942; }
$t278 = namespace\__loadI64($l19 + 12184);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t278 ^ \PHP_INT_MIN)))) { goto B734; }
$l17 = ((namespace\__loadI32($l19 + 12176)) + $l25) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32((($l17 + 60) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B950; }
$t283 = namespace\__loadI32($l19 + 12128);
$l28 = (namespace\__loadI64($l19 + 12136));
F482::run(($l19 + 7720) & 0xFFFFFFFF, $l17, $l29, (($l28 === 0)) ? 1299392 : $t283, $l28);
if ((((namespace\__loadI328U($l19 + 7720)) === 0))) { goto B950; }
$t287 = namespace\f74(($l16 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 72, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t287, $l4, 72);
B950:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l25 = ($l25 + 64) & 0xFFFFFFFF;
continue 1;
}
B942:
$t288 = namespace\__loadI32($l19 + 12176);
$t289 = namespace\__loadI64($l19 + 12184);
$t290 = namespace\__loadI64($l19 + 12192);
F329::run($t288, $t289, $t290);
namespace\__zero24($l15);
namespace\__fill($__bloodpdfEngineM, ($l19 + 4440) & 0xFFFFFFFF, 0, 128);
if ((((namespace\__loadI64($l19 + 12136)) === 0))) { goto B980; }
F397::run(($l19 + 4416) & 0xFFFFFFFF, $l29);
$l3 = (namespace\__loadI64($l19 + 4432));
$l28 = (namespace\__loadI64($l19 + 4424));
$l27 = $l28;
$l2 = (namespace\__loadI32($l19 + 4416));
$l25 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B993; }
$t297 = namespace\__loadI64($l19 + 12136);
$l17 = (namespace\__loadI32((($l25 + 24) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($t297 ^ \PHP_INT_MIN)))) { goto B998; }
$l26 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l19 + 4408, $l26);
namespace\__storeI64($l19 + 4400, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l19 + 4392, (namespace\__loadI64($l25)));
if ((($l26 > 0))) { goto B1012; }
if ((($l26 !== -5764607523034234880))) { goto B1011; }
B1012:
namespace\f73(($l19 + 4392) & 0xFFFFFFFF);
B1011:
$l17 = ((namespace\__loadI32((((((namespace\__loadI32($l19 + 12128)) + (($l17 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l17 === 0))) { goto B733; }
$t308 = namespace\__loadI32($l19 + 4392);
$t309 = namespace\__loadI32($l19 + 4396);
$t310 = namespace\__loadI64($l19 + 4400);
$t311 = namespace\__loadI64($l19 + 4408);
F363::run(($l19 + 4440) & 0xFFFFFFFF, $t308, $t309, $t310, $t311, $l17);
B998:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 32) & 0xFFFFFFFF;
continue 1;
}
B993:
F398::run($l2, $l28, $l3);
if ((((namespace\__loadI64($l19 + 12144)) === 0))) { goto B731; }
goto B732;
B980:
if (((((int)(((namespace\__loadI64($l19 + 12144)) === 0))) === 0))) { goto B732; }
goto B731;
B736:
namespace\f45(1044859678, 684);
namespace\__trap();
B735:
namespace\f48(1044859678, 716);
namespace\__trap();
B734:
namespace\f48(1044859678, 776);
namespace\__trap();
B733:
namespace\f45(1044859678, 830);
namespace\__trap();
B732:
namespace\f85((namespace\__loadI6432U($l19 + 12128)));
B731:
namespace\__zero24($l6);
$l27 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l26 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l3 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l19 + 4200, (namespace\__loadI64($l19 + 7800)));
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 7808)));
namespace\__storeI64($l19 + 4216, (namespace\__loadI64($l19 + 7816)));
namespace\__storeI64($l19 + 4176, $l27);
namespace\__storeI64($l19 + 4184, $l26);
namespace\__storeI64($l19 + 4192, $l3);
$l27 = (namespace\__loadI64($l19 + 12592));
namespace\__storeI64($l19 + 4240, (namespace\__loadI64($l19 + 12168)));
namespace\__storeI64($l19 + 4232, (namespace\__loadI64($l19 + 12160)));
namespace\__storeI64($l19 + 4224, (namespace\__loadI64($l19 + 12152)));
namespace\__storeI64($l19 + 12168, 0);
namespace\__storeI64($l19 + 12160, 0);
namespace\__storeI64($l19 + 12152, 0);
namespace\__storeI32($l19 + 4384, (namespace\__loadI32($l19 + 12656)));
$l26 = (namespace\__loadI64($l19 + 12632));
$l54 = ((($l19 + 2648) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l54, $l5, 312);
namespace\__fill($__bloodpdfEngineM, $l5, 0, 312);
$l38 = ($l19 + 3872) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l38, $l1, 176);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 176);
$l7 = ($l19 + 3624) & 0xFFFFFFFF;
$l25 = ($l19 + 11288) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l7, $l25, 248);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 248);
$l3 = (namespace\__loadI64($l21));
namespace\__storeI64($l21, 0);
$l28 = (namespace\__loadI64($l21 + 8));
namespace\__storeI64($l21 + 8, 0);
$l20 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l21 + 16, 0);
namespace\__storeI64($l19 + 4264, $l20);
namespace\__storeI64($l19 + 4256, $l28);
namespace\__storeI64($l19 + 4248, $l3);
$l3 = (namespace\__loadI64($l19 + 12224));
namespace\__storeI64($l19 + 12224, 0);
namespace\__storeI64($l19 + 4272, $l3);
$l3 = (namespace\__loadI64($l19 + 12232));
namespace\__storeI64($l19 + 12232, 0);
namespace\__storeI64($l19 + 4280, $l3);
$l3 = (namespace\__loadI64($l19 + 12240));
namespace\__storeI64($l19 + 12240, 0);
namespace\__storeI64($l19 + 4288, $l3);
namespace\__copy($__bloodpdfEngineM, ($l19 + 2648) & 0xFFFFFFFF, ($l19 + 9392) & 0xFFFFFFFF, 664);
namespace\__fill($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, 0, 664);
$l3 = (namespace\__loadI64($l30));
namespace\__storeI64($l30, 0);
$l28 = (namespace\__loadI64($l30 + 8));
namespace\__storeI64($l30 + 8, 0);
$l20 = (namespace\__loadI64($l30 + 16));
namespace\__storeI64($l30 + 16, 0);
namespace\__storeI64($l19 + 4312, (namespace\__loadI64($l19 + 12216)));
namespace\__storeI64($l19 + 4304, (namespace\__loadI64($l19 + 12208)));
namespace\__storeI64($l19 + 4296, (namespace\__loadI64($l19 + 12200)));
namespace\__storeI64($l19 + 12200, 0);
namespace\__storeI64($l19 + 12208, 0);
namespace\__storeI64($l19 + 12216, 0);
namespace\__storeI64($l19 + 4320, $l3);
namespace\__storeI64($l19 + 4328, $l28);
namespace\__storeI64($l19 + 4336, $l20);
$l55 = ($l19 + 4048) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l55, ($l19 + 4440) & 0xFFFFFFFF, 128);
namespace\__storeI64($l19 + 4376, $l26);
namespace\__storeI64($l19 + 4368, $l27);
namespace\__storeI64($l19 + 4360, (namespace\__loadI64($l19 + 12504)));
namespace\__storeI64($l19 + 4352, (namespace\__loadI64($l19 + 12496)));
namespace\__storeI64($l19 + 4344, (namespace\__loadI64($l19 + 12488)));
namespace\__storeI64($l19 + 12488, 0);
namespace\__storeI64($l19 + 12496, 0);
namespace\__storeI64($l19 + 12504, 0);
F483::run(($l19 + 9392) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l19 + 4368)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1170; }
F484::run(($l19 + 2648) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l19 + 2648) & 0xFFFFFFFF, 0, 1744);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1176; }
F485::run($l18);
B1176:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 200);
namespace\__storeI328($l0 + 200, 1);
goto B1169;
B1170:
$l16 = ($l19 + 4248) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 4328)) !== 0))) { goto B1187; }
F486::run(($l19 + 9392) & 0xFFFFFFFF);
F487::run($l54);
namespace\__copy($__bloodpdfEngineM, $l54, ($l19 + 9392) & 0xFFFFFFFF, 312);
F488::run(($l19 + 9392) & 0xFFFFFFFF);
F489::run($l38);
namespace\__copy($__bloodpdfEngineM, $l38, ($l19 + 9392) & 0xFFFFFFFF, 176);
F490::run(($l19 + 9392) & 0xFFFFFFFF);
F491::run($l7);
namespace\__copy($__bloodpdfEngineM, $l7, ($l19 + 9392) & 0xFFFFFFFF, 248);
$t350 = namespace\__loadI32($l19 + 4248);
$t351 = namespace\__loadI64($l19 + 4256);
$t352 = namespace\__loadI64($l19 + 4264);
F312::run($t350, $t351, $t352);
namespace\__zero24($l16);
B1187:
$l25 = ($l19 + 4176) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l19 + 4184));
$l17 = (F356::run($l12, $l13));
$t355 = namespace\__loadI32($l19 + 4344);
$l26 = (namespace\__loadI64($l19 + 4352));
$l4 = (F356::run((($l26 === 0)) ? 1299392 : $t355, $l26));
$l30 = (int)(($l4 > $l17));
$l52 = 0;
$l2 = 0;
$l26 = 0;
if ((($l27 === 0))) { goto B1222; }
F257::run(($l19 + 8) & 0xFFFFFFFF, 160, $l27, 3306154057);
$l52 = (namespace\__loadI64($l19 + 4184));
$l2 = (namespace\__loadI32($l19 + 8));
$l26 = (namespace\__loadI64($l19 + 16));
B1222:
$l56 = ($l19 + 4200) & 0xFFFFFFFF;
$l45 = ($l19 + 4224) & 0xFFFFFFFF;
$l57 = ($l19 + 4272) & 0xFFFFFFFF;
$l29 = ($l19 + 4296) & 0xFFFFFFFF;
$l51 = ($l19 + 4320) & 0xFFFFFFFF;
$l43 = ($l19 + 4344) & 0xFFFFFFFF;
$l49 = ($l30) ? $l4 : $l17;
$l30 = ($l27 & 0xFFFFFFFF);
$l53 = (namespace\__loadI32($l19 + 4176));
namespace\__storeI64($l25 + 8, 0);
$l58 = (namespace\__loadI64($l19 + 4192));
namespace\__storeI64($l25 + 16, 0);
namespace\__storeI64($l25, 0);
namespace\__store24($l19 + 2624, $l26, 0, $l2);
namespace\__storeI64($l19 + 2600, 0);
namespace\__storeI64($l19 + 2608, 0);
namespace\__storeI64($l19 + 2616, 0);
namespace\__storeI64($l19 + 2576, 0);
namespace\__storeI64($l19 + 2584, 0);
namespace\__storeI64($l19 + 2592, 0);
$l4 = ($l53 + 920) & 0xFFFFFFFF;
$l15 = ($l19 + 705) & 0xFFFFFFFF;
$l47 = ($l19 + 624) & 0xFFFFFFFF;
$l2 = ($l19 + 648) & 0xFFFFFFFF;
$l41 = (namespace\__loadI3216U($l19 + 298));
$l20 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l52))) { goto B1269; }
$l17 = ($l20 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 736) & 0xFFFFFFFF, ($l53 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF, 920);
if ((($l58 !== 0))) { goto B1274; }
F492::run(($l19 + 736) & 0xFFFFFFFF);
B1274:
namespace\__copy($__bloodpdfEngineM, ($l19 + 1656) & 0xFFFFFFFF, ($l19 + 736) & 0xFFFFFFFF, 920);
$l27 = (namespace\__loadI64($l19 + 4208));
if (((($l20 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1268; }
namespace\__storeI3216($l19 + 298, $l41);
namespace\f48(1653077028, 131);
namespace\__trap();
B1269:
namespace\__storeI3216($l19 + 298, $l41);
$t369 = namespace\__loadI32($l19 + 2576);
$t370 = namespace\__loadI64($l19 + 2584);
$t371 = namespace\__loadI64($l19 + 2592);
F398::run($t369, $t370, $t371);
$t372 = namespace\__loadI32($l19 + 2600);
$t373 = namespace\__loadI64($l19 + 2608);
$t374 = namespace\__loadI64($l19 + 2616);
F304::run($t372, $t373, $t374);
$t375 = namespace\__loadI32($l19 + 4200);
$t376 = namespace\__loadI64($l19 + 4208);
$t377 = namespace\__loadI64($l19 + 4216);
F493::run($t375, $t376, $t377);
namespace\__zero24($l56);
$t378 = namespace\__loadI32($l19 + 4248);
$t379 = namespace\__loadI64($l19 + 4256);
$t380 = namespace\__loadI64($l19 + 4264);
F312::run($t378, $t379, $t380);
namespace\__zero24($l16);
$t381 = namespace\__loadI32($l19 + 4272);
$t382 = namespace\__loadI64($l19 + 4280);
$t383 = namespace\__loadI64($l19 + 4288);
F494::run($t381, $t382, $t383);
namespace\__zero24($l57);
$t384 = namespace\__loadI32($l19 + 4296);
$t385 = namespace\__loadI64($l19 + 4304);
$t386 = namespace\__loadI64($l19 + 4312);
F330::run($t384, $t385, $t386);
namespace\__zero24($l29);
$t387 = namespace\__loadI32($l19 + 4320);
$t388 = namespace\__loadI64($l19 + 4328);
$t389 = namespace\__loadI64($l19 + 4336);
F307::run($t387, $t388, $t389);
namespace\__zero24($l51);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1332; }
F485::run($l18);
B1332:
$l27 = (namespace\__loadI64(0 + 1299160));
$l26 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l26 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1)))) | ($l27 & -4294967296));
F495::run($l53, ($l53) ? ((($l58 === 0)) ? $l52 : 0) : $l52, $l58);
namespace\__storeI6432(0 + 1299160, $l27);
$l27 = (namespace\__loadI64($l45));
namespace\__storeI64($l45, 0);
namespace\__storeI64($l23, $l27);
$l27 = (namespace\__loadI64($l45 + 8));
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l23 + 8, $l27);
$l27 = (namespace\__loadI64($l45 + 16));
namespace\__storeI64($l45 + 16, 0);
namespace\__storeI64($l23 + 16, $l27);
namespace\__copy($__bloodpdfEngineM, $l0, $l55, 128);
namespace\__fill($__bloodpdfEngineM, $l55, 0, 128);
namespace\__storeI328($l0 + 200, 0);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l43 + 16)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l43 + 8)));
namespace\__storeI64($l22, (namespace\__loadI64($l43)));
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI64($l43 + 16, 0);
namespace\__storeI64($l24, (namespace\__loadI64($l19 + 2624)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l19 + 2632)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l19 + 2640)));
F484::run(($l19 + 2648) & 0xFFFFFFFF);
goto B1169;
B1268:
$l25 = (namespace\__loadI32($l19 + 4200));
if ((((namespace\__loadI64($l19 + 4216)) !== 0))) { goto B1379; }
namespace\__store24($l19 + 9392, 0, $l27, $l25);
F496::run(($l19 + 9392) & 0xFFFFFFFF, $l27, $l27);
namespace\__storeI32($l19 + 4204, 0);
namespace\__storeI64($l19 + 4216, (namespace\__loadI64($l19 + 9408)));
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 9400)));
$l25 = (namespace\__loadI32($l19 + 9392));
namespace\__storeI32($l19 + 4200, $l25);
B1379:
$l25 = ($l25 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l25));
namespace\__storeI64($l25, 0);
$l26 = (namespace\__loadI64($l25 + 8));
namespace\__storeI64($l25 + 8, 0);
$l3 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l25 + 16, 0);
namespace\__storeI64($l19 + 728, $l3);
namespace\__storeI64($l19 + 720, $l26);
namespace\__storeI64($l19 + 712, $l27);
$l27 = (namespace\__loadI64($l19 + 4280));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1411; }
$l25 = (namespace\__loadI32($l19 + 4272));
if ((((namespace\__loadI64($l19 + 4288)) !== 0))) { goto B1418; }
namespace\__store24($l19 + 9392, 0, $l27, $l25);
F497::run(($l19 + 9392) & 0xFFFFFFFF, $l27, $l27, 3306154057);
namespace\__storeI32($l19 + 4276, 0);
namespace\__storeI64($l19 + 4288, (namespace\__loadI64($l19 + 9408)));
namespace\__storeI64($l19 + 4280, (namespace\__loadI64($l19 + 9400)));
$l25 = (namespace\__loadI32($l19 + 9392));
namespace\__storeI32($l19 + 4272, $l25);
B1418:
$l25 = ($l25 + ((($l17 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l25));
namespace\__storeI328($l25, 0);
if ((($l17 === 0))) { goto B1411; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 304) & 0xFFFFFFFF, ($l25 + 8) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l19 + 300, (namespace\__loadI3216U($l25 + 161)));
namespace\__storeI328($l19 + 302, (namespace\__loadI328U($l25 + 163)));
$l41 = (namespace\__loadI3216U($l25 + 166));
$l6 = (namespace\__loadI328U($l25 + 165));
$l17 = (namespace\__loadI328U($l25 + 164));
$l21 = (namespace\__loadI328U($l25 + 160));
$l5 = (namespace\__loadI32($l25 + 156));
$l1 = (namespace\__loadI32($l25 + 152));
$l8 = (namespace\__loadI32($l25 + 148));
$l40 = (namespace\__loadI32($l25 + 144));
$l34 = (namespace\__loadF64($l25 + 136));
$l35 = (namespace\__loadF64($l25 + 128));
goto B1410;
B1411:
$l40 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 304) & 0xFFFFFFFF, 0, 120);
$l1 = 1;
$l34 = (namespace\__loadF64($l19 + 2128));
$l35 = (namespace\__loadF64($l19 + 2120));
$l8 = 0;
$l5 = 0;
$l21 = 0;
$l17 = 1;
$l6 = 0;
B1410:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__copy($__bloodpdfEngineM, ($l19 + 552) & 0xFFFFFFFF, ($l19 + 304) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l15, (namespace\__loadI3216U($l19 + 300)));
namespace\__storeI328($l15 + 2, (namespace\__loadI328U($l19 + 302)));
namespace\__storeI328($l19 + 704, $l21);
namespace\__storeI32($l19 + 700, $l5);
namespace\__storeI32($l19 + 696, $l1);
namespace\__storeI32($l19 + 692, $l8);
namespace\__storeI32($l19 + 688, $l40);
namespace\__storeF64($l19 + 680, $l34);
namespace\__storeF64($l19 + 672, $l35);
namespace\__storeI3216($l19 + 710, $l41);
namespace\__storeI328($l19 + 709, $l6);
namespace\__storeI328($l19 + 708, $l17);
$t437 = namespace\__loadI32($l19 + 648);
$t438 = namespace\__loadI64($l19 + 656);
$t439 = namespace\__loadI64($l19 + 664);
F421::run($t437, $t438, $t439);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l19 + 728)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l19 + 720)));
namespace\__storeI64($l2, (namespace\__loadI64($l19 + 712)));
$l26 = (namespace\__loadI64($l19 + 1984));
if ((($l26 !== 0))) { goto B1512; }
if (((((F327::run($l9)) & 1) === 0))) { goto B1511; }
B1512:
$l25 = ($l20 & 0xFFFFFFFF);
F498::run($l29, 0);
$l27 = (namespace\__loadI64($l19 + 2328));
if (((((int)(($l27 === 0))) === 0))) { goto B1510; }
$l50 = 0;
namespace\__zero24($l19 + 528);
$l17 = 0;
$l21 = (namespace\__loadI32($l19 + 2600));
$l46 = (namespace\__loadI64($l19 + 2608));
$l27 = 0;
goto B1509;
B1511:
if (((($l17 & 1) === 0))) { goto B1508; }
if (((($l21 & 1) === 0))) { goto B1508; }
F498::run($l29, 0);
F499::run(($l19 + 2648) & 0xFFFFFFFF, ($l19 + 552) & 0xFFFFFFFF, $l29, $l11);
goto B1508;
B1510:
$l21 = (namespace\__loadI32($l19 + 2600));
$l46 = (namespace\__loadI64($l19 + 2608));
$t455 = namespace\__loadI32($l19 + 2320);
F500::run(($l19 + 528) & 0xFFFFFFFF, (($l46 === 0)) ? 1299392 : $l21, $l46, $t455, $l27);
$l50 = (namespace\__loadI64($l19 + 544));
$l17 = (namespace\__loadI32($l19 + 528));
$l27 = (namespace\__loadI64($l19 + 536));
B1509:
namespace\__storeI64($l19 + 520, (namespace\__loadI64($l19 + 3776)));
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l19 + 3752)));
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l19 + 3728)));
namespace\__storeI64($l19 + 496, (namespace\__loadI64($l19 + 3704)));
namespace\__storeI64($l19 + 488, (namespace\__loadI64($l19 + 3856)));
namespace\__storeI64($l19 + 480, (namespace\__loadI64($l19 + 3848)));
namespace\__storeI64($l19 + 472, (namespace\__loadI64($l19 + 3840)));
$l48 = (namespace\__loadI64($l19 + 4256));
$t467 = namespace\__loadI32($l19 + 1976);
$t468 = namespace\__loadI32($l19 + 2576);
$l3 = (namespace\__loadI64($l19 + 2584));
$l6 = (($l3 === 0)) ? 1299392 : $t468;
$t470 = namespace\__loadI32($l19 + 2344);
$l28 = (namespace\__loadI64($l19 + 2352));
$l5 = (($l28 === 0)) ? 1299392 : $t470;
$t472 = namespace\__loadI32($l19 + 2368);
$l37 = (namespace\__loadI64($l19 + 2376));
$l1 = (($l37 === 0)) ? 1299392 : $t472;
F501::run($l18, (($l26 === 0)) ? 1299392 : $t467, $l26, $l25, $l30, $l6, $l3, $l5, $l28, $l1, $l37, $l51, $l54, $l38, $l7, $l16, $l11);
$t474 = namespace\__loadF64($l19 + 2480);
$t475 = namespace\__loadF64($l19 + 2488);
$t476 = namespace\__loadF64($l19 + 2528);
$t477 = namespace\__loadF64($l19 + 2536);
$l8 = (int)(($l27 === 0));
$l26 = ($l8) ? $l46 : $l27;
$t478 = namespace\__loadI32($l19 + 2272);
$l46 = (namespace\__loadI64($l19 + 2280));
$t480 = namespace\__loadI32($l19 + 2296);
$l44 = (namespace\__loadI64($l19 + 2304));
$t482 = namespace\__loadI32($l19 + 4320);
$l59 = (namespace\__loadI64($l19 + 4328));
F502::run($l29, ($l19 + 736) & 0xFFFFFFFF, $t474, $t475, $t476, $t477, $l25, $l30, $l10, (($l26 === 0)) ? 1299392 : (($l8) ? $l21 : $l17), $l26, (($l46 === 0)) ? 1299392 : $t478, $l46, (($l44 === 0)) ? 1299392 : $t480, $l44, $l11, $l12, $l13, (($l59 === 0)) ? 1299392 : $t482, $l59, $l6, $l3, $l5, $l28, $l1, $l37, $l54, $l38, $l7, $l16);
F304::run($l17, $l27, $l50);
F503::run($l7, ($l19 + 472) & 0xFFFFFFFF);
F504::run($l16, $l48);
namespace\__zero24($l19 + 448);
F505::run($l14, ($l19 + 736) & 0xFFFFFFFF, $l25, $l30, $l49, $l11, $l29, ($l19 + 448) & 0xFFFFFFFF);
$l37 = (namespace\__loadI64($l19 + 464));
$l46 = (namespace\__loadI64($l19 + 456));
$l27 = $l46;
$l21 = (namespace\__loadI32($l19 + 448));
$l25 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1621; }
$l26 = (namespace\__loadI64((($l25 + 32) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI64((($l25 + 40) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI64((($l25 + 48) & 0xFFFFFFFF)));
$l34 = (namespace\__loadF64($l25));
$l35 = (namespace\__loadF64($l25 + 8));
$l31 = (namespace\__loadF64($l25 + 16));
$l39 = (namespace\__loadF64($l25 + 24));
$l17 = (namespace\f255($l2, 72, 3306154057));
namespace\__storeF64($l17 + 24, $l39);
namespace\__storeF64($l17 + 16, $l31);
namespace\__storeF64($l17 + 8, $l35);
namespace\__storeF64($l17, $l34);
namespace\__storeI64($l17 + 56, $l28);
namespace\__storeI64($l17 + 48, $l3);
namespace\__storeI64($l17 + 40, $l26);
namespace\__storeI32($l17 + 64, 0);
namespace\__storeI328($l17 + 32, 0);
$t496 = namespace\__loadI64($l19 + 656);
namespace\__storeI64($l19 + 656, (\is_int($v64 = $t496 + 1) ? $v64 : namespace\__add64($t496, 1)));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 64) & 0xFFFFFFFF;
continue 1;
}
B1621:
$l27 = (namespace\__loadI64(0 + 1299160));
$l26 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l26 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1)))) | ($l27 & -4294967296));
F329::run($l21, ($l21) ? ((($l37 === 0)) ? $l46 : 0) : $l46, $l37);
namespace\__storeI6432(0 + 1299160, $l27);
if ((((namespace\__loadI328U($l19 + 708)) !== 1))) { goto B1664; }
F499::run(($l19 + 2648) & 0xFFFFFFFF, ($l19 + 552) & 0xFFFFFFFF, $l29, $l11);
goto B1508;
B1664:
$l27 = (namespace\__loadI64($l29));
namespace\__storeI64($l29, 0);
$l26 = (namespace\__loadI64($l29 + 8));
namespace\__storeI64($l29 + 8, 0);
$l3 = (namespace\__loadI64($l29 + 16));
namespace\__storeI64($l29 + 16, 0);
namespace\__storeI64($l19 + 440, $l3);
namespace\__storeI64($l19 + 432, $l26);
namespace\__storeI64($l19 + 424, $l27);
F506::run($l47, ($l19 + 424) & 0xFFFFFFFF);
B1508:
$t503 = namespace\__loadI32($l19 + 2296);
$l27 = (namespace\__loadI64($l19 + 2304));
$t505 = namespace\__loadI32($l19 + 2368);
$l26 = (namespace\__loadI64($l19 + 2376));
F507::run(($l19 + 2600) & 0xFFFFFFFF, ($l19 + 2576) & 0xFFFFFFFF, (($l27 === 0)) ? 1299392 : $t503, $l27, (($l26 === 0)) ? 1299392 : $t505, $l26);
F473::run(($l19 + 1656) & 0xFFFFFFFF);
$t507 = namespace\__loadI64($l19 + 584);
$l42 = (\is_int($v64 = $l42 + $t507) ? $v64 : namespace\__add64($l42, $t507));
if (((($l42 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1694; }
namespace\__storeI3216($l19 + 298, $l41);
F418::run(($l19 + 552) & 0xFFFFFFFF);
$t509 = namespace\__loadI32($l19 + 2576);
$t510 = namespace\__loadI64($l19 + 2584);
$t511 = namespace\__loadI64($l19 + 2592);
F398::run($t509, $t510, $t511);
$t512 = namespace\__loadI32($l19 + 2600);
$t513 = namespace\__loadI64($l19 + 2608);
$t514 = namespace\__loadI64($l19 + 2616);
F304::run($t512, $t513, $t514);
$t515 = namespace\__loadI32($l19 + 2624);
$t516 = namespace\__loadI64($l19 + 2632);
$t517 = namespace\__loadI64($l19 + 2640);
F389::run($t515, $t516, $t517);
$t518 = namespace\__loadI32($l19 + 4200);
$t519 = namespace\__loadI64($l19 + 4208);
$t520 = namespace\__loadI64($l19 + 4216);
F493::run($t518, $t519, $t520);
namespace\__zero24($l56);
$t521 = namespace\__loadI32($l19 + 4224);
$t522 = namespace\__loadI64($l19 + 4232);
$t523 = namespace\__loadI64($l19 + 4240);
F390::run($t521, $t522, $t523);
namespace\__zero24($l45);
$t524 = namespace\__loadI32($l19 + 4248);
$t525 = namespace\__loadI64($l19 + 4256);
$t526 = namespace\__loadI64($l19 + 4264);
F312::run($t524, $t525, $t526);
namespace\__zero24($l16);
$t527 = namespace\__loadI32($l19 + 4272);
$t528 = namespace\__loadI64($l19 + 4280);
$t529 = namespace\__loadI64($l19 + 4288);
F494::run($t527, $t528, $t529);
namespace\__zero24($l57);
$t530 = namespace\__loadI32($l19 + 4296);
$t531 = namespace\__loadI64($l19 + 4304);
$t532 = namespace\__loadI64($l19 + 4312);
F330::run($t530, $t531, $t532);
namespace\__zero24($l29);
$t533 = namespace\__loadI32($l19 + 4320);
$t534 = namespace\__loadI64($l19 + 4328);
$t535 = namespace\__loadI64($l19 + 4336);
F307::run($t533, $t534, $t535);
namespace\__zero24($l51);
$t536 = namespace\__loadI32($l19 + 4344);
$t537 = namespace\__loadI64($l19 + 4352);
$t538 = namespace\__loadI64($l19 + 4360);
F295::run($t536, $t537, $t538);
namespace\__zero24($l43);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1762; }
F485::run($l18);
B1762:
$l26 = (namespace\__loadI64(0 + 1299160));
$l27 = $l26 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l26 & -4294967296));
if ((($l53 === 0))) { goto B1693; }
if ((($l58 === 0))) { goto B1693; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l20 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1778; }
$l52 = 0;
goto B1693;
B1778:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
F473::run($l4);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
}
B1694:
$t545 = F68::run(($l19 + 2624) & 0xFFFFFFFF, 160, 3306154057);
namespace\__copy($__bloodpdfEngineM, $t545, ($l19 + 552) & 0xFFFFFFFF, 160);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
B1693:
break;
}
F495::run($l53, $l52, $l58);
namespace\__storeI6432(0 + 1299160, $l27);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 200);
namespace\__storeI328($l0 + 200, 1);
F484::run(($l19 + 2648) & 0xFFFFFFFF);
B1169:
$__bloodpdfEngineG0 = ($l19 + 12672) & 0xFFFFFFFF;
}
}
