<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F395 {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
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
$l19 = ($__bloodpdfEngineG0 - 12624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
namespace\__fill($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, 0, 1736);
$t0 = namespace\__loadI32($l7);
$l20 = (namespace\__loadI64($l7 + 8));
$l21 = (($l20 === 0)) ? 1298688 : $t0;
$l22 = (namespace\__loadI32($l17));
$l23 = (namespace\__loadI64($l17 + 8));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l24))) { goto B53; }
$l24 = $l23;
goto B50;
B53:
namespace\__copy($__bloodpdfEngineM, ($l19 + 184) & 0xFFFFFFFF, $l22, 104);
F329::run(($l19 + 184) & 0xFFFFFFFF);
namespace\f75(($l19 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$l25 = (namespace\__loadI64($l19 + 72));
$l26 = (namespace\__loadI32($l19 + 64));
namespace\__copy($__bloodpdfEngineM, $l26, ($l19 + 184) & 0xFFFFFFFF, 104);
$l27 = (F396::run($l26, 1, $l4, $l21, $l20, 0));
namespace\f153($l26, 1, $l25);
$l22 = ($l22 + 136) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if (((($l27 & 1) === 0))) { continue 1; }
break;
}
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
B50:
namespace\__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l1, 104);
$l26 = 1;
if (((F397::run(($l9 + 168) & 0xFFFFFFFF)) & 1)) { goto B80; }
$t11 = F397::run(($l9 + 192) & 0xFFFFFFFF);
$l26 = ((int)((($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) | $t11;
B80:
$l22 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, 0, 3264);
$t12 = namespace\__loadI64($l4 + 264);
$l27 = (namespace\__loadI32($l19 + 164));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B89; }
$l22 = (namespace\__loadI328U((((((namespace\__loadI32($l4 + 256)) + ((($l27 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
B89:
$t17 = namespace\__loadI32($l19 + 172);
F398::run(($l19 + 4424) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l22, $t17);
namespace\__copy($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, 3264);
$l6 = ($l19 + 10024) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 10024)) !== 1))) { goto B103; }
F399::run($l6);
B103:
namespace\__copy($__bloodpdfEngineM, $l6, $l15, 640);
$t20 = namespace\__loadI32($l19 + 12432);
$t21 = namespace\__loadI64($l19 + 12440);
$t22 = namespace\__loadI64($l19 + 12448);
F326::run($t20, $t21, $t22);
namespace\__storeI64($l19 + 12448, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l19 + 12440, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l19 + 12432, (namespace\__loadI64($l17)));
$l25 = (namespace\__loadI64($l16 + 8));
if ((($l25 === 0))) { goto B121; }
namespace\f78(($l19 + 40) & 0xFFFFFFFF, 0, 0, 0, 232, $l25, 0, 2089719357);
namespace\__storeI64($l19 + 9344, 0);
namespace\__storeI32($l19 + 9340, 0);
namespace\__storeI64($l19 + 9352, (namespace\__loadI64($l19 + 56)));
namespace\__storeI6432($l19 + 9336, (namespace\__loadI64($l19 + 40)));
$l23 = (namespace\__loadI64($l16 + 16));
$l24 = $l25;
$l4 = (namespace\__loadI32($l16));
$l22 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B139; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 9112) & 0xFFFFFFFF, $l22, 224);
if ((($l23 !== 0))) { goto B145; }
F400::run(($l19 + 9112) & 0xFFFFFFFF);
B145:
$l17 = (F280::run(($l19 + 9336) & 0xFFFFFFFF, 232, 2089719357));
namespace\__storeI328($l17, 1);
namespace\__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 9112) & 0xFFFFFFFF, 224);
$t35 = namespace\__loadI64($l19 + 9344);
namespace\__storeI64($l19 + 9344, (\is_int($v64 = $t35 + 1) ? $v64 : namespace\__add64($t35, 1)));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = ($l22 + 224) & 0xFFFFFFFF;
continue 1;
}
B139:
$l24 = (namespace\__loadI64(0 + 1298456));
$l20 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l24 & -4294967296));
F325::run($l4, ($l4) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
namespace\__storeI6432(0 + 1298456, $l24);
$t37 = namespace\__loadI32($l19 + 12384);
$t38 = namespace\__loadI64($l19 + 12392);
$t39 = namespace\__loadI64($l19 + 12400);
F401::run($t37, $t38, $t39);
namespace\__storeI64($l19 + 12400, (namespace\__loadI64($l19 + 9352)));
namespace\__storeI64($l19 + 12392, (namespace\__loadI64($l19 + 9344)));
namespace\__storeI64($l19 + 12384, (namespace\__loadI64($l19 + 9336)));
goto B120;
B121:
$t43 = namespace\__loadI32($l16);
$t44 = namespace\__loadI64($l16 + 8);
$t45 = namespace\__loadI64($l16 + 16);
F325::run($t43, $t44, $t45);
B120:
F402::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF);
namespace\__storeI328($l19 + 12619, 1);
namespace\__storeI328($l19 + 12620, (namespace\__loadI328U($l9 + 277)));
$l22 = 1;
if (($l26 & 1)) { goto B189; }
$t48 = namespace\__loadI32($l19 + 11976);
$l24 = (namespace\__loadI64($l19 + 11984));
$l22 = (F396::run($l2, $l3, ($l19 + 10664) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $t48, $l24, 0));
B189:
$l15 = ($l19 + 12432) & 0xFFFFFFFF;
namespace\__storeI328($l19 + 12621, $l22 & 1);
$t51 = namespace\__loadI64($l19 + 120);
$l24 = (\is_int($v64 = $t51 + 1) ? $v64 : namespace\__add64($t51, 1));
$l22 = ((namespace\__loadI32($l19 + 112)) + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 112) & 0xFFFFFFFF;
$l26 = (namespace\__loadI32($l19 + 10928));
$l4 = (namespace\__loadI32($l19 + 10920));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if ((($l24 === 0))) { goto B214; }
$l17 = (namespace\__loadI32($l22));
if ((($l17 >= $l26))) { goto B213; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l4 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) !== 2))) { continue 1; }
break;
}
namespace\__storeI32($l19 + 12592, 1);
B214:
$t60 = namespace\__loadI64($l19 + 11640);
$l22 = (namespace\__loadI32($l19 + 168));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B212; }
$l22 = ((namespace\__loadI32($l19 + 11632)) + ((($l22 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l22 + 24));
$l29 = (namespace\__loadF64($l22 + 64));
$l30 = (namespace\__loadF64($l22 + 32));
$l31 = (namespace\__loadF64($l22));
$l32 = (F403::run(($l19 + 9360) & 0xFFFFFFFF));
$l5 = ($l19 + 10664) & 0xFFFFFFFF;
F404::run(($l19 + 80) & 0xFFFFFFFF, $l5, 0);
$l33 = (($l31 < ($l32 * (0.5)))) ? $l31 : (0.0);
$l1 = ($l19 + 11504) & 0xFFFFFFFF;
$t69 = namespace\__loadI32($l19 + 11976);
$l24 = (namespace\__loadI64($l19 + 11984));
if (((F405::run(($l19 + 80) & 0xFFFFFFFF, $l5, $l1, (($l24 === 0)) ? 1298688 : $t69, $l24)) & 1)) { goto B252; }
if (((namespace\__loadI3216U($l19 + 180)) & 65535)) { goto B252; }
$t75 = namespace\__loadI64($l19 + 10928);
$l22 = (namespace\__loadI32($l19 + 164));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN)))) { goto B211; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l19 + 10920)) + ((($l22 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B210; }
B252:
namespace\__zero24($l19 + 9088);
namespace\__storeI64($l19 + 9064, 0);
namespace\__storeI64($l19 + 9072, 0);
namespace\__storeI64($l19 + 9080, 0);
$l23 = (namespace\__loadI64($l19 + 128));
$l25 = (namespace\__loadI64($l19 + 120));
$l24 = $l25;
$l17 = (namespace\__loadI32($l19 + 112));
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B287; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8816) & 0xFFFFFFFF, $l22, 104);
if ((($l23 !== 0))) { goto B293; }
F329::run(($l19 + 8816) & 0xFFFFFFFF);
B293:
namespace\f406(((namespace\__loadI328U($l19 + 8919)) & 16) ? (($l19 + 9088) & 0xFFFFFFFF) : (($l19 + 9064) & 0xFFFFFFFF), ($l19 + 8816) & 0xFFFFFFFF);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B287:
$l24 = (namespace\__loadI64(0 + 1298456));
$l20 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l24 & -4294967296));
namespace\f153($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
namespace\__storeI6432(0 + 1298456, $l24);
namespace\__storeI64($l16, (namespace\__loadI64($l19 + 9064)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l19 + 9072)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l19 + 9080)));
namespace\f153(0, 0, 0);
$t91 = namespace\__loadF64($l19 + 12504);
namespace\__storeF64($l19 + 12504, $l33 + $t91);
namespace\__copy($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, 0, 104);
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, $l28, $l2, $l3, $l11, $l12, $l13);
$l23 = (namespace\__loadI64($l19 + 9104));
$l25 = (namespace\__loadI64($l19 + 9096));
$l24 = $l25;
$l17 = (namespace\__loadI32($l19 + 9088));
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B331; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8960) & 0xFFFFFFFF, $l22, 104);
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8960) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B331:
$l24 = (namespace\__loadI64(0 + 1298456));
$l20 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l24 & -4294967296));
namespace\f153($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
namespace\__storeI6432(0 + 1298456, $l24);
goto B209;
B213:
namespace\f48(1044859678, 99);
namespace\__trap();
B212:
namespace\f48(1044859678, 120);
namespace\__trap();
B211:
namespace\f48(1044859678, 179);
namespace\__trap();
B210:
$l34 = ((int)(($l30 == (0.0)))) & ((int)(($l29 == (0.0))));
$t97 = F408::run(($l19 + 9360) & 0xFFFFFFFF);
F409::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 0, $l33 + $t97);
$t98 = namespace\__loadI32($l19 + 11976);
$l24 = (namespace\__loadI64($l19 + 11984));
F410::run(($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, $l1, (($l24 === 0)) ? 1298688 : $t98, $l24);
$l35 = (namespace\__loadF64($l19 + 4432));
$l36 = (namespace\__loadI64($l19 + 128));
$l37 = (namespace\__loadI32($l19 + 112));
$l25 = (namespace\__loadI64($l19 + 120));
namespace\f153(0, 0, 0);
namespace\__zero24($l16);
F411::run(($l19 + 8816) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l37, $l25, ($l19 + 9360) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l19 + 8960) & 0xFFFFFFFF, 0, 48);
$l38 = (namespace\__loadI32($l19 + 8936));
$l39 = (namespace\__loadI64($l19 + 8944));
$l40 = (($l39 === 0)) ? 1298688 : $l38;
$t106 = namespace\__loadI32($l19 + 8912);
$l41 = (namespace\__loadI64($l19 + 8920));
$l42 = (($l41 === 0)) ? 1298688 : $t106;
$l21 = (namespace\__loadI32($l19 + 8888));
$l43 = (namespace\__loadI64($l19 + 8896));
$l44 = (($l43 === 0)) ? 1298688 : $l21;
$t110 = namespace\__loadI32($l19 + 8864);
$l45 = (namespace\__loadI64($l19 + 8872));
$l46 = (($l45 === 0)) ? 1298688 : $t110;
$t112 = namespace\__loadI32($l19 + 8840);
$l47 = (namespace\__loadI64($l19 + 8848));
$l48 = (($l47 === 0)) ? 1298688 : $t112;
$t114 = namespace\__loadI32($l19 + 8816);
$l49 = (namespace\__loadI64($l19 + 8824));
$l50 = (($l49 === 0)) ? 1298688 : $t114;
$l30 = $l29 + ($l30 + $l33);
$l23 = 0;
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l43;
$l7 = $l51 ^ 1;
$l22 = ($l23 & 0xFFFFFFFF);
$l17 = ($l37 + ((($l22 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l24))) { goto B422; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 8712) & 0xFFFFFFFF, $l17, 104);
if ((($l36 !== 0))) { goto B429; }
F329::run(($l19 + 8712) & 0xFFFFFFFF);
B429:
$t118 = namespace\__loadI64($l19 + 10928);
$l26 = (namespace\__loadI32($l19 + 8796));
if ((!(($l26 ^ \PHP_INT_MIN) < ($t118 ^ \PHP_INT_MIN)))) { goto B421; }
if ((($l20 === $l24))) { goto B420; }
$l23 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l4 = (namespace\__loadI328U((($l21 + $l22) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI328U($l19 + 8815));
$l26 = ((namespace\__loadI32($l19 + 10920)) + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l26 + 3036)) & 6) === 2))) { goto B417; }
$l16 = (namespace\__loadI328U($l26 + 3088));
$l31 = (namespace\__loadF64($l19 + 8720));
$l26 = (namespace\__loadI328U($l26 + 3087));
if (((($l26 & 255) === 0))) { goto B423; }
$l32 = (namespace\__loadF64($l19 + 8736));
$t132 = namespace\__loadI32($l19 + 12568);
if (((($l7 & ((int)(($t132 === 0)))) !== 1))) { goto B462; }
if (((namespace\__loadI328U($l19 + 12614)) & 1)) { goto B461; }
B462:
F412::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l35, 0, ($l19 + 8960) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l24 = $l23;
continue 1;
B461:
break;
}
$l29 = $l31 - $l35;
if ((($l34 === 0))) { goto B480; }
$l29 = (F413::run($l33, $l29));
goto B479;
B480:
$l29 = $l30 + $l29;
B479:
$t138 = namespace\f414(($l19 + 9360) & 0xFFFFFFFF);
if (((((int)(($l29 <= $t138))) === 0))) { goto B489; }
$t140 = namespace\__loadF64($l19 + 12504);
namespace\__storeF64($l19 + 12504, $l29 + $t140);
B489:
F412::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l31, 0, ($l19 + 8960) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l51 = 1;
continue 1;
B423:
if (((F415::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8960) & 0xFFFFFFFF, $l16, $l31, $l4)) & 1)) { goto B419; }
$l32 = $l31 - $l35;
$l17 = (namespace\__loadI328U($l19 + 12614));
$t144 = namespace\__loadI32($l19 + 12568);
if (((($l7 & ((int)(($t144 === 0)))) !== 1))) { goto B508; }
if (($l17 & 1)) { goto B507; }
B508:
if (($l17 & 1)) { goto B418; }
if (((F416::run($l4)) & 1)) { goto B418; }
$t150 = namespace\f414(($l19 + 9360) & 0xFFFFFFFF);
if (((((int)(($l32 > ($t150 + (0.02))))) === 0))) { goto B506; }
F417::run(($l19 + 9360) & 0xFFFFFFFF);
goto B418;
B507:
if ((($l34 === 0))) { goto B527; }
$l32 = (F413::run($l33, $l32));
goto B526;
B527:
$l32 = $l30 + $l32;
B526:
$t154 = namespace\f414(($l19 + 9360) & 0xFFFFFFFF);
if (((((int)(($l32 <= $t154))) === 0))) { goto B419; }
$t156 = namespace\__loadF64($l19 + 12504);
namespace\__storeF64($l19 + 12504, $l32 + $t156);
goto B419;
B506:
if (((((int)(($l32 > (0.0)))) === 0))) { goto B543; }
$t158 = namespace\__loadF64($l19 + 12504);
namespace\__storeF64($l19 + 12504, $l32 + $t158);
goto B418;
B543:
if (((((int)(($l32 < (0.0)))) === 0))) { goto B418; }
$l35 = (namespace\__loadF64($l19 + 12504));
$l32 = $l32 + $l35;
if ((($l35 < (0.0)))) { goto B555; }
if (((((int)(($l32 >= (0.0)))) === 0))) { goto B558; }
if ((($l32 != (0.0)))) { goto B555; }
B558:
$l32 = 0.0;
B555:
namespace\__storeF64($l19 + 12504, $l32);
goto B418;
B422:
F418::run(($l19 + 8816) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64(0 + 1298456));
$l23 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)))) | ($l24 & -4294967296));
namespace\f153($l37, ($l37) ? ((($l36 === 0)) ? $l25 : 0) : $l25, $l36);
namespace\__storeI6432(0 + 1298456, $l24);
goto B209;
B421:
namespace\f48(1044859678, 282);
namespace\__trap();
B420:
namespace\f48(1044859678, 297);
namespace\__trap();
B419:
$l51 = 1;
B418:
$t165 = namespace\__loadF64($l19 + 8736);
$l35 = $l31 + $t165;
B417:
if (((namespace\__loadI328U($l19 + 12614)))) { goto B590; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B589; }
if ((((namespace\__loadI328U((($l38 + $l22) & 0xFFFFFFFF))) !== 1))) { goto B590; }
if (((F416::run($l4)) & 1)) { goto B590; }
$l31 = (F419::run($l24, $l25, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42, $l41, $l40, $l39));
if (((((int)(($l31 > (0.0)))) === 0))) { goto B590; }
$t175 = namespace\f414(($l19 + 9360) & 0xFFFFFFFF);
if (((((int)(($l31 > ($t175 + (0.02))))) === 0))) { goto B590; }
$t177 = F403::run(($l19 + 9360) & 0xFFFFFFFF);
if (((((int)(($l31 <= ($t177 + (0.02))))) === 0))) { goto B590; }
F417::run(($l19 + 9360) & 0xFFFFFFFF);
B590:
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, ($l27 & 16) ? (0.0) : $l28, $l2, $l3, $l11, $l12, $l13);
$t179 = namespace\__loadI6432U($l19 + 12568);
F420::run(($l19 + 9360) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t179);
continue 1;
B589:
break;
}
namespace\f48(1044859678, 560);
namespace\__trap();
B209:
$l27 = ($l19 + 11976) & 0xFFFFFFFF;
F421::run(($l19 + 9360) & 0xFFFFFFFF);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l19 + 12416)) === 0))) { goto B627; }
if ((($l22 > 999))) { goto B627; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
F417::run(($l19 + 9360) & 0xFFFFFFFF);
continue 1;
}
B627:
$l24 = (namespace\__loadI64($l19 + 12008));
$l23 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if (((($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B646; }
$l7 = ($l19 + 12000) & 0xFFFFFFFF;
if (((($l24 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B653; }
$t186 = namespace\__loadI328U($l19 + 12619);
$t187 = namespace\__loadI64($l19 + 12552);
if (((((($t186 ^ 1) | ((int)(!(($l23 ^ \PHP_INT_MIN) < ($t187 ^ \PHP_INT_MIN))))) & 1) === 0))) { goto B653; }
$l22 = ((namespace\__loadI32($l19 + 12000)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 600) & 0xFFFFFFFF))) !== 0))) { goto B653; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B645; }
if ((((namespace\__loadI64((($l22 + 744) & 0xFFFFFFFF))) !== 0))) { goto B653; }
if (((namespace\__loadI328U((($l22 + 916) & 0xFFFFFFFF))))) { goto B653; }
F422::run(($l19 + 4424) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l19 + 4424)))) { goto B675; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 7792) & 0xFFFFFFFF, ($l19 + 4432) & 0xFFFFFFFF, 920);
goto B674;
B675:
F423::run(($l19 + 7792) & 0xFFFFFFFF, $l8, $l9);
B674:
F424::run(($l19 + 7792) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l19 + 12008));
B653:
namespace\__storeI32($l19 + 12592, 0);
F420::run(($l19 + 9360) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l24);
$l22 = ($l19 + 11680) & 0xFFFFFFFF;
F359::run($l22);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 168);
$t200 = namespace\__loadI32($l19 + 12024);
$t201 = namespace\__loadI64($l19 + 12032);
$t202 = namespace\__loadI64($l19 + 12040);
F425::run($t200, $t201, $t202);
namespace\__zero24($l19 + 12024);
$l22 = ($l19 + 12048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12064)) < 1))) { goto B701; }
namespace\f64($l22);
B701:
namespace\__zero24($l22);
$t205 = namespace\__loadI32($l19 + 12072);
$t206 = namespace\__loadI64($l19 + 12080);
$t207 = namespace\__loadI64($l19 + 12088);
F426::run($t205, $t206, $t207);
namespace\__zero24($l19 + 12072);
$t208 = namespace\__loadI32($l19 + 12216);
$t209 = namespace\__loadI64($l19 + 12224);
$t210 = namespace\__loadI64($l19 + 12232);
F427::run($t208, $t209, $t210);
namespace\__zero24($l19 + 12216);
if ((((namespace\__loadI328U($l19 + 10024)) !== 1))) { goto B724; }
F399::run($l6);
B724:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 640);
$t213 = namespace\__loadI32($l19 + 12240);
$t214 = namespace\__loadI64($l19 + 12248);
$t215 = namespace\__loadI64($l19 + 12256);
F428::run($t213, $t214, $t215);
namespace\__zero24($l19 + 12240);
$t216 = namespace\__loadI32($l19 + 12264);
$t217 = namespace\__loadI64($l19 + 12272);
$t218 = namespace\__loadI64($l19 + 12280);
F429::run($t216, $t217, $t218);
namespace\__zero24($l19 + 12264);
$t219 = namespace\__loadI32($l19 + 12288);
$t220 = namespace\__loadI64($l19 + 12296);
$t221 = namespace\__loadI64($l19 + 12304);
F430::run($t219, $t220, $t221);
namespace\__zero24($l19 + 12288);
$t222 = namespace\__loadI32($l19 + 12312);
$t223 = namespace\__loadI64($l19 + 12320);
$t224 = namespace\__loadI64($l19 + 12328);
F431::run($t222, $t223, $t224);
namespace\__zero24($l19 + 12312);
$l22 = ($l19 + 12336) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12352)) === 0))) { goto B760; }
namespace\f85((namespace\__loadI6432U($l19 + 12336)));
B760:
$l2 = ($l19 + 12408) & 0xFFFFFFFF;
namespace\__zero24($l22);
$t228 = namespace\__loadI32($l19 + 12360);
$t229 = namespace\__loadI64($l19 + 12368);
$t230 = namespace\__loadI64($l19 + 12376);
F432::run($t228, $t229, $t230);
namespace\__zero24($l19 + 12360);
$t231 = namespace\__loadI32($l19 + 12384);
$t232 = namespace\__loadI64($l19 + 12392);
$t233 = namespace\__loadI64($l19 + 12400);
F401::run($t231, $t232, $t233);
namespace\__zero24($l19 + 12384);
if ((((namespace\__loadI64($l19 + 12424)) === 0))) { goto B785; }
namespace\f85((namespace\__loadI6432U($l19 + 12408)));
B785:
$l24 = 0;
namespace\__zero24($l2);
$l22 = ($l19 + 12480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 12496)) === 0))) { goto B797; }
namespace\f85((namespace\__loadI6432U($l19 + 12480)));
B797:
namespace\__zero24($l22);
$l22 = 0;
$l3 = 0;
$l23 = (namespace\__loadI64($l19 + 12008));
if ((($l23 === 0))) { goto B809; }
namespace\f78(($l19 + 16) & 0xFFFFFFFF, 0, 0, 0, 24, $l23, 0, 2089719357);
$l24 = (namespace\__loadI64($l19 + 12008));
$l22 = (namespace\__loadI32($l19 + 16));
$l3 = (namespace\__loadI64($l19 + 32));
B809:
namespace\__store24($l19 + 7768, $l3, 0, $l22);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B826; }
$l22 = (namespace\f74(($l19 + 7768) & 0xFFFFFFFF, 24, 2089719357));
namespace\__zero24($l22);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
continue 1;
}
B826:
$l4 = ($l19 + 7696) & 0xFFFFFFFF;
$l26 = ($l19 + 11848) & 0xFFFFFFFF;
$l6 = ($l19 + 12096) & 0xFFFFFFFF;
$l21 = ($l19 + 12144) & 0xFFFFFFFF;
$l24 = 0;
$l22 = 0;
$l16 = (namespace\__loadI32($l19 + 7768));
$l23 = (namespace\__loadI64($l19 + 7776));
$l3 = (namespace\__loadI64($l19 + 12152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l24))) { goto B852; }
$t251 = namespace\__loadI64($l19 + 12152);
if ((!(($l24 ^ \PHP_INT_MIN) < ($t251 ^ \PHP_INT_MIN)))) { goto B644; }
$l2 = ((namespace\__loadI32($l19 + 12144)) + $l22) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32((($l2 + 60) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B860; }
$t256 = namespace\__loadI32($l19 + 12096);
$l25 = (namespace\__loadI64($l19 + 12104));
F433::run(($l19 + 7688) & 0xFFFFFFFF, $l2, $l26, (($l25 === 0)) ? 1298688 : $t256, $l25);
if ((((namespace\__loadI328U($l19 + 7688)) === 0))) { goto B860; }
$t260 = namespace\f74(($l16 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 72, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t260, $l4, 72);
B860:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
B852:
$t261 = namespace\__loadI32($l19 + 12144);
$t262 = namespace\__loadI64($l19 + 12152);
$t263 = namespace\__loadI64($l19 + 12160);
F348::run($t261, $t262, $t263);
namespace\__zero24($l21);
namespace\__fill($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, 0, 128);
if ((((namespace\__loadI64($l19 + 12104)) === 0))) { goto B890; }
F434::run(($l19 + 4400) & 0xFFFFFFFF, $l26);
$l23 = (namespace\__loadI64($l19 + 4416));
$l25 = (namespace\__loadI64($l19 + 4408));
$l24 = $l25;
$l17 = (namespace\__loadI32($l19 + 4400));
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B643; }
$t270 = namespace\__loadI64($l19 + 12104);
$l2 = (namespace\__loadI32((($l22 + 24) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN)))) { goto B907; }
$l3 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l19 + 4392, $l3);
namespace\__storeI64($l19 + 4384, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 4376, (namespace\__loadI64($l22)));
if ((($l3 > 0))) { goto B921; }
if ((($l3 !== -5764607523034234880))) { goto B920; }
B921:
namespace\f73(($l19 + 4376) & 0xFFFFFFFF);
B920:
$l2 = ((namespace\__loadI32((((((namespace\__loadI32($l19 + 12096)) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B642; }
$t281 = namespace\__loadI32($l19 + 4376);
$t282 = namespace\__loadI32($l19 + 4380);
$t283 = namespace\__loadI64($l19 + 4384);
$t284 = namespace\__loadI64($l19 + 4392);
F381::run(($l19 + 4424) & 0xFFFFFFFF, $t281, $t282, $t283, $t284, $l2);
B907:
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = ($l22 + 32) & 0xFFFFFFFF;
continue 1;
}
B890:
if ((((namespace\__loadI64($l19 + 12112)) === 0))) { goto B640; }
goto B641;
B646:
namespace\f45(1044859678, 661);
namespace\__trap();
B645:
namespace\f48(1044859678, 693);
namespace\__trap();
B644:
namespace\f48(1044859678, 753);
namespace\__trap();
B643:
F435::run($l17, $l25, $l23);
if (((((int)(((namespace\__loadI64($l19 + 12112)) === 0))) === 0))) { goto B641; }
goto B640;
B642:
namespace\f45(1044859678, 807);
namespace\__trap();
B641:
namespace\f85((namespace\__loadI6432U($l19 + 12096)));
B640:
$l41 = 0;
namespace\__zero24($l6);
$l24 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l3 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l23 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l19 + 4192, (namespace\__loadI64($l19 + 7768)));
namespace\__storeI64($l19 + 4200, (namespace\__loadI64($l19 + 7776)));
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 7784)));
namespace\__storeI64($l19 + 4168, $l24);
namespace\__storeI64($l19 + 4176, $l3);
namespace\__storeI64($l19 + 4184, $l23);
namespace\__storeI64($l19 + 4232, (namespace\__loadI64($l19 + 12136)));
namespace\__storeI64($l19 + 4224, (namespace\__loadI64($l19 + 12128)));
namespace\__storeI64($l19 + 4216, (namespace\__loadI64($l19 + 12120)));
namespace\__storeI64($l19 + 12136, 0);
namespace\__storeI64($l19 + 12128, 0);
namespace\__storeI64($l19 + 12120, 0);
namespace\__storeI32($l19 + 4368, (namespace\__loadI32($l19 + 12608)));
$l24 = (namespace\__loadI64($l19 + 12584));
$l37 = ((($l19 + 2640) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l5, 312);
$l17 = 0;
namespace\__fill($__bloodpdfEngineM, $l5, 0, 312);
$l51 = ($l19 + 3864) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l51, $l1, 176);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 176);
$l16 = ($l19 + 3616) & 0xFFFFFFFF;
$l22 = ($l19 + 11256) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l16, $l22, 248);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 248);
$l3 = (namespace\__loadI64($l27));
namespace\__storeI64($l27, 0);
$l23 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l27 + 8, 0);
$l25 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l27 + 16, 0);
namespace\__storeI64($l19 + 4256, $l25);
namespace\__storeI64($l19 + 4248, $l23);
namespace\__storeI64($l19 + 4240, $l3);
$l3 = (namespace\__loadI64($l19 + 12192));
namespace\__storeI64($l19 + 12192, 0);
namespace\__storeI64($l19 + 4264, $l3);
$l3 = (namespace\__loadI64($l19 + 12200));
namespace\__storeI64($l19 + 12200, 0);
namespace\__storeI64($l19 + 4272, $l3);
$l3 = (namespace\__loadI64($l19 + 12208));
namespace\__storeI64($l19 + 12208, 0);
namespace\__storeI64($l19 + 4280, $l3);
namespace\__copy($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, ($l19 + 9360) & 0xFFFFFFFF, 664);
namespace\__fill($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, 0, 664);
$l3 = (namespace\__loadI64($l15));
namespace\__storeI64($l15, 0);
$l23 = (namespace\__loadI64($l15 + 8));
namespace\__storeI64($l15 + 8, 0);
$l25 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 16, 0);
namespace\__storeI64($l19 + 4304, (namespace\__loadI64($l19 + 12184)));
namespace\__storeI64($l19 + 4296, (namespace\__loadI64($l19 + 12176)));
namespace\__storeI64($l19 + 4288, (namespace\__loadI64($l19 + 12168)));
namespace\__storeI64($l19 + 12168, 0);
namespace\__storeI64($l19 + 12176, 0);
namespace\__storeI64($l19 + 12184, 0);
namespace\__storeI64($l19 + 4312, $l3);
namespace\__storeI64($l19 + 4320, $l23);
namespace\__storeI64($l19 + 4328, $l25);
$l52 = ($l19 + 4040) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l52, ($l19 + 4424) & 0xFFFFFFFF, 128);
namespace\__storeI64($l19 + 4360, $l24);
namespace\__storeI64($l19 + 4352, (namespace\__loadI64($l19 + 12472)));
namespace\__storeI64($l19 + 4344, (namespace\__loadI64($l19 + 12464)));
namespace\__storeI64($l19 + 4336, (namespace\__loadI64($l19 + 12456)));
namespace\__storeI64($l19 + 12456, 0);
namespace\__storeI64($l19 + 12464, 0);
namespace\__storeI64($l19 + 12472, 0);
F436::run(($l19 + 9360) & 0xFFFFFFFF);
$l4 = ($l19 + 4240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 4320)) !== 0))) { goto B1078; }
F437::run(($l19 + 9360) & 0xFFFFFFFF);
F438::run($l37);
namespace\__copy($__bloodpdfEngineM, $l37, ($l19 + 9360) & 0xFFFFFFFF, 312);
F439::run(($l19 + 9360) & 0xFFFFFFFF);
F440::run($l51);
namespace\__copy($__bloodpdfEngineM, $l51, ($l19 + 9360) & 0xFFFFFFFF, 176);
F441::run(($l19 + 9360) & 0xFFFFFFFF);
F442::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l19 + 9360) & 0xFFFFFFFF, 248);
$t318 = namespace\__loadI32($l19 + 4240);
$t319 = namespace\__loadI64($l19 + 4248);
$t320 = namespace\__loadI64($l19 + 4256);
F331::run($t318, $t319, $t320);
namespace\__zero24($l4);
B1078:
$l22 = ($l19 + 4168) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l19 + 4176));
$l2 = (F375::run($l12, $l13));
$t323 = namespace\__loadI32($l19 + 4336);
$l3 = (namespace\__loadI64($l19 + 4344));
$l7 = (F375::run((($l3 === 0)) ? 1298688 : $t323, $l3));
$l27 = (int)(($l7 > $l2));
$l3 = 0;
if ((($l24 === 0))) { goto B1111; }
F282::run($l19, 160, $l24, 3306154057);
$l41 = (namespace\__loadI64($l19 + 4176));
$l17 = (namespace\__loadI32($l19));
$l3 = (namespace\__loadI64($l19 + 8));
B1111:
$l40 = ($l19 + 4192) & 0xFFFFFFFF;
$l44 = ($l19 + 4216) & 0xFFFFFFFF;
$l53 = ($l19 + 4264) & 0xFFFFFFFF;
$l26 = ($l19 + 4288) & 0xFFFFFFFF;
$l50 = ($l19 + 4312) & 0xFFFFFFFF;
$l42 = ($l19 + 4336) & 0xFFFFFFFF;
$l48 = ($l27) ? $l7 : $l2;
$l7 = ($l24 & 0xFFFFFFFF);
$l38 = (namespace\__loadI32($l19 + 4168));
namespace\__storeI64($l22 + 8, 0);
$l54 = (namespace\__loadI64($l19 + 4184));
namespace\__storeI64($l22 + 16, 0);
namespace\__storeI64($l22, 0);
namespace\__store24($l19 + 2616, $l3, 0, $l17);
namespace\__storeI64($l19 + 2592, 0);
namespace\__storeI64($l19 + 2600, 0);
namespace\__storeI64($l19 + 2608, 0);
namespace\__storeI64($l19 + 2568, 0);
namespace\__storeI64($l19 + 2576, 0);
namespace\__storeI64($l19 + 2584, 0);
$l21 = ($l19 + 697) & 0xFFFFFFFF;
$l46 = ($l19 + 616) & 0xFFFFFFFF;
$l17 = ($l19 + 640) & 0xFFFFFFFF;
$l34 = (namespace\__loadI3216U($l19 + 290));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l41))) { goto B1156; }
$l2 = ($l20 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 728) & 0xFFFFFFFF, ($l38 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF, 920);
if ((($l54 !== 0))) { goto B1161; }
F443::run(($l19 + 728) & 0xFFFFFFFF);
B1161:
namespace\__copy($__bloodpdfEngineM, ($l19 + 1648) & 0xFFFFFFFF, ($l19 + 728) & 0xFFFFFFFF, 920);
$l24 = (namespace\__loadI64($l19 + 4200));
if (((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B1155; }
namespace\__storeI3216($l19 + 290, $l34);
namespace\f48(1653077028, 116);
namespace\__trap();
B1156:
namespace\__storeI3216($l19 + 290, $l34);
$t337 = namespace\__loadI32($l19 + 2568);
$t338 = namespace\__loadI64($l19 + 2576);
$t339 = namespace\__loadI64($l19 + 2584);
F435::run($t337, $t338, $t339);
$t340 = namespace\__loadI32($l19 + 2592);
$t341 = namespace\__loadI64($l19 + 2600);
$t342 = namespace\__loadI64($l19 + 2608);
F323::run($t340, $t341, $t342);
$t343 = namespace\__loadI32($l19 + 4192);
$t344 = namespace\__loadI64($l19 + 4200);
$t345 = namespace\__loadI64($l19 + 4208);
F444::run($t343, $t344, $t345);
namespace\__zero24($l40);
$t346 = namespace\__loadI32($l19 + 4240);
$t347 = namespace\__loadI64($l19 + 4248);
$t348 = namespace\__loadI64($l19 + 4256);
F331::run($t346, $t347, $t348);
namespace\__zero24($l4);
$t349 = namespace\__loadI32($l19 + 4264);
$t350 = namespace\__loadI64($l19 + 4272);
$t351 = namespace\__loadI64($l19 + 4280);
F445::run($t349, $t350, $t351);
namespace\__zero24($l53);
$t352 = namespace\__loadI32($l19 + 4288);
$t353 = namespace\__loadI64($l19 + 4296);
$t354 = namespace\__loadI64($l19 + 4304);
F349::run($t352, $t353, $t354);
namespace\__zero24($l26);
$t355 = namespace\__loadI32($l19 + 4312);
$t356 = namespace\__loadI64($l19 + 4320);
$t357 = namespace\__loadI64($l19 + 4328);
F326::run($t355, $t356, $t357);
namespace\__zero24($l50);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1219; }
F446::run($l18);
B1219:
$l24 = (namespace\__loadI64(0 + 1298456));
$l3 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)))) | ($l24 & -4294967296));
F447::run($l38, ($l38) ? ((($l54 === 0)) ? $l41 : 0) : $l41, $l54);
namespace\__storeI6432(0 + 1298456, $l24);
$l24 = (namespace\__loadI64($l44));
namespace\__storeI64($l44, 0);
namespace\__storeI64($l0 + 152, $l24);
$l24 = (namespace\__loadI64($l44 + 8));
namespace\__storeI64($l44 + 8, 0);
namespace\__storeI64($l0 + 160, $l24);
$l24 = (namespace\__loadI64($l44 + 16));
namespace\__storeI64($l44 + 16, 0);
namespace\__storeI64($l0 + 168, $l24);
namespace\__copy($__bloodpdfEngineM, $l0, $l52, 128);
namespace\__fill($__bloodpdfEngineM, $l52, 0, 128);
namespace\__storeI64($l0 + 192, (namespace\__loadI64($l42 + 16)));
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l42 + 8)));
namespace\__storeI64($l0 + 176, (namespace\__loadI64($l42)));
namespace\__storeI64($l42, 0);
namespace\__storeI64($l42 + 8, 0);
namespace\__storeI64($l42 + 16, 0);
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l19 + 2616)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l19 + 2624)));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l19 + 2632)));
F448::run(($l19 + 2640) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 12624) & 0xFFFFFFFF;
return;
B1155:
$l22 = (namespace\__loadI32($l19 + 4192));
if ((((namespace\__loadI64($l19 + 4208)) !== 0))) { goto B1266; }
namespace\__store24($l19 + 9360, 0, $l24, $l22);
F449::run(($l19 + 9360) & 0xFFFFFFFF, $l24, $l24);
namespace\__storeI32($l19 + 4196, 0);
namespace\__storeI64($l19 + 4208, (namespace\__loadI64($l19 + 9376)));
namespace\__storeI64($l19 + 4200, (namespace\__loadI64($l19 + 9368)));
$l22 = (namespace\__loadI32($l19 + 9360));
namespace\__storeI32($l19 + 4192, $l22);
B1266:
$l22 = ($l22 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l22));
namespace\__storeI64($l22, 0);
$l3 = (namespace\__loadI64($l22 + 8));
namespace\__storeI64($l22 + 8, 0);
$l23 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l22 + 16, 0);
namespace\__storeI64($l19 + 720, $l23);
namespace\__storeI64($l19 + 712, $l3);
namespace\__storeI64($l19 + 704, $l24);
$l24 = (namespace\__loadI64($l19 + 4272));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B1298; }
$l22 = (namespace\__loadI32($l19 + 4264));
if ((((namespace\__loadI64($l19 + 4280)) !== 0))) { goto B1305; }
namespace\__store24($l19 + 9360, 0, $l24, $l22);
F450::run(($l19 + 9360) & 0xFFFFFFFF, $l24, $l24, 3306154057);
namespace\__storeI32($l19 + 4268, 0);
namespace\__storeI64($l19 + 4280, (namespace\__loadI64($l19 + 9376)));
namespace\__storeI64($l19 + 4272, (namespace\__loadI64($l19 + 9368)));
$l22 = (namespace\__loadI32($l19 + 9360));
namespace\__storeI32($l19 + 4264, $l22);
B1305:
$l22 = ($l22 + ((($l2 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l22));
namespace\__storeI328($l22, 0);
if ((($l2 === 0))) { goto B1298; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l19 + 292, (namespace\__loadI3216U($l22 + 161)));
namespace\__storeI328($l19 + 294, (namespace\__loadI328U($l22 + 163)));
$l34 = (namespace\__loadI3216U($l22 + 166));
$l15 = (namespace\__loadI328U($l22 + 165));
$l2 = (namespace\__loadI328U($l22 + 164));
$l27 = (namespace\__loadI328U($l22 + 160));
$l6 = (namespace\__loadI32($l22 + 156));
$l5 = (namespace\__loadI32($l22 + 152));
$l1 = (namespace\__loadI32($l22 + 148));
$l8 = (namespace\__loadI32($l22 + 144));
$l31 = (namespace\__loadF64($l22 + 136));
$l32 = (namespace\__loadF64($l22 + 128));
goto B1297;
B1298:
$l8 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, 0, 120);
$l5 = 1;
$l31 = (namespace\__loadF64($l19 + 2120));
$l32 = (namespace\__loadF64($l19 + 2112));
$l1 = 0;
$l6 = 0;
$l27 = 0;
$l2 = 1;
$l15 = 0;
B1297:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__copy($__bloodpdfEngineM, ($l19 + 544) & 0xFFFFFFFF, ($l19 + 296) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l21, (namespace\__loadI3216U($l19 + 292)));
namespace\__storeI328($l21 + 2, (namespace\__loadI328U($l19 + 294)));
namespace\__storeI328($l19 + 696, $l27);
namespace\__storeI32($l19 + 692, $l6);
namespace\__storeI32($l19 + 688, $l5);
namespace\__storeI32($l19 + 684, $l1);
namespace\__storeI32($l19 + 680, $l8);
namespace\__storeF64($l19 + 672, $l31);
namespace\__storeF64($l19 + 664, $l32);
namespace\__storeI3216($l19 + 702, $l34);
namespace\__storeI328($l19 + 701, $l15);
namespace\__storeI328($l19 + 700, $l2);
$t405 = namespace\__loadI32($l19 + 640);
$t406 = namespace\__loadI64($l19 + 648);
$t407 = namespace\__loadI64($l19 + 656);
F451::run($t405, $t406, $t407);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l19 + 720)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l19 + 712)));
namespace\__storeI64($l17, (namespace\__loadI64($l19 + 704)));
$l3 = (namespace\__loadI64($l19 + 1976));
if ((($l3 !== 0))) { goto B1399; }
if (((((F346::run($l9)) & 1) === 0))) { goto B1398; }
B1399:
$l22 = ($l20 & 0xFFFFFFFF);
F452::run($l26, 0);
$l24 = (namespace\__loadI64($l19 + 2320));
if (((((int)(($l24 === 0))) === 0))) { goto B1397; }
$l39 = 0;
namespace\__zero24($l19 + 520);
$l2 = 0;
$l27 = (namespace\__loadI32($l19 + 2592));
$l43 = (namespace\__loadI64($l19 + 2600));
$l24 = 0;
goto B1396;
B1398:
if (((($l2 & 1) === 0))) { goto B1395; }
if (((($l27 & 1) === 0))) { goto B1395; }
F452::run($l26, 0);
F453::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
goto B1395;
B1397:
$l27 = (namespace\__loadI32($l19 + 2592));
$l43 = (namespace\__loadI64($l19 + 2600));
$t423 = namespace\__loadI32($l19 + 2312);
F454::run(($l19 + 520) & 0xFFFFFFFF, (($l43 === 0)) ? 1298688 : $l27, $l43, $t423, $l24);
$l39 = (namespace\__loadI64($l19 + 536));
$l2 = (namespace\__loadI32($l19 + 520));
$l24 = (namespace\__loadI64($l19 + 528));
B1396:
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l19 + 3768)));
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l19 + 3744)));
namespace\__storeI64($l19 + 496, (namespace\__loadI64($l19 + 3720)));
namespace\__storeI64($l19 + 488, (namespace\__loadI64($l19 + 3696)));
namespace\__storeI64($l19 + 480, (namespace\__loadI64($l19 + 3848)));
namespace\__storeI64($l19 + 472, (namespace\__loadI64($l19 + 3840)));
namespace\__storeI64($l19 + 464, (namespace\__loadI64($l19 + 3832)));
$l49 = (namespace\__loadI64($l19 + 4248));
$t435 = namespace\__loadI32($l19 + 1968);
$t436 = namespace\__loadI32($l19 + 2568);
$l23 = (namespace\__loadI64($l19 + 2576));
$l15 = (($l23 === 0)) ? 1298688 : $t436;
$t438 = namespace\__loadI32($l19 + 2336);
$l25 = (namespace\__loadI64($l19 + 2344));
$l6 = (($l25 === 0)) ? 1298688 : $t438;
$t440 = namespace\__loadI32($l19 + 2360);
$l36 = (namespace\__loadI64($l19 + 2368));
$l5 = (($l36 === 0)) ? 1298688 : $t440;
F455::run($l18, (($l3 === 0)) ? 1298688 : $t435, $l3, $l22, $l7, $l15, $l23, $l6, $l25, $l5, $l36, $l50, $l37, $l51, $l16, $l4, $l11);
$t442 = namespace\__loadF64($l19 + 2472);
$t443 = namespace\__loadF64($l19 + 2480);
$t444 = namespace\__loadF64($l19 + 2520);
$t445 = namespace\__loadF64($l19 + 2528);
$l1 = (int)(($l24 === 0));
$l3 = ($l1) ? $l43 : $l24;
$t446 = namespace\__loadI32($l19 + 2264);
$l43 = (namespace\__loadI64($l19 + 2272));
$t448 = namespace\__loadI32($l19 + 2288);
$l47 = (namespace\__loadI64($l19 + 2296));
$t450 = namespace\__loadI32($l19 + 4312);
$l45 = (namespace\__loadI64($l19 + 4320));
F456::run($l26, ($l19 + 728) & 0xFFFFFFFF, $t442, $t443, $t444, $t445, $l22, $l7, $l10, (($l3 === 0)) ? 1298688 : (($l1) ? $l27 : $l2), $l3, (($l43 === 0)) ? 1298688 : $t446, $l43, (($l47 === 0)) ? 1298688 : $t448, $l47, $l11, $l12, $l13, (($l45 === 0)) ? 1298688 : $t450, $l45, $l15, $l23, $l6, $l25, $l5, $l36, $l37, $l51, $l16, $l4);
F323::run($l2, $l24, $l39);
F457::run($l16, ($l19 + 464) & 0xFFFFFFFF);
F458::run($l4, $l49);
namespace\__zero24($l19 + 440);
F459::run($l14, ($l19 + 728) & 0xFFFFFFFF, $l22, $l7, $l48, $l11, $l26, ($l19 + 440) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l19 + 456));
$l43 = (namespace\__loadI64($l19 + 448));
$l24 = $l43;
$l27 = (namespace\__loadI32($l19 + 440));
$l22 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B1508; }
$l3 = (namespace\__loadI64((($l22 + 32) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI64((($l22 + 40) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI64((($l22 + 48) & 0xFFFFFFFF)));
$l31 = (namespace\__loadF64($l22));
$l32 = (namespace\__loadF64($l22 + 8));
$l28 = (namespace\__loadF64($l22 + 16));
$l35 = (namespace\__loadF64($l22 + 24));
$l2 = (F280::run($l17, 72, 3306154057));
namespace\__storeF64($l2 + 24, $l35);
namespace\__storeF64($l2 + 16, $l28);
namespace\__storeF64($l2 + 8, $l32);
namespace\__storeF64($l2, $l31);
namespace\__storeI64($l2 + 56, $l25);
namespace\__storeI64($l2 + 48, $l23);
namespace\__storeI64($l2 + 40, $l3);
namespace\__storeI32($l2 + 64, 0);
namespace\__storeI328($l2 + 32, 0);
$t464 = namespace\__loadI64($l19 + 648);
namespace\__storeI64($l19 + 648, (\is_int($v64 = $t464 + 1) ? $v64 : namespace\__add64($t464, 1)));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
B1508:
$l24 = (namespace\__loadI64(0 + 1298456));
$l3 = $l24 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)))) | ($l24 & -4294967296));
F348::run($l27, ($l27) ? ((($l36 === 0)) ? $l43 : 0) : $l43, $l36);
namespace\__storeI6432(0 + 1298456, $l24);
if ((((namespace\__loadI328U($l19 + 700)) !== 1))) { goto B1551; }
F453::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
goto B1395;
B1551:
$l24 = (namespace\__loadI64($l26));
namespace\__storeI64($l26, 0);
$l3 = (namespace\__loadI64($l26 + 8));
namespace\__storeI64($l26 + 8, 0);
$l23 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l26 + 16, 0);
namespace\__storeI64($l19 + 432, $l23);
namespace\__storeI64($l19 + 424, $l3);
namespace\__storeI64($l19 + 416, $l24);
F460::run($l46, ($l19 + 416) & 0xFFFFFFFF);
B1395:
$t471 = namespace\__loadI32($l19 + 2288);
$l24 = (namespace\__loadI64($l19 + 2296));
$t473 = namespace\__loadI32($l19 + 2360);
$l3 = (namespace\__loadI64($l19 + 2368));
F461::run(($l19 + 2592) & 0xFFFFFFFF, ($l19 + 2568) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $t471, $l24, (($l3 === 0)) ? 1298688 : $t473, $l3);
F424::run(($l19 + 1648) & 0xFFFFFFFF);
$t475 = F68::run(($l19 + 2616) & 0xFFFFFFFF, 160, 3306154057);
namespace\__copy($__bloodpdfEngineM, $t475, ($l19 + 544) & 0xFFFFFFFF, 160);
continue 1;
}
}
}
