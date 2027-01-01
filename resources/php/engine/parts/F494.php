<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F494 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 5744) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B44; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l9 + 2520) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l9 + 2512) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t4) === 0))) { goto B52; }
$l11 = (namespace\__loadI64($l9 + 2536));
goto B51;
B52:
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l12 = 424;
$l10 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((($l11 === $l10))) { goto B50; }
$l13 = ((namespace\__loadI32($l9 + 2528)) + $l12) & 0xFFFFFFFF;
$l12 = ($l12 + 440) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l13));
$t11 = namespace\__loadI64((($l13 + 4294967288) & 0xFFFFFFFF));
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t11) === 0))) { continue 1; }
break;
}
B51:
$l15 = ($l0 + 24) & 0xFFFFFFFF;
$l16 = ($l7 + 1504) & 0xFFFFFFFF;
$l17 = ($l7 + 432) & 0xFFFFFFFF;
$l18 = ($l7 + 376) & 0xFFFFFFFF;
$l19 = ($l7 + 480) & 0xFFFFFFFF;
namespace\__zero24($l7 + 1968);
namespace\__storeI64($l7 + 1944, 0);
namespace\__storeI64($l7 + 1952, 0);
namespace\__storeI64($l7 + 1960, 0);
namespace\__storeI328($l7 + 1496, 0);
$l20 = (($l4 > (0.0))) ? $l4 : (0.0);
$l21 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l22 = ($l1 + 3128) & 0xFFFFFFFF;
$l23 = ($l1 + 2176) & 0xFFFFFFFF;
$l24 = ($l7 + 3535) & 0xFFFFFFFF;
$l25 = (($l7 + 512) & 0xFFFFFFFF) | 1;
$l26 = ($l7 + 5648) & 0xFFFFFFFF;
$l27 = ((($l7 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = ((($l7 + 512) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l7 + 616) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l30 = ((($l7 + 1056) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l31 = ((($l7 + 1056) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l32 = ((($l7 + 616) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l33 = ((($l7 + 616) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l34 = ((($l7 + 1056) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l35 = 4294967292;
$l9 = 4294966856;
$l36 = ($l7 + 506) & 0xFFFFFFFF;
$l37 = ($l7 + 565) & 0xFFFFFFFF;
$l13 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l10))) { goto B122; }
$t14 = namespace\__loadI64($l1 + 264);
if (((($l8 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B121; }
namespace\f48(1285864188, 63);
namespace\__trap();
B122:
if (((($l13 & 255) !== 1))) { goto B131; }
F2133::run(($l7 + 1496) & 0xFFFFFFFF);
B131:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 1984)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 1976)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 1968)));
namespace\__storeI64($l15, (namespace\__loadI64($l7 + 1944)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l7 + 1952)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l7 + 1960)));
goto B43;
B121:
$l12 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l38 = (int)(($l10 === 0));
if (($l38)) { goto B156; }
$t25 = namespace\__loadI64($l12 + 2536);
if ((namespace\__ltu64(((\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1))), $t25))) { goto B155; }
namespace\f48(1285864188, 79);
namespace\__trap();
B156:
namespace\__storeI32($l7 + 52, 0);
$l11 = (namespace\__loadI64($l12 + 2520));
$l39 = (int)(($l11 === 0));
$l14 = ($l39) ? 0 : -5764607523034234880;
namespace\__storeI64($l7 + 64, $l14);
$t28 = namespace\__loadI32($l12 + 2504);
$l40 = (int)(($l11 < -6917529027641081856));
namespace\__storeI32($l7 + 48, ($l40) ? (($l12 + 2504) & 0xFFFFFFFF) : $t28);
$t29 = namespace\__loadI64($l12 + 2512);
$l11 = ($l40) ? (((($l11 >> 56) & 255)) & 31) : $t29;
namespace\__storeI64($l7 + 56, $l11);
if (($l39)) { goto B154; }
goto B153;
B155:
namespace\__storeI32($l7 + 52, 0);
$l39 = ((namespace\__loadI32($l12 + 2528)) + $l9) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l39 + 424) & 0xFFFFFFFF)));
$l40 = (int)(($l11 === 0));
$l14 = ($l40) ? 0 : -5764607523034234880;
namespace\__storeI64($l7 + 64, $l14);
$l41 = ($l39 + 408) & 0xFFFFFFFF;
$t33 = namespace\__loadI32($l41);
$t34 = $l41;
$l41 = (int)(($l11 < -6917529027641081856));
namespace\__storeI32($l7 + 48, ($l41) ? $t34 : $t33);
$t35 = namespace\__loadI64((($l39 + 416) & 0xFFFFFFFF));
$l11 = ($l41) ? (((($l11 >> 56) & 255)) & 31) : $t35;
namespace\__storeI64($l7 + 56, $l11);
if ((($l40 === 0))) { goto B153; }
B154:
$l39 = 1;
goto B152;
B153:
namespace\f73(($l7 + 48) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l7 + 64));
$l39 = (int)(($l14 < 1));
$l11 = (namespace\__loadI64($l7 + 56));
B152:
$l14 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l11;
if (($l39)) { goto B212; }
namespace\f64(($l7 + 48) & 0xFFFFFFFF);
B212:
if ((($l14 !== 0))) { goto B218; }
namespace\f133(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
$l12 = $l13 & 255;
$l13 = 0;
if ((($l12 !== 1))) { goto B217; }
F2133::run(($l7 + 1496) & 0xFFFFFFFF);
goto B217;
B218:
if (($l38)) { goto B233; }
$t43 = namespace\__loadI64($l12 + 2536);
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1))), $t43))) { goto B232; }
$t45 = namespace\__loadI32($l12 + 2528);
namespace\__copy($__bloodpdfEngineM, ($l7 + 72) & 0xFFFFFFFF, ($t45 + $l9) & 0xFFFFFFFF, 440);
F2134::run(($l7 + 72) & 0xFFFFFFFF);
goto B229;
B233:
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l12 + 2520)));
namespace\__storeI64($l19, (namespace\__loadI64($l12 + 2504)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l12 + 2512)));
namespace\__storeI328($l7 + 312, 0);
namespace\__storeI328($l7 + 72, 0);
namespace\__storeI328($l7 + 232, 0);
$l14 = (namespace\__loadI64($l7 + 496));
if ((($l14 > 0))) { goto B231; }
if ((($l14 === -5764607523034234880))) { goto B231; }
goto B230;
B232:
namespace\f48(1285864188, 100);
namespace\__trap();
B231:
namespace\f73($l19);
B230:
namespace\__copy($__bloodpdfEngineM, $l18, ($l12 + 1080) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l17, ($l12 + 1232) & 0xFFFFFFFF, 48);
namespace\__storeI328($l36, (namespace\__loadI328U((($l12 + 3034) & 0xFFFFFFFF))));
namespace\__storeI3216($l7 + 504, (namespace\__loadI3216U($l12 + 3032)));
namespace\__storeI328($l7 + 508, (namespace\__loadI328U($l12 + 3109)));
namespace\__storeI328($l7 + 507, (namespace\__loadI328U($l12 + 3110)));
B229:
namespace\__copy($__bloodpdfEngineM, ($l7 + 1056) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF, 440);
if (((($l13 & 255) === 0))) { goto B279; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 616) & 0xFFFFFFFF, $l16, 440);
$l14 = (namespace\__loadI64($l7 + 1480));
$t58 = namespace\__loadI64($l7 + 1472);
$l12 = (int)(($l14 < -6917529027641081856));
$l11 = ($l12) ? (((($l14 >> 56) & 255)) & 31) : $t58;
$l14 = (namespace\__loadI64($l7 + 1040));
$t60 = namespace\__loadI64($l7 + 1032);
$l13 = (int)(($l14 < -6917529027641081856));
if ((($l11 !== (($l13) ? (((($l14 >> 56) & 255)) & 31) : $t60)))) { goto B283; }
if ((($l11 === 0))) { goto B295; }
$t63 = namespace\__loadI32($l7 + 1464);
$t64 = namespace\__loadI32($l7 + 1024);
if (((namespace\f21(($l12) ? $l34 : $t63, ($l13) ? $l33 : $t64, ($l11 & 0xFFFFFFFF))))) { goto B283; }
B295:
$t67 = namespace\__loadI328U($l7 + 1491);
$t68 = namespace\__loadI328U($l7 + 1051);
if ((($t67 !== $t68))) { goto B283; }
$t70 = namespace\__loadI328U($l7 + 1408);
$t71 = namespace\__loadI328U($l7 + 968);
if ((($t70 !== $t71))) { goto B283; }
if (((((F164::run($l31, $l32)) & 1) === 0))) { goto B283; }
$l12 = (F164::run($l30, $l29));
F1065::run($l16);
if (((($l12 & 1) === 0))) { goto B279; }
$l14 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if (((($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B321; }
$t78 = namespace\__loadI64($l7 + 1952);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B320; }
$l12 = (namespace\__loadI32($l7 + 1944));
if ((((namespace\__loadI32((($l12 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 4294967295))) { goto B279; }
$t83 = namespace\__loadI32((($l12 + $l35) & 0xFFFFFFFF));
namespace\f133(($l7 + 1944) & 0xFFFFFFFF, $t83);
goto B278;
B321:
namespace\f45(1285864188, 164);
namespace\__trap();
B320:
namespace\f48(1285864188, 162);
namespace\__trap();
B283:
F1065::run($l16);
B279:
$l42 = $l5;
$l43 = $l20;
$t85 = (namespace\__loadI328U($l7 + 1491));
if ($t85 === 0) { goto B347; } elseif ($t85 === 1) { goto B349; } elseif ($t85 === 2) { goto B348; } else { goto B347; }
B349:
$t86 = namespace\__loadF64($l6 + 88);
$t87 = namespace\__loadF64($l6 + 72);
$l43 = ($l4 - $t86) - $t87;
if (((((int)(($l43 >= (0.0)))) === 0))) { goto B355; }
if ((($l43 != (0.0)))) { goto B354; }
B355:
$l43 = 0.0;
B354:
$t90 = namespace\__loadF64($l6 + 64);
$t91 = namespace\__loadF64($l6 + 80);
$l42 = ($l5 - $t90) - $t91;
goto B347;
B348:
$t92 = namespace\__loadF64($l6 + 88);
$t93 = namespace\__loadF64($l6 + 72);
$t94 = namespace\__loadF64($l6 + 56);
$t95 = namespace\__loadF64($l6 + 40);
$l43 = ((($l4 - $t92) - $t93) - $t94) - $t95;
if (((((int)(($l43 >= (0.0)))) === 0))) { goto B372; }
if ((($l43 != (0.0)))) { goto B371; }
B372:
$l43 = 0.0;
B371:
$t98 = namespace\__loadF64($l6 + 64);
$t99 = namespace\__loadF64($l6 + 80);
$t100 = namespace\__loadF64($l6 + 32);
$t101 = namespace\__loadF64($l6 + 48);
$l42 = ((($l5 - $t98) - $t99) - $t100) - $t101;
B347:
if (((((int)(($l42 >= (0.0)))) === 0))) { goto B392; }
if ((($l42 != (0.0)))) { goto B391; }
B392:
$l42 = 0.0;
B391:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5320) & 0xFFFFFFFF, 0, 288);
$l11 = (F378::run($l23, $l34));
$l14 = $l11 & 255;
if ((($l14 !== 0))) { goto B408; }
F1382::run(($l7 + 5632) & 0xFFFFFFFF, $l1, $l34, 1);
if ((((namespace\__loadI328U($l7 + 5632)) === 0))) { goto B406; }
$t109 = (namespace\__loadI328U($l7 + 5640));
if ($t109 === 0) { goto B419; } elseif ($t109 === 1) { goto B420; } else { goto B418; }
B420:
namespace\__storeI64($l7 + 5624, (namespace\__loadI64($l26 + 16)));
namespace\__storeI64($l7 + 5616, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l7 + 5608, (namespace\__loadI64($l26)));
F1384::run(($l7 + 5320) & 0xFFFFFFFF, ($l7 + 5608) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 5624)) < 1))) { goto B432; }
namespace\f64(($l7 + 5608) & 0xFFFFFFFF);
B432:
namespace\__copy($__bloodpdfEngineM, ($l7 + 5040) & 0xFFFFFFFF, ($l7 + 5320) & 0xFFFFFFFF, 280);
$l14 = (namespace\__loadI64($l7 + 5600));
if (((($l14 & 255) !== 1))) { goto B439; }
$l12 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1385::run(($l7 + 3528) & 0xFFFFFFFF, ($l7 + 5040) & 0xFFFFFFFF, $l12, 1);
$l44 = (namespace\__loadF64($l7 + 5024));
$l13 = (F2135::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1246992));
$l39 = (F2135::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1240312));
$l38 = (namespace\__loadI328U($l7 + 1408));
if ((((($l13 | $l39) & 1) === 0))) { goto B407; }
if (($l38 & 255)) { goto B407; }
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
goto B406;
B439:
F337::run(($l7 + 5040) & 0xFFFFFFFF);
goto B406;
B419:
namespace\__storeI64($l7 + 3472, (namespace\__loadI64($l34)));
namespace\__storeI64($l7 + 3480, (namespace\__loadI64($l34 + 8)));
$l14 = (namespace\__loadI64($l34 + 16));
namespace\__storeI64($l7 + 3488, $l14);
$l12 = (namespace\__loadI32($l7 + 5720));
if ((($l14 > 0))) { goto B405; }
if ((($l14 === -5764607523034234880))) { goto B405; }
goto B404;
B418:
F286::run($l27);
goto B406;
B408:
if ((($l14 !== 1))) { goto B406; }
$l12 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B403;
B407:
$l45 = (namespace\__loadF64($l7 + 5016));
$t132 = ((namespace\__loadI328U($l7 + 5033))) ? $l45 : (($l39 & 1) ? (0.0) : $l42);
$l39 = (int)(($l44 > (0.001)));
$l45 = ($l39) ? $l45 : $t132;
$l44 = (namespace\__loadF64($l7 + 5008));
$t134 = namespace\__loadI328U($l7 + 5032);
$l44 = ($l39) ? $l44 : (($t134) ? $l44 : (($l13 & 1) ? (0.0) : $l43));
if (($l39)) { goto B500; }
$l13 = $l38 & 255;
if (($l13)) { goto B499; }
B500:
F1037::run($l7, $l31, $l43, $l42, $l44, $l45);
$l42 = (namespace\__loadF64($l7 + 8));
$l43 = (namespace\__loadF64($l7));
goto B498;
B499:
if ((($l13 !== 3))) { goto B498; }
namespace\f508(($l7 + 32) & 0xFFFFFFFF, $l31, $l43);
namespace\f508(($l7 + 16) & 0xFFFFFFFF, $l30, $l42);
$t140 = namespace\__loadF64($l7 + 40);
$l43 = (((namespace\__loadI64($l7 + 32)) === 0)) ? $l44 : $t140;
if (((((int)(((namespace\__loadI64($l7 + 16)) === 0))) === 0))) { goto B521; }
$l42 = $l45;
goto B498;
B521:
$t144 = namespace\__loadI64($l7 + 24);
$l42 = \unpack('e', \pack('q', $t144))[1];
B498:
if ((($l43 <= (0.0)))) { goto B531; }
if ((($l42 <= (0.0)))) { goto B531; }
namespace\__storeI64($l7 + 3504, 0);
namespace\__storeI64($l7 + 3496, 0);
namespace\__storeF64($l7 + 3520, $l42);
namespace\__storeF64($l7 + 3512, $l43);
namespace\__copy($__bloodpdfEngineM, ($l7 + 1992) & 0xFFFFFFFF, ($l7 + 3528) & 0xFFFFFFFF, 1480);
namespace\__storeI328($l7 + 3528, 0);
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F1387::run($l28, $l1, $l2, ($l7 + 5040) & 0xFFFFFFFF, $l12, ($l7 + 3496) & 0xFFFFFFFF, 4278190080, ($l7 + 1992) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
namespace\__storeI648((((($l7 + 512) & 0xFFFFFFFF) + 55) & 0xFFFFFFFF), 0);
namespace\__storeI6416($l37, 0);
namespace\__storeI6432($l7 + 561, 0);
namespace\__storeI328($l7 + 560, 0);
namespace\__storeF64($l7 + 552, $l42);
namespace\__storeF64($l7 + 544, $l43);
namespace\__storeI328($l7 + 512, 1);
namespace\__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l25, 55);
goto B402;
B531:
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
B406:
namespace\__storeI328($l7 + 512, 0);
goto B401;
B405:
namespace\f73(($l7 + 3472) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l7 + 3488));
B404:
$t148 = namespace\__loadI32($l7 + 3472);
$t149 = namespace\__loadI32($l7 + 3476);
$t150 = namespace\__loadI64($l7 + 3480);
F381::run($l23, $t148, $t149, $t150, $l14, $l12);
F621::run($l22, $l26);
B403:
$t151 = namespace\__loadI32($l1 + 3128);
$l14 = (namespace\__loadI64($l1 + 3136));
F1106::run(($l7 + 512) & 0xFFFFFFFF, $l12, $l31, $l43, $l42, (($l14 === 0)) ? 1298688 : $t151, $l14);
$l12 = (namespace\__loadI328U($l7 + 512));
namespace\__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l25, 55);
if ((($l12 === 0))) { goto B401; }
B402:
namespace\__copy($__bloodpdfEngineM, ($l7 + 568) & 0xFFFFFFFF, $l24, 48);
$t155 = namespace\__loadI32($l7 + 1976);
namespace\f133(($l7 + 1944) & 0xFFFFFFFF, $t155);
$t156 = namespace\f74(($l7 + 1968) & 0xFFFFFFFF, 48, 2571728377);
namespace\__copy($__bloodpdfEngineM, $t156, ($l7 + 568) & 0xFFFFFFFF, 48);
goto B278;
B401:
namespace\f133(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
B278:
namespace\__copy($__bloodpdfEngineM, $l16, ($l7 + 1056) & 0xFFFFFFFF, 440);
$l13 = 1;
B217:
namespace\__storeI328($l7 + 1496, $l13);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 440) & 0xFFFFFFFF;
$l35 = ($l35 + 4) & 0xFFFFFFFF;
continue 1;
}
B50:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
goto B43;
B44:
namespace\f48(1285864188, 1);
namespace\__trap();
B43:
$__bloodpdfEngineG0 = ($l7 + 5744) & 0xFFFFFFFF;
}
}
