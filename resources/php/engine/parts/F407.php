<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F407 {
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
$l38 = 0.0;
$l39 = 0;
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
$l21 = (($l20 === 0)) ? 1299072 : $t0;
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
F331::run(($l19 + 192) & 0xFFFFFFFF);
namespace\f75(($l19 + 72) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$l28 = (namespace\__loadI64($l19 + 80));
$l29 = (namespace\__loadI32($l19 + 72));
namespace\__copy($__bloodpdfEngineM, $l29, ($l19 + 192) & 0xFFFFFFFF, 104);
$l30 = (F463::run($l29, 1, $l4, $l21, $l20, 0));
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
if (((F464::run(($l9 + 168) & 0xFFFFFFFF)) & 1)) { goto B88; }
$t11 = F464::run(($l9 + 192) & 0xFFFFFFFF);
$l29 = ((int)((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) | $t11;
B88:
$t12 = namespace\__loadI32($l14 + 2000);
$t13 = namespace\__loadI64($l14 + 2008);
$l27 = (F465::run($t12, $t13));
$l25 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, 0, 3280);
$t15 = namespace\__loadI64($l4 + 264);
$l30 = (namespace\__loadI32($l19 + 172));
if ((!(($l30 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B101; }
$l25 = (namespace\__loadI328U((((((namespace\__loadI32($l4 + 256)) + ((($l30 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
B101:
$t20 = namespace\__loadI32($l19 + 180);
F466::run(($l19 + 4440) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l25, $t20);
namespace\__copy($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, ($l19 + 4440) & 0xFFFFFFFF, 3280);
namespace\__storeI64($l19 + 12608, $l27);
$l6 = ($l19 + 10056) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 10056)) !== 1))) { goto B116; }
F467::run($l6);
B116:
namespace\__copy($__bloodpdfEngineM, $l6, $l15, 640);
$t23 = namespace\__loadI32($l19 + 12464);
$t24 = namespace\__loadI64($l19 + 12472);
$t25 = namespace\__loadI64($l19 + 12480);
F328::run($t23, $t24, $t25);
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
F468::run(($l19 + 9144) & 0xFFFFFFFF);
B158:
$l17 = (namespace\f281(($l19 + 9368) & 0xFFFFFFFF, 232, 2089719357));
namespace\__storeI328($l17, 1);
namespace\__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 9144) & 0xFFFFFFFF, 224);
$t38 = namespace\__loadI64($l19 + 9376);
namespace\__storeI64($l19 + 9376, (\is_int($v64 = $t38 + 1) ? $v64 : namespace\__add64($t38, 1)));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 224) & 0xFFFFFFFF;
continue 1;
}
B152:
$l27 = (namespace\__loadI64(0 + 1298840));
$l20 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l27 & -4294967296));
F327::run($l4, ($l4) ? ((($l26 === 0)) ? $l28 : 0) : $l28, $l26);
namespace\__storeI6432(0 + 1298840, $l27);
$t40 = namespace\__loadI32($l19 + 12416);
$t41 = namespace\__loadI64($l19 + 12424);
$t42 = namespace\__loadI64($l19 + 12432);
F469::run($t40, $t41, $t42);
namespace\__storeI64($l19 + 12432, (namespace\__loadI64($l19 + 9384)));
namespace\__storeI64($l19 + 12424, (namespace\__loadI64($l19 + 9376)));
namespace\__storeI64($l19 + 12416, (namespace\__loadI64($l19 + 9368)));
goto B133;
B134:
$t46 = namespace\__loadI32($l16);
$t47 = namespace\__loadI64($l16 + 8);
$t48 = namespace\__loadI64($l16 + 16);
F327::run($t46, $t47, $t48);
B133:
F470::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF);
namespace\__storeI328($l19 + 12667, 1);
namespace\__storeI328($l19 + 12668, (namespace\__loadI328U($l9 + 277)));
$l25 = 1;
if (($l29 & 1)) { goto B202; }
$t51 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
$l25 = (F463::run($l2, $l3, ($l19 + 10696) & 0xFFFFFFFF, (($l27 === 0)) ? 1299072 : $t51, $l27, 0));
B202:
$l15 = ($l19 + 12464) & 0xFFFFFFFF;
namespace\__storeI328($l19 + 12669, $l25 & 1);
$t54 = namespace\__loadI64($l19 + 128);
$l27 = (\is_int($v64 = $t54 + 1) ? $v64 : namespace\__add64($t54, 1));
$l25 = ((namespace\__loadI32($l19 + 120)) + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 120) & 0xFFFFFFFF;
$l29 = (namespace\__loadI32($l19 + 10960));
$l4 = (namespace\__loadI32($l19 + 10952));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if ((($l27 === 0))) { goto B227; }
$l17 = (namespace\__loadI32($l25));
if ((($l17 >= $l29))) { goto B226; }
$l25 = ($l25 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l4 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) !== 2))) { continue 1; }
break;
}
namespace\__storeI32($l19 + 12640, 1);
B227:
$t63 = namespace\__loadI64($l19 + 11672);
$l25 = (namespace\__loadI32($l19 + 176));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B225; }
$l25 = ((namespace\__loadI32($l19 + 11664)) + ((($l25 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = (namespace\__loadF64($l25 + 24));
$l32 = (namespace\__loadF64($l25 + 64));
$l33 = (namespace\__loadF64($l25 + 32));
$l34 = (namespace\__loadF64($l25));
$l35 = (F471::run(($l19 + 9392) & 0xFFFFFFFF));
$l5 = ($l19 + 10696) & 0xFFFFFFFF;
F472::run(($l19 + 88) & 0xFFFFFFFF, $l5, 0);
$l36 = (($l34 < ($l35 * (0.5)))) ? $l34 : (0.0);
$l1 = ($l19 + 11536) & 0xFFFFFFFF;
$t72 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
if (((F473::run(($l19 + 88) & 0xFFFFFFFF, $l5, $l1, (($l27 === 0)) ? 1299072 : $t72, $l27)) & 1)) { goto B265; }
if (((namespace\__loadI3216U($l19 + 188)) & 65535)) { goto B265; }
$t78 = namespace\__loadI64($l19 + 10960);
$l25 = (namespace\__loadI32($l19 + 172));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B224; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l19 + 10952)) + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B223; }
B265:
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
if ((($l27 === 0))) { goto B300; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8848) & 0xFFFFFFFF, $l25, 104);
if ((($l26 !== 0))) { goto B306; }
F331::run(($l19 + 8848) & 0xFFFFFFFF);
B306:
namespace\f474(((namespace\__loadI328U($l19 + 8951)) & 16) ? (($l19 + 9120) & 0xFFFFFFFF) : (($l19 + 9096) & 0xFFFFFFFF), ($l19 + 8848) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B300:
$l27 = (namespace\__loadI64(0 + 1298840));
$l20 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l27 & -4294967296));
namespace\f154($l17, ($l17) ? ((($l26 === 0)) ? $l28 : 0) : $l28, $l26);
namespace\__storeI6432(0 + 1298840, $l27);
namespace\__storeI64($l16, (namespace\__loadI64($l19 + 9096)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l19 + 9104)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l19 + 9112)));
namespace\f154(0, 0, 0);
$t94 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l36 + $t94);
namespace\__copy($__bloodpdfEngineM, ($l19 + 4440) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l19 + 88) & 0xFFFFFFFF, 0, 104);
F475::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 4440) & 0xFFFFFFFF, $l31, $l2, $l3, $l11, $l12, $l13);
$l26 = (namespace\__loadI64($l19 + 9136));
$l28 = (namespace\__loadI64($l19 + 9128));
$l27 = $l28;
$l17 = (namespace\__loadI32($l19 + 9120));
$l25 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B344; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8992) & 0xFFFFFFFF, $l25, 104);
F475::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8992) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 104) & 0xFFFFFFFF;
continue 1;
}
B344:
$l27 = (namespace\__loadI64(0 + 1298840));
$l20 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l27 & -4294967296));
namespace\f154($l17, ($l17) ? ((($l26 === 0)) ? $l28 : 0) : $l28, $l26);
namespace\__storeI6432(0 + 1298840, $l27);
goto B222;
B226:
namespace\f48(1044859678, 104);
namespace\__trap();
B225:
namespace\f48(1044859678, 125);
namespace\__trap();
B224:
namespace\f48(1044859678, 184);
namespace\__trap();
B223:
$l37 = ((int)(($l33 == (0.0)))) & ((int)(($l32 == (0.0))));
$t100 = F476::run(($l19 + 9392) & 0xFFFFFFFF);
F477::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, 0, $l36 + $t100);
$t101 = namespace\__loadI32($l19 + 12008);
$l27 = (namespace\__loadI64($l19 + 12016));
F478::run(($l19 + 4440) & 0xFFFFFFFF, ($l19 + 88) & 0xFFFFFFFF, $l1, (($l27 === 0)) ? 1299072 : $t101, $l27);
$l38 = (namespace\__loadF64($l19 + 4448));
$l39 = (namespace\__loadI64($l19 + 136));
$l40 = (namespace\__loadI32($l19 + 120));
$l28 = (namespace\__loadI64($l19 + 128));
namespace\f154(0, 0, 0);
namespace\__zero24($l16);
F479::run(($l19 + 8848) & 0xFFFFFFFF, (($l28 === 0)) ? 1299072 : $l40, $l28, ($l19 + 9392) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l19 + 8992) & 0xFFFFFFFF, 0, 48);
$l41 = (namespace\__loadI32($l19 + 8968));
$l42 = (namespace\__loadI64($l19 + 8976));
$l43 = (($l42 === 0)) ? 1299072 : $l41;
$t109 = namespace\__loadI32($l19 + 8944);
$l44 = (namespace\__loadI64($l19 + 8952));
$l45 = (($l44 === 0)) ? 1299072 : $t109;
$l21 = (namespace\__loadI32($l19 + 8920));
$l46 = (namespace\__loadI64($l19 + 8928));
$l47 = (($l46 === 0)) ? 1299072 : $l21;
$t113 = namespace\__loadI32($l19 + 8896);
$l48 = (namespace\__loadI64($l19 + 8904));
$l49 = (($l48 === 0)) ? 1299072 : $t113;
$t115 = namespace\__loadI32($l19 + 8872);
$l50 = (namespace\__loadI64($l19 + 8880));
$l51 = (($l50 === 0)) ? 1299072 : $t115;
$t117 = namespace\__loadI32($l19 + 8848);
$l52 = (namespace\__loadI64($l19 + 8856));
$l53 = (($l52 === 0)) ? 1299072 : $t117;
$l33 = $l32 + ($l33 + $l36);
$l26 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l46 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l26 : $l46;
$l7 = $l54 ^ 1;
$l25 = ($l26 & 0xFFFFFFFF);
$l17 = ($l40 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l27))) { goto B435; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8744) & 0xFFFFFFFF, $l17, 104);
if ((($l39 !== 0))) { goto B442; }
F331::run(($l19 + 8744) & 0xFFFFFFFF);
B442:
$t121 = namespace\__loadI64($l19 + 10960);
$l29 = (namespace\__loadI32($l19 + 8828));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t121 ^ \PHP_INT_MIN)))) { goto B434; }
if ((($l20 === $l27))) { goto B433; }
$l26 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l4 = (namespace\__loadI328U((($l21 + $l25) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI328U($l19 + 8847));
$l29 = ((namespace\__loadI32($l19 + 10952)) + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l29 + 3036)) & 6) === 2))) { goto B430; }
$l16 = (namespace\__loadI328U($l29 + 3088));
$l34 = (namespace\__loadF64($l19 + 8752));
$l29 = (namespace\__loadI328U($l29 + 3087));
if (((($l29 & 255) === 0))) { goto B436; }
$l35 = (namespace\__loadF64($l19 + 8768));
$t135 = namespace\__loadI32($l19 + 12616);
if (((($l7 & ((int)(($t135 === 0)))) !== 1))) { goto B475; }
if (((namespace\__loadI328U($l19 + 12662)) & 1)) { goto B474; }
B475:
F480::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, $l31, $l29, $l16, $l34, $l35, $l4, $l38, 0, ($l19 + 8992) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l27 = $l26;
continue 1;
B474:
break;
}
$l32 = $l34 - $l38;
if ((($l37 === 0))) { goto B493; }
$l32 = (F481::run($l36, $l32));
goto B492;
B493:
$l32 = $l33 + $l32;
B492:
$t141 = namespace\f482(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l32 <= $t141))) === 0))) { goto B502; }
$t143 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l32 + $t143);
B502:
F480::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, $l31, $l29, $l16, $l34, $l35, $l4, $l34, 0, ($l19 + 8992) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l54 = 1;
continue 1;
B436:
if (((F483::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8992) & 0xFFFFFFFF, $l16, $l34, $l4)) & 1)) { goto B432; }
$l35 = $l34 - $l38;
$l17 = (namespace\__loadI328U($l19 + 12662));
$t147 = namespace\__loadI32($l19 + 12616);
if (((($l7 & ((int)(($t147 === 0)))) !== 1))) { goto B521; }
if (($l17 & 1)) { goto B520; }
B521:
if (($l17 & 1)) { goto B431; }
if (((F484::run($l4)) & 1)) { goto B431; }
$t153 = namespace\f482(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l35 > ($t153 + (0.02))))) === 0))) { goto B519; }
F485::run(($l19 + 9392) & 0xFFFFFFFF);
goto B431;
B520:
if ((($l37 === 0))) { goto B540; }
$l35 = (F481::run($l36, $l35));
goto B539;
B540:
$l35 = $l33 + $l35;
B539:
$t157 = namespace\f482(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l35 <= $t157))) === 0))) { goto B432; }
$t159 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l35 + $t159);
goto B432;
B519:
if (((((int)(($l35 > (0.0)))) === 0))) { goto B556; }
$t161 = namespace\__loadF64($l19 + 12536);
namespace\__storeF64($l19 + 12536, $l35 + $t161);
goto B431;
B556:
if (((((int)(($l35 < (0.0)))) === 0))) { goto B431; }
$l38 = (namespace\__loadF64($l19 + 12536));
$l35 = $l35 + $l38;
if ((($l38 < (0.0)))) { goto B568; }
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B571; }
if ((($l35 != (0.0)))) { goto B568; }
B571:
$l35 = 0.0;
B568:
namespace\__storeF64($l19 + 12536, $l35);
goto B431;
B435:
F486::run(($l19 + 8848) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64(0 + 1298840));
$l26 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l26 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1)))) | ($l27 & -4294967296));
namespace\f154($l40, ($l40) ? ((($l39 === 0)) ? $l28 : 0) : $l28, $l39);
namespace\__storeI6432(0 + 1298840, $l27);
goto B222;
B434:
namespace\f48(1044859678, 287);
namespace\__trap();
B433:
namespace\f48(1044859678, 302);
namespace\__trap();
B432:
$l54 = 1;
B431:
$t168 = namespace\__loadF64($l19 + 8768);
$l38 = $l34 + $t168;
B430:
if (((namespace\__loadI328U($l19 + 12662)))) { goto B603; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B602; }
if ((((namespace\__loadI328U((($l41 + $l25) & 0xFFFFFFFF))) !== 1))) { goto B603; }
if (((F484::run($l4)) & 1)) { goto B603; }
$l34 = (F487::run($l27, $l28, $l53, $l52, $l51, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42));
if (((((int)(($l34 > (0.0)))) === 0))) { goto B603; }
$t178 = namespace\f482(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l34 > ($t178 + (0.02))))) === 0))) { goto B603; }
$t180 = F471::run(($l19 + 9392) & 0xFFFFFFFF);
if (((((int)(($l34 <= ($t180 + (0.02))))) === 0))) { goto B603; }
F485::run(($l19 + 9392) & 0xFFFFFFFF);
B603:
F475::run(($l19 + 9392) & 0xFFFFFFFF, ($l19 + 8744) & 0xFFFFFFFF, ($l30 & 16) ? (0.0) : $l31, $l2, $l3, $l11, $l12, $l13);
$t182 = namespace\__loadI6432U($l19 + 12616);
F488::run(($l19 + 9392) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t182);
continue 1;
B602:
break;
}
namespace\f48(1044859678, 565);
namespace\__trap();
B222:
$l30 = ($l19 + 12008) & 0xFFFFFFFF;
F489::run(($l19 + 9392) & 0xFFFFFFFF);
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l19 + 12448)) === 0))) { goto B640; }
if ((($l25 > 999))) { goto B640; }
$l25 = ($l25 + 1) & 0xFFFFFFFF;
F485::run(($l19 + 9392) & 0xFFFFFFFF);
continue 1;
}
B640:
$l27 = (namespace\__loadI64($l19 + 12040));
$l26 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B659; }
$l7 = ($l19 + 12032) & 0xFFFFFFFF;
if (((($l27 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B666; }
$t189 = namespace\__loadI328U($l19 + 12667);
$t190 = namespace\__loadI64($l19 + 12584);
if (((((($t189 ^ 1) | ((int)(!(($l26 ^ \PHP_INT_MIN) < ($t190 ^ \PHP_INT_MIN))))) & 1) === 0))) { goto B666; }
$l25 = ((namespace\__loadI32($l19 + 12032)) + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l25 + 600) & 0xFFFFFFFF))) !== 0))) { goto B666; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B658; }
if ((((namespace\__loadI64((($l25 + 744) & 0xFFFFFFFF))) !== 0))) { goto B666; }
if (((namespace\__loadI328U((($l25 + 916) & 0xFFFFFFFF))))) { goto B666; }
F490::run(($l19 + 4440) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l19 + 4440)))) { goto B688; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 7824) & 0xFFFFFFFF, ($l19 + 4448) & 0xFFFFFFFF, 920);
goto B687;
B688:
F491::run(($l19 + 7824) & 0xFFFFFFFF, $l8, $l9);
B687:
F492::run(($l19 + 7824) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l19 + 12040));
B666:
namespace\__storeI32($l19 + 12640, 0);
F488::run(($l19 + 9392) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l27);
$l25 = ($l19 + 11712) & 0xFFFFFFFF;
F361::run($l25);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 168);
$t203 = namespace\__loadI32($l19 + 12056);
$t204 = namespace\__loadI64($l19 + 12064);
$t205 = namespace\__loadI64($l19 + 12072);
F493::run($t203, $t204, $t205);
namespace\__zero24($l19 + 12056);
$l25 = ($l19 + 12080) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12096)) < 1))) { goto B714; }
namespace\f64($l25);
B714:
namespace\__zero24($l25);
$t208 = namespace\__loadI32($l19 + 12104);
$t209 = namespace\__loadI64($l19 + 12112);
$t210 = namespace\__loadI64($l19 + 12120);
F494::run($t208, $t209, $t210);
namespace\__zero24($l19 + 12104);
$t211 = namespace\__loadI32($l19 + 12248);
$t212 = namespace\__loadI64($l19 + 12256);
$t213 = namespace\__loadI64($l19 + 12264);
F495::run($t211, $t212, $t213);
namespace\__zero24($l19 + 12248);
if ((((namespace\__loadI328U($l19 + 10056)) !== 1))) { goto B737; }
F467::run($l6);
B737:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 640);
$t216 = namespace\__loadI32($l19 + 12272);
$t217 = namespace\__loadI64($l19 + 12280);
$t218 = namespace\__loadI64($l19 + 12288);
F496::run($t216, $t217, $t218);
namespace\__zero24($l19 + 12272);
$t219 = namespace\__loadI32($l19 + 12296);
$t220 = namespace\__loadI64($l19 + 12304);
$t221 = namespace\__loadI64($l19 + 12312);
F497::run($t219, $t220, $t221);
namespace\__zero24($l19 + 12296);
$t222 = namespace\__loadI32($l19 + 12320);
$t223 = namespace\__loadI64($l19 + 12328);
$t224 = namespace\__loadI64($l19 + 12336);
F498::run($t222, $t223, $t224);
namespace\__zero24($l19 + 12320);
$t225 = namespace\__loadI32($l19 + 12344);
$t226 = namespace\__loadI64($l19 + 12352);
$t227 = namespace\__loadI64($l19 + 12360);
F499::run($t225, $t226, $t227);
namespace\__zero24($l19 + 12344);
$l25 = ($l19 + 12368) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12384)) === 0))) { goto B773; }
namespace\f85((namespace\__loadI6432U($l19 + 12368)));
B773:
$l2 = ($l19 + 12440) & 0xFFFFFFFF;
namespace\__zero24($l25);
$t231 = namespace\__loadI32($l19 + 12392);
$t232 = namespace\__loadI64($l19 + 12400);
$t233 = namespace\__loadI64($l19 + 12408);
F500::run($t231, $t232, $t233);
namespace\__zero24($l19 + 12392);
$t234 = namespace\__loadI32($l19 + 12416);
$t235 = namespace\__loadI64($l19 + 12424);
$t236 = namespace\__loadI64($l19 + 12432);
F469::run($t234, $t235, $t236);
namespace\__zero24($l19 + 12416);
if ((((namespace\__loadI64($l19 + 12456)) === 0))) { goto B798; }
namespace\f85((namespace\__loadI6432U($l19 + 12440)));
B798:
$l27 = 0;
namespace\__zero24($l2);
$l25 = ($l19 + 12512) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12528)) === 0))) { goto B810; }
namespace\f85((namespace\__loadI6432U($l19 + 12512)));
B810:
namespace\__zero24($l25);
$l25 = 0;
$l3 = 0;
$l26 = (namespace\__loadI64($l19 + 12040));
if ((($l26 === 0))) { goto B822; }
namespace\f78(($l19 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, $l26, 0, 2089719357);
$l27 = (namespace\__loadI64($l19 + 12040));
$l25 = (namespace\__loadI32($l19 + 24));
$l3 = (namespace\__loadI64($l19 + 40));
B822:
namespace\__store24($l19 + 7800, $l3, 0, $l25);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B839; }
$l25 = (namespace\f74(($l19 + 7800) & 0xFFFFFFFF, 24, 2089719357));
namespace\__zero24($l25);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
continue 1;
}
B839:
$l4 = ($l19 + 7728) & 0xFFFFFFFF;
$l29 = ($l19 + 11880) & 0xFFFFFFFF;
$l6 = ($l19 + 12128) & 0xFFFFFFFF;
$l21 = ($l19 + 12176) & 0xFFFFFFFF;
$l27 = 0;
$l25 = 0;
$l16 = (namespace\__loadI32($l19 + 7800));
$l26 = (namespace\__loadI64($l19 + 7808));
$l3 = (namespace\__loadI64($l19 + 12184));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l27))) { goto B865; }
$t254 = namespace\__loadI64($l19 + 12184);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN)))) { goto B657; }
$l2 = ((namespace\__loadI32($l19 + 12176)) + $l25) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32((($l2 + 60) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B873; }
$t259 = namespace\__loadI32($l19 + 12128);
$l28 = (namespace\__loadI64($l19 + 12136));
F501::run(($l19 + 7720) & 0xFFFFFFFF, $l2, $l29, (($l28 === 0)) ? 1299072 : $t259, $l28);
if ((((namespace\__loadI328U($l19 + 7720)) === 0))) { goto B873; }
$t263 = namespace\f74(($l16 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 72, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t263, $l4, 72);
B873:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l25 = ($l25 + 64) & 0xFFFFFFFF;
continue 1;
}
B865:
$t264 = namespace\__loadI32($l19 + 12176);
$t265 = namespace\__loadI64($l19 + 12184);
$t266 = namespace\__loadI64($l19 + 12192);
F350::run($t264, $t265, $t266);
namespace\__zero24($l21);
namespace\__fill($__bloodpdfEngineM, ($l19 + 4440) & 0xFFFFFFFF, 0, 128);
if ((((namespace\__loadI64($l19 + 12136)) === 0))) { goto B903; }
F418::run(($l19 + 4416) & 0xFFFFFFFF, $l29);
$l26 = (namespace\__loadI64($l19 + 4432));
$l28 = (namespace\__loadI64($l19 + 4424));
$l27 = $l28;
$l17 = (namespace\__loadI32($l19 + 4416));
$l25 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B656; }
$t273 = namespace\__loadI64($l19 + 12136);
$l2 = (namespace\__loadI32((($l25 + 24) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t273 ^ \PHP_INT_MIN)))) { goto B920; }
$l3 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l19 + 4408, $l3);
namespace\__storeI64($l19 + 4400, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l19 + 4392, (namespace\__loadI64($l25)));
if ((($l3 > 0))) { goto B934; }
if ((($l3 !== -5764607523034234880))) { goto B933; }
B934:
namespace\f73(($l19 + 4392) & 0xFFFFFFFF);
B933:
$l2 = ((namespace\__loadI32((((((namespace\__loadI32($l19 + 12128)) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B655; }
$t284 = namespace\__loadI32($l19 + 4392);
$t285 = namespace\__loadI32($l19 + 4396);
$t286 = namespace\__loadI64($l19 + 4400);
$t287 = namespace\__loadI64($l19 + 4408);
F384::run(($l19 + 4440) & 0xFFFFFFFF, $t284, $t285, $t286, $t287, $l2);
B920:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 32) & 0xFFFFFFFF;
continue 1;
}
B903:
if ((((namespace\__loadI64($l19 + 12144)) === 0))) { goto B653; }
goto B654;
B659:
namespace\f45(1044859678, 666);
namespace\__trap();
B658:
namespace\f48(1044859678, 698);
namespace\__trap();
B657:
namespace\f48(1044859678, 758);
namespace\__trap();
B656:
F419::run($l17, $l28, $l26);
if (((((int)(((namespace\__loadI64($l19 + 12144)) === 0))) === 0))) { goto B654; }
goto B653;
B655:
namespace\f45(1044859678, 812);
namespace\__trap();
B654:
namespace\f85((namespace\__loadI6432U($l19 + 12128)));
B653:
namespace\__zero24($l6);
$l27 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l3 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l26 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l19 + 4200, (namespace\__loadI64($l19 + 7800)));
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 7808)));
namespace\__storeI64($l19 + 4216, (namespace\__loadI64($l19 + 7816)));
namespace\__storeI64($l19 + 4176, $l27);
namespace\__storeI64($l19 + 4184, $l3);
namespace\__storeI64($l19 + 4192, $l26);
$l27 = (namespace\__loadI64($l19 + 12592));
namespace\__storeI64($l19 + 4240, (namespace\__loadI64($l19 + 12168)));
namespace\__storeI64($l19 + 4232, (namespace\__loadI64($l19 + 12160)));
namespace\__storeI64($l19 + 4224, (namespace\__loadI64($l19 + 12152)));
namespace\__storeI64($l19 + 12168, 0);
namespace\__storeI64($l19 + 12160, 0);
namespace\__storeI64($l19 + 12152, 0);
namespace\__storeI32($l19 + 4384, (namespace\__loadI32($l19 + 12656)));
$l3 = (namespace\__loadI64($l19 + 12632));
$l54 = ((($l19 + 2648) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l54, $l5, 312);
namespace\__fill($__bloodpdfEngineM, $l5, 0, 312);
$l37 = ($l19 + 3872) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l1, 176);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 176);
$l7 = ($l19 + 3624) & 0xFFFFFFFF;
$l25 = ($l19 + 11288) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l7, $l25, 248);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 248);
$l26 = (namespace\__loadI64($l30));
namespace\__storeI64($l30, 0);
$l28 = (namespace\__loadI64($l30 + 8));
namespace\__storeI64($l30 + 8, 0);
$l20 = (namespace\__loadI64($l30 + 16));
namespace\__storeI64($l30 + 16, 0);
namespace\__storeI64($l19 + 4264, $l20);
namespace\__storeI64($l19 + 4256, $l28);
namespace\__storeI64($l19 + 4248, $l26);
$l26 = (namespace\__loadI64($l19 + 12224));
namespace\__storeI64($l19 + 12224, 0);
namespace\__storeI64($l19 + 4272, $l26);
$l26 = (namespace\__loadI64($l19 + 12232));
namespace\__storeI64($l19 + 12232, 0);
namespace\__storeI64($l19 + 4280, $l26);
$l26 = (namespace\__loadI64($l19 + 12240));
namespace\__storeI64($l19 + 12240, 0);
namespace\__storeI64($l19 + 4288, $l26);
namespace\__copy($__bloodpdfEngineM, ($l19 + 2648) & 0xFFFFFFFF, ($l19 + 9392) & 0xFFFFFFFF, 664);
namespace\__fill($__bloodpdfEngineM, ($l19 + 9392) & 0xFFFFFFFF, 0, 664);
$l26 = (namespace\__loadI64($l15));
namespace\__storeI64($l15, 0);
$l28 = (namespace\__loadI64($l15 + 8));
namespace\__storeI64($l15 + 8, 0);
$l20 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 16, 0);
namespace\__storeI64($l19 + 4312, (namespace\__loadI64($l19 + 12216)));
namespace\__storeI64($l19 + 4304, (namespace\__loadI64($l19 + 12208)));
namespace\__storeI64($l19 + 4296, (namespace\__loadI64($l19 + 12200)));
namespace\__storeI64($l19 + 12200, 0);
namespace\__storeI64($l19 + 12208, 0);
namespace\__storeI64($l19 + 12216, 0);
namespace\__storeI64($l19 + 4320, $l26);
namespace\__storeI64($l19 + 4328, $l28);
namespace\__storeI64($l19 + 4336, $l20);
$l55 = ($l19 + 4048) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l55, ($l19 + 4440) & 0xFFFFFFFF, 128);
namespace\__storeI64($l19 + 4376, $l3);
namespace\__storeI64($l19 + 4368, $l27);
namespace\__storeI64($l19 + 4360, (namespace\__loadI64($l19 + 12504)));
namespace\__storeI64($l19 + 4352, (namespace\__loadI64($l19 + 12496)));
namespace\__storeI64($l19 + 4344, (namespace\__loadI64($l19 + 12488)));
namespace\__storeI64($l19 + 12488, 0);
namespace\__storeI64($l19 + 12496, 0);
namespace\__storeI64($l19 + 12504, 0);
F502::run(($l19 + 9392) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l19 + 4368)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1092; }
F503::run(($l19 + 2648) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l19 + 2648) & 0xFFFFFFFF, 0, 1744);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1098; }
F504::run($l18);
B1098:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 200);
namespace\__storeI328($l0 + 200, 1);
goto B1091;
B1092:
$l16 = ($l19 + 4248) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 4328)) !== 0))) { goto B1109; }
F505::run(($l19 + 9392) & 0xFFFFFFFF);
F506::run($l54);
namespace\__copy($__bloodpdfEngineM, $l54, ($l19 + 9392) & 0xFFFFFFFF, 312);
F507::run(($l19 + 9392) & 0xFFFFFFFF);
F508::run($l37);
namespace\__copy($__bloodpdfEngineM, $l37, ($l19 + 9392) & 0xFFFFFFFF, 176);
F509::run(($l19 + 9392) & 0xFFFFFFFF);
F510::run($l7);
namespace\__copy($__bloodpdfEngineM, $l7, ($l19 + 9392) & 0xFFFFFFFF, 248);
$t326 = namespace\__loadI32($l19 + 4248);
$t327 = namespace\__loadI64($l19 + 4256);
$t328 = namespace\__loadI64($l19 + 4264);
F333::run($t326, $t327, $t328);
namespace\__zero24($l16);
B1109:
$l25 = ($l19 + 4176) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l19 + 4184));
$l2 = (F377::run($l12, $l13));
$t331 = namespace\__loadI32($l19 + 4344);
$l3 = (namespace\__loadI64($l19 + 4352));
$l4 = (F377::run((($l3 === 0)) ? 1299072 : $t331, $l3));
$l30 = (int)(($l4 > $l2));
$l52 = 0;
$l17 = 0;
$l3 = 0;
if ((($l27 === 0))) { goto B1144; }
F283::run(($l19 + 8) & 0xFFFFFFFF, 160, $l27, 3306154057);
$l52 = (namespace\__loadI64($l19 + 4184));
$l17 = (namespace\__loadI32($l19 + 8));
$l3 = (namespace\__loadI64($l19 + 16));
B1144:
$l56 = ($l19 + 4200) & 0xFFFFFFFF;
$l45 = ($l19 + 4224) & 0xFFFFFFFF;
$l57 = ($l19 + 4272) & 0xFFFFFFFF;
$l29 = ($l19 + 4296) & 0xFFFFFFFF;
$l51 = ($l19 + 4320) & 0xFFFFFFFF;
$l43 = ($l19 + 4344) & 0xFFFFFFFF;
$l49 = ($l30) ? $l4 : $l2;
$l30 = ($l27 & 0xFFFFFFFF);
$l53 = (namespace\__loadI32($l19 + 4176));
namespace\__storeI64($l25 + 8, 0);
$l58 = (namespace\__loadI64($l19 + 4192));
namespace\__storeI64($l25 + 16, 0);
namespace\__storeI64($l25, 0);
namespace\__store24($l19 + 2624, $l3, 0, $l17);
namespace\__storeI64($l19 + 2600, 0);
namespace\__storeI64($l19 + 2608, 0);
namespace\__storeI64($l19 + 2616, 0);
namespace\__storeI64($l19 + 2576, 0);
namespace\__storeI64($l19 + 2584, 0);
namespace\__storeI64($l19 + 2592, 0);
$l4 = ($l53 + 920) & 0xFFFFFFFF;
$l15 = ($l19 + 705) & 0xFFFFFFFF;
$l47 = ($l19 + 624) & 0xFFFFFFFF;
$l17 = ($l19 + 648) & 0xFFFFFFFF;
$l41 = (namespace\__loadI3216U($l19 + 298));
$l20 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l52))) { goto B1191; }
$l2 = ($l20 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 736) & 0xFFFFFFFF, ($l53 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF, 920);
if ((($l58 !== 0))) { goto B1196; }
F511::run(($l19 + 736) & 0xFFFFFFFF);
B1196:
namespace\__copy($__bloodpdfEngineM, ($l19 + 1656) & 0xFFFFFFFF, ($l19 + 736) & 0xFFFFFFFF, 920);
$l27 = (namespace\__loadI64($l19 + 4208));
if (((($l20 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1190; }
namespace\__storeI3216($l19 + 298, $l41);
namespace\f48(1653077028, 131);
namespace\__trap();
B1191:
namespace\__storeI3216($l19 + 298, $l41);
$t345 = namespace\__loadI32($l19 + 2576);
$t346 = namespace\__loadI64($l19 + 2584);
$t347 = namespace\__loadI64($l19 + 2592);
F419::run($t345, $t346, $t347);
$t348 = namespace\__loadI32($l19 + 2600);
$t349 = namespace\__loadI64($l19 + 2608);
$t350 = namespace\__loadI64($l19 + 2616);
F325::run($t348, $t349, $t350);
$t351 = namespace\__loadI32($l19 + 4200);
$t352 = namespace\__loadI64($l19 + 4208);
$t353 = namespace\__loadI64($l19 + 4216);
F512::run($t351, $t352, $t353);
namespace\__zero24($l56);
$t354 = namespace\__loadI32($l19 + 4248);
$t355 = namespace\__loadI64($l19 + 4256);
$t356 = namespace\__loadI64($l19 + 4264);
F333::run($t354, $t355, $t356);
namespace\__zero24($l16);
$t357 = namespace\__loadI32($l19 + 4272);
$t358 = namespace\__loadI64($l19 + 4280);
$t359 = namespace\__loadI64($l19 + 4288);
F513::run($t357, $t358, $t359);
namespace\__zero24($l57);
$t360 = namespace\__loadI32($l19 + 4296);
$t361 = namespace\__loadI64($l19 + 4304);
$t362 = namespace\__loadI64($l19 + 4312);
F351::run($t360, $t361, $t362);
namespace\__zero24($l29);
$t363 = namespace\__loadI32($l19 + 4320);
$t364 = namespace\__loadI64($l19 + 4328);
$t365 = namespace\__loadI64($l19 + 4336);
F328::run($t363, $t364, $t365);
namespace\__zero24($l51);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1254; }
F504::run($l18);
B1254:
$l27 = (namespace\__loadI64(0 + 1298840));
$l3 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)))) | ($l27 & -4294967296));
F514::run($l53, ($l53) ? ((($l58 === 0)) ? $l52 : 0) : $l52, $l58);
namespace\__storeI6432(0 + 1298840, $l27);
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
F503::run(($l19 + 2648) & 0xFFFFFFFF);
goto B1091;
B1190:
$l25 = (namespace\__loadI32($l19 + 4200));
if ((((namespace\__loadI64($l19 + 4216)) !== 0))) { goto B1301; }
namespace\__store24($l19 + 9392, 0, $l27, $l25);
F515::run(($l19 + 9392) & 0xFFFFFFFF, $l27, $l27);
namespace\__storeI32($l19 + 4204, 0);
namespace\__storeI64($l19 + 4216, (namespace\__loadI64($l19 + 9408)));
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 9400)));
$l25 = (namespace\__loadI32($l19 + 9392));
namespace\__storeI32($l19 + 4200, $l25);
B1301:
$l25 = ($l25 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l25));
namespace\__storeI64($l25, 0);
$l3 = (namespace\__loadI64($l25 + 8));
namespace\__storeI64($l25 + 8, 0);
$l26 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l25 + 16, 0);
namespace\__storeI64($l19 + 728, $l26);
namespace\__storeI64($l19 + 720, $l3);
namespace\__storeI64($l19 + 712, $l27);
$l27 = (namespace\__loadI64($l19 + 4280));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1333; }
$l25 = (namespace\__loadI32($l19 + 4272));
if ((((namespace\__loadI64($l19 + 4288)) !== 0))) { goto B1340; }
namespace\__store24($l19 + 9392, 0, $l27, $l25);
F516::run(($l19 + 9392) & 0xFFFFFFFF, $l27, $l27, 3306154057);
namespace\__storeI32($l19 + 4276, 0);
namespace\__storeI64($l19 + 4288, (namespace\__loadI64($l19 + 9408)));
namespace\__storeI64($l19 + 4280, (namespace\__loadI64($l19 + 9400)));
$l25 = (namespace\__loadI32($l19 + 9392));
namespace\__storeI32($l19 + 4272, $l25);
B1340:
$l25 = ($l25 + ((($l2 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l25));
namespace\__storeI328($l25, 0);
if ((($l2 === 0))) { goto B1333; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 304) & 0xFFFFFFFF, ($l25 + 8) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l19 + 300, (namespace\__loadI3216U($l25 + 161)));
namespace\__storeI328($l19 + 302, (namespace\__loadI328U($l25 + 163)));
$l41 = (namespace\__loadI3216U($l25 + 166));
$l6 = (namespace\__loadI328U($l25 + 165));
$l2 = (namespace\__loadI328U($l25 + 164));
$l21 = (namespace\__loadI328U($l25 + 160));
$l5 = (namespace\__loadI32($l25 + 156));
$l1 = (namespace\__loadI32($l25 + 152));
$l8 = (namespace\__loadI32($l25 + 148));
$l40 = (namespace\__loadI32($l25 + 144));
$l34 = (namespace\__loadF64($l25 + 136));
$l35 = (namespace\__loadF64($l25 + 128));
goto B1332;
B1333:
$l40 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 304) & 0xFFFFFFFF, 0, 120);
$l1 = 1;
$l34 = (namespace\__loadF64($l19 + 2128));
$l35 = (namespace\__loadF64($l19 + 2120));
$l8 = 0;
$l5 = 0;
$l21 = 0;
$l2 = 1;
$l6 = 0;
B1332:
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
namespace\__storeI328($l19 + 708, $l2);
$t413 = namespace\__loadI32($l19 + 648);
$t414 = namespace\__loadI64($l19 + 656);
$t415 = namespace\__loadI64($l19 + 664);
F442::run($t413, $t414, $t415);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l19 + 728)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l19 + 720)));
namespace\__storeI64($l17, (namespace\__loadI64($l19 + 712)));
$l3 = (namespace\__loadI64($l19 + 1984));
if ((($l3 !== 0))) { goto B1434; }
if (((((F348::run($l9)) & 1) === 0))) { goto B1433; }
B1434:
$l25 = ($l20 & 0xFFFFFFFF);
F517::run($l29, 0);
$l27 = (namespace\__loadI64($l19 + 2328));
if (((((int)(($l27 === 0))) === 0))) { goto B1432; }
$l50 = 0;
namespace\__zero24($l19 + 528);
$l2 = 0;
$l21 = (namespace\__loadI32($l19 + 2600));
$l46 = (namespace\__loadI64($l19 + 2608));
$l27 = 0;
goto B1431;
B1433:
if (((($l2 & 1) === 0))) { goto B1430; }
if (((($l21 & 1) === 0))) { goto B1430; }
F517::run($l29, 0);
F518::run(($l19 + 2648) & 0xFFFFFFFF, ($l19 + 552) & 0xFFFFFFFF, $l29, $l11);
goto B1430;
B1432:
$l21 = (namespace\__loadI32($l19 + 2600));
$l46 = (namespace\__loadI64($l19 + 2608));
$t431 = namespace\__loadI32($l19 + 2320);
F519::run(($l19 + 528) & 0xFFFFFFFF, (($l46 === 0)) ? 1299072 : $l21, $l46, $t431, $l27);
$l50 = (namespace\__loadI64($l19 + 544));
$l2 = (namespace\__loadI32($l19 + 528));
$l27 = (namespace\__loadI64($l19 + 536));
B1431:
namespace\__storeI64($l19 + 520, (namespace\__loadI64($l19 + 3776)));
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l19 + 3752)));
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l19 + 3728)));
namespace\__storeI64($l19 + 496, (namespace\__loadI64($l19 + 3704)));
namespace\__storeI64($l19 + 488, (namespace\__loadI64($l19 + 3856)));
namespace\__storeI64($l19 + 480, (namespace\__loadI64($l19 + 3848)));
namespace\__storeI64($l19 + 472, (namespace\__loadI64($l19 + 3840)));
$l48 = (namespace\__loadI64($l19 + 4256));
$t443 = namespace\__loadI32($l19 + 1976);
$t444 = namespace\__loadI32($l19 + 2576);
$l26 = (namespace\__loadI64($l19 + 2584));
$l6 = (($l26 === 0)) ? 1299072 : $t444;
$t446 = namespace\__loadI32($l19 + 2344);
$l28 = (namespace\__loadI64($l19 + 2352));
$l5 = (($l28 === 0)) ? 1299072 : $t446;
$t448 = namespace\__loadI32($l19 + 2368);
$l39 = (namespace\__loadI64($l19 + 2376));
$l1 = (($l39 === 0)) ? 1299072 : $t448;
F520::run($l18, (($l3 === 0)) ? 1299072 : $t443, $l3, $l25, $l30, $l6, $l26, $l5, $l28, $l1, $l39, $l51, $l54, $l37, $l7, $l16, $l11);
$t450 = namespace\__loadF64($l19 + 2480);
$t451 = namespace\__loadF64($l19 + 2488);
$t452 = namespace\__loadF64($l19 + 2528);
$t453 = namespace\__loadF64($l19 + 2536);
$l8 = (int)(($l27 === 0));
$l3 = ($l8) ? $l46 : $l27;
$t454 = namespace\__loadI32($l19 + 2272);
$l46 = (namespace\__loadI64($l19 + 2280));
$t456 = namespace\__loadI32($l19 + 2296);
$l44 = (namespace\__loadI64($l19 + 2304));
$t458 = namespace\__loadI32($l19 + 4320);
$l59 = (namespace\__loadI64($l19 + 4328));
F521::run($l29, ($l19 + 736) & 0xFFFFFFFF, $t450, $t451, $t452, $t453, $l25, $l30, $l10, (($l3 === 0)) ? 1299072 : (($l8) ? $l21 : $l2), $l3, (($l46 === 0)) ? 1299072 : $t454, $l46, (($l44 === 0)) ? 1299072 : $t456, $l44, $l11, $l12, $l13, (($l59 === 0)) ? 1299072 : $t458, $l59, $l6, $l26, $l5, $l28, $l1, $l39, $l54, $l37, $l7, $l16);
F325::run($l2, $l27, $l50);
F522::run($l7, ($l19 + 472) & 0xFFFFFFFF);
F523::run($l16, $l48);
namespace\__zero24($l19 + 448);
F524::run($l14, ($l19 + 736) & 0xFFFFFFFF, $l25, $l30, $l49, $l11, $l29, ($l19 + 448) & 0xFFFFFFFF);
$l39 = (namespace\__loadI64($l19 + 464));
$l46 = (namespace\__loadI64($l19 + 456));
$l27 = $l46;
$l21 = (namespace\__loadI32($l19 + 448));
$l25 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1543; }
$l3 = (namespace\__loadI64((($l25 + 32) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI64((($l25 + 40) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI64((($l25 + 48) & 0xFFFFFFFF)));
$l34 = (namespace\__loadF64($l25));
$l35 = (namespace\__loadF64($l25 + 8));
$l31 = (namespace\__loadF64($l25 + 16));
$l38 = (namespace\__loadF64($l25 + 24));
$l2 = (namespace\f281($l17, 72, 3306154057));
namespace\__storeF64($l2 + 24, $l38);
namespace\__storeF64($l2 + 16, $l31);
namespace\__storeF64($l2 + 8, $l35);
namespace\__storeF64($l2, $l34);
namespace\__storeI64($l2 + 56, $l28);
namespace\__storeI64($l2 + 48, $l26);
namespace\__storeI64($l2 + 40, $l3);
namespace\__storeI32($l2 + 64, 0);
namespace\__storeI328($l2 + 32, 0);
$t472 = namespace\__loadI64($l19 + 656);
namespace\__storeI64($l19 + 656, (\is_int($v64 = $t472 + 1) ? $v64 : namespace\__add64($t472, 1)));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l25 = ($l25 + 64) & 0xFFFFFFFF;
continue 1;
}
B1543:
$l27 = (namespace\__loadI64(0 + 1298840));
$l3 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)))) | ($l27 & -4294967296));
F350::run($l21, ($l21) ? ((($l39 === 0)) ? $l46 : 0) : $l46, $l39);
namespace\__storeI6432(0 + 1298840, $l27);
if ((((namespace\__loadI328U($l19 + 708)) !== 1))) { goto B1586; }
F518::run(($l19 + 2648) & 0xFFFFFFFF, ($l19 + 552) & 0xFFFFFFFF, $l29, $l11);
goto B1430;
B1586:
$l27 = (namespace\__loadI64($l29));
namespace\__storeI64($l29, 0);
$l3 = (namespace\__loadI64($l29 + 8));
namespace\__storeI64($l29 + 8, 0);
$l26 = (namespace\__loadI64($l29 + 16));
namespace\__storeI64($l29 + 16, 0);
namespace\__storeI64($l19 + 440, $l26);
namespace\__storeI64($l19 + 432, $l3);
namespace\__storeI64($l19 + 424, $l27);
F525::run($l47, ($l19 + 424) & 0xFFFFFFFF);
B1430:
$t479 = namespace\__loadI32($l19 + 2296);
$l27 = (namespace\__loadI64($l19 + 2304));
$t481 = namespace\__loadI32($l19 + 2368);
$l3 = (namespace\__loadI64($l19 + 2376));
F526::run(($l19 + 2600) & 0xFFFFFFFF, ($l19 + 2576) & 0xFFFFFFFF, (($l27 === 0)) ? 1299072 : $t479, $l27, (($l3 === 0)) ? 1299072 : $t481, $l3);
F492::run(($l19 + 1656) & 0xFFFFFFFF);
$t483 = namespace\__loadI64($l19 + 584);
$l42 = (\is_int($v64 = $l42 + $t483) ? $v64 : namespace\__add64($l42, $t483));
if (((($l42 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1616; }
namespace\__storeI3216($l19 + 298, $l41);
F439::run(($l19 + 552) & 0xFFFFFFFF);
$t485 = namespace\__loadI32($l19 + 2576);
$t486 = namespace\__loadI64($l19 + 2584);
$t487 = namespace\__loadI64($l19 + 2592);
F419::run($t485, $t486, $t487);
$t488 = namespace\__loadI32($l19 + 2600);
$t489 = namespace\__loadI64($l19 + 2608);
$t490 = namespace\__loadI64($l19 + 2616);
F325::run($t488, $t489, $t490);
$t491 = namespace\__loadI32($l19 + 2624);
$t492 = namespace\__loadI64($l19 + 2632);
$t493 = namespace\__loadI64($l19 + 2640);
F410::run($t491, $t492, $t493);
$t494 = namespace\__loadI32($l19 + 4200);
$t495 = namespace\__loadI64($l19 + 4208);
$t496 = namespace\__loadI64($l19 + 4216);
F512::run($t494, $t495, $t496);
namespace\__zero24($l56);
$t497 = namespace\__loadI32($l19 + 4224);
$t498 = namespace\__loadI64($l19 + 4232);
$t499 = namespace\__loadI64($l19 + 4240);
F411::run($t497, $t498, $t499);
namespace\__zero24($l45);
$t500 = namespace\__loadI32($l19 + 4248);
$t501 = namespace\__loadI64($l19 + 4256);
$t502 = namespace\__loadI64($l19 + 4264);
F333::run($t500, $t501, $t502);
namespace\__zero24($l16);
$t503 = namespace\__loadI32($l19 + 4272);
$t504 = namespace\__loadI64($l19 + 4280);
$t505 = namespace\__loadI64($l19 + 4288);
F513::run($t503, $t504, $t505);
namespace\__zero24($l57);
$t506 = namespace\__loadI32($l19 + 4296);
$t507 = namespace\__loadI64($l19 + 4304);
$t508 = namespace\__loadI64($l19 + 4312);
F351::run($t506, $t507, $t508);
namespace\__zero24($l29);
$t509 = namespace\__loadI32($l19 + 4320);
$t510 = namespace\__loadI64($l19 + 4328);
$t511 = namespace\__loadI64($l19 + 4336);
F328::run($t509, $t510, $t511);
namespace\__zero24($l51);
$t512 = namespace\__loadI32($l19 + 4344);
$t513 = namespace\__loadI64($l19 + 4352);
$t514 = namespace\__loadI64($l19 + 4360);
F316::run($t512, $t513, $t514);
namespace\__zero24($l43);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1684; }
F504::run($l18);
B1684:
$l3 = (namespace\__loadI64(0 + 1298840));
$l27 = $l3 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l3 & -4294967296));
if ((($l53 === 0))) { goto B1615; }
if ((($l58 === 0))) { goto B1615; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l20 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1700; }
$l52 = 0;
goto B1615;
B1700:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
F492::run($l4);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
}
B1616:
$t521 = F68::run(($l19 + 2624) & 0xFFFFFFFF, 160, 3306154057);
namespace\__copy($__bloodpdfEngineM, $t521, ($l19 + 552) & 0xFFFFFFFF, 160);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
B1615:
break;
}
F514::run($l53, $l52, $l58);
namespace\__storeI6432(0 + 1298840, $l27);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 200);
namespace\__storeI328($l0 + 200, 1);
F503::run(($l19 + 2648) & 0xFFFFFFFF);
B1091:
$__bloodpdfEngineG0 = ($l19 + 12672) & 0xFFFFFFFF;
}
}
