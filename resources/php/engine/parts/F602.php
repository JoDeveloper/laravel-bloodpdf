<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F602 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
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
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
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
$l70 = 0.0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 10880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
namespace\__storeI3216($l11 + 568, 0);
namespace\__zero24($l11 + 544);
namespace\__fill($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, 0, 144);
if ((((namespace\__loadI328U($l0 + 3271)) === 1))) { goto B103; }
namespace\__storeI64($l11 + 684, 0);
namespace\__storeI32($l11 + 680, 1098060);
namespace\__storeI64($l11 + 692, 0);
$l12 = 0;
namespace\__storeI32($l11 + 700, 0);
if ((((namespace\__loadI328U($l1)) === 0))) { goto B103; }
$t4 = namespace\__loadI64($l0 + 1568);
$l13 = (namespace\__loadI32($l1 + 92));
$l14 = $l13;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B121; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) !== 2))) { goto B128; }
$l12 = 0;
F603::run($l0, $l1, $l2, 0, 0.0, $l6, $l7, $l8, $l9, $l10);
goto B103;
B128:
$l15 = (namespace\__loadI328U($l1 + 110));
$l16 = 0;
$l17 = ($l1 + 8) & 0xFFFFFFFF;
$l18 = ($l0 + 1304) & 0xFFFFFFFF;
$l19 = (F604::run($l17, $l18, 0));
$l20 = (F605::run($l17, $l18, 0));
$t13 = namespace\__loadI64($l0 + 1568);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B149; }
$l12 = ((namespace\__loadI32($l0 + 1560)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l12 + 2996));
$l22 = (namespace\__loadI32((($l12 + 3000) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U($l12 + 3085));
$l24 = (namespace\__loadI64($l12 + 2872));
$l25 = (namespace\__loadI328U($l12 + 3070));
$l26 = (namespace\__loadI328U($l12 + 3084));
if (((F169::run($l12)) & 1)) { goto B167; }
if ((((namespace\__loadI64((($l12 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B167; }
if (((F588::run($l12)) & 1)) { goto B167; }
if (((namespace\__loadI328U((($l12 + 3038) & 0xFFFFFFFF))))) { goto B167; }
if ((((namespace\__loadF64((($l12 + 2792) & 0xFFFFFFFF))) < (0.999)))) { goto B167; }
$l16 = 1;
B167:
$l19 = $l19 & 255;
$l27 = $l20 & 255;
$l28 = (namespace\__loadF64($l1 + 32));
$l29 = (F606::run($l12));
$t34 = namespace\__loadI32($l1 + 96);
$l20 = ($l0 + 2144) & 0xFFFFFFFF;
$l30 = (F607::run($t34, $l20));
$l31 = (namespace\__loadF64($l0 + 3208));
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 === 4294967295))) { goto B198; }
$t39 = namespace\__loadI64($l0 + 2624);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B198; }
$l32 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2616)) + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF)));
if ((($l32 > (0.5)))) { goto B197; }
B198:
$l32 = $l31;
B197:
$l33 = (F466::run($l19));
$l34 = (F466::run($l27));
$l35 = (namespace\__loadI64($l0 + 1568));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B148; }
$l36 = 0;
$l37 = (namespace\__loadI32($l0 + 1560));
if ((((namespace\__loadI328U((((($l37 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))) === 0))) { goto B224; }
$l38 = 1;
goto B223;
B224:
$l38 = 1;
$t51 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t51 === 0) { goto B223; } elseif ($t51 === 1) { goto B234; } elseif ($t51 === 2) { goto B223; } else { goto B234; }
B234:
$l38 = 1;
if (((F608::run($l17, $l18)) & 1)) { goto B223; }
$l36 = ($l35 & 0xFFFFFFFF);
$l13 = (namespace\__loadI32($l1 + 92));
$l39 = 0;
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = $l13;
if ((($l40 >= $l36))) { goto B147; }
if ((($l39 === 32))) { goto B256; }
$l14 = (namespace\__loadI64((($l12 + 40) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B256; }
if (((namespace\__loadI3216U($l12 + 100)))) { goto B256; }
$l12 = (namespace\__loadI32($l12 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B249; }
$l13 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((($l13 >= $l36))) { goto B146; }
$l38 = ($l37 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l38 + 3036)) & 6) === 2))) { goto B276; }
if (((namespace\__loadI328U($l38 + 3087)))) { goto B276; }
if (((((F608::run($l12, $l18)) & 1) === 0))) { goto B255; }
B276:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
B256:
$l12 = ($l37 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l12 + 2352) & 0xFFFFFFFF)));
namespace\__storeI64($l11 + 5128, $l14);
namespace\__storeI64($l11 + 5120, (namespace\__loadI64((($l12 + 2344) & 0xFFFFFFFF))));
namespace\__storeI64($l11 + 5112, (namespace\__loadI64((($l12 + 2336) & 0xFFFFFFFF))));
$l12 = ($l11 + 5112) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B302; }
if ((($l14 !== -5764607523034234880))) { goto B247; }
B302:
namespace\f73(($l11 + 5112) & 0xFFFFFFFF);
goto B248;
B255:
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$t77 = ((namespace\__loadI328U($l12 + 102)) + 4294967295) & 0xFFFFFFFF;
if ($t77 === 0) { goto B312; } elseif ($t77 === 1) { continue 1; } elseif ($t77 === 2) { goto B312; } else { continue 1; }
B312:
break;
}
$l12 = ($l37 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l12 + 2352) & 0xFFFFFFFF)));
namespace\__storeI64($l11 + 5128, $l14);
namespace\__storeI64($l11 + 5120, (namespace\__loadI64((($l12 + 2344) & 0xFFFFFFFF))));
namespace\__storeI64($l11 + 5112, (namespace\__loadI64((($l12 + 2336) & 0xFFFFFFFF))));
$l12 = ($l11 + 5112) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B328; }
if ((($l14 !== -5764607523034234880))) { goto B247; }
B328:
namespace\f73(($l11 + 5112) & 0xFFFFFFFF);
goto B248;
B249:
$l12 = ($l37 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l12 + 2352) & 0xFFFFFFFF)));
namespace\__storeI64($l11 + 5128, $l14);
namespace\__storeI64($l11 + 5120, (namespace\__loadI64((($l12 + 2344) & 0xFFFFFFFF))));
namespace\__storeI64($l11 + 5112, (namespace\__loadI64((($l12 + 2336) & 0xFFFFFFFF))));
$l12 = ($l11 + 5112) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B346; }
if ((($l14 !== -5764607523034234880))) { goto B247; }
B346:
namespace\f73(($l11 + 5112) & 0xFFFFFFFF);
B248:
$l14 = (namespace\__loadI64($l11 + 5128));
B247:
namespace\__storeI64($l11 + 688, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l11 + 680, (namespace\__loadI64($l12)));
namespace\__storeI64($l11 + 696, $l14);
F609::run($l0, ($l11 + 680) & 0xFFFFFFFF);
$l38 = (int)(($l14 < 1));
$l36 = 1;
B223:
F610::run($l0, $l19);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { goto B367; }
$l12 = 0;
if (($l38)) { goto B103; }
namespace\f64(($l11 + 680) & 0xFFFFFFFF);
goto B103;
B367:
$t94 = namespace\__loadI32($l4);
$l41 = (namespace\__loadI64($l4 + 8));
$l42 = (($l41 === 0)) ? 1299392 : $t94;
if (((((F611::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10)) & 1) === 0))) { goto B377; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B377; }
$t100 = namespace\__loadI64($l0 + 2648);
$l12 = (namespace\__loadI32($l0 + 3224));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t100 ^ \PHP_INT_MIN)))) { goto B120; }
$l31 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l12 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 === 4294967295))) { goto B397; }
$t107 = namespace\__loadI64($l0 + 2624);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B397; }
$l32 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2616)) + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF)));
if ((($l32 > (0.5)))) { goto B396; }
B397:
$l32 = $l31;
B396:
$l30 = (F607::run((namespace\__loadI32($l1 + 96)), $l20));
B377:
$l40 = ($l0 + 2616) & 0xFFFFFFFF;
if ((((($l33 | $l34) & 1) === 0))) { goto B421; }
$l12 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l12 === 0))) { goto B419; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 576) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
if (((($l33 & 1) === 0))) { goto B430; }
F452::run(($l11 + 576) & 0xFFFFFFFF, $l18, 0);
B430:
if (((($l34 & 1) === 0))) { goto B435; }
F612::run(($l11 + 576) & 0xFFFFFFFF, $l18, 0);
B435:
$l12 = ($l1 + 1) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 144) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B442; }
F613::run($l1);
B442:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l12, ($l11 + 137) & 0xFFFFFFFF, 111);
goto B420;
B421:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B419; }
B420:
$l28 = (namespace\__loadF64($l1 + 32));
$l39 = (namespace\__loadI32($l1 + 92));
$l43 = $l39;
if ((($l15 === 4))) { goto B418; }
goto B116;
B419:
$l12 = 1;
$l33 = 0;
if (($l38)) { goto B117; }
namespace\f64(($l11 + 680) & 0xFFFFFFFF);
goto B117;
B418:
$l14 = (namespace\__loadI64($l0 + 1568));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B119; }
$l37 = (namespace\__loadI32($l0 + 1560));
if (((namespace\__loadI328U((((($l37 + ((($l39 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3038) & 0xFFFFFFFF))))) { goto B116; }
if (((($l25 & 255) < 2))) { goto B116; }
$l34 = ((namespace\__loadI32($l1 + 40)) + 84) & 0xFFFFFFFF;
$l33 = ($l14 & 0xFFFFFFFF);
$l44 = (namespace\__loadF64($l1 + 16));
$l35 = (namespace\__loadI64($l1 + 48));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l34 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l13;
if ((($l35 === $l14))) { goto B116; }
$l19 = (namespace\__loadI32($l12));
if ((($l19 >= $l33))) { goto B118; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l13 = ($l12 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l37 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) > 1))) { continue 1; }
break;
}
$l12 = ($l12 + 4294967212) & 0xFFFFFFFF;
$t141 = namespace\__loadF64($l12 + 8);
$t142 = namespace\__loadF64($l12 + 24);
$l31 = ($t141 + $t142) - $l44;
if ((($l28 > $l31))) { continue 1; }
if ((($l31 != $l31))) { continue 1; }
$l28 = (($l28 == $l31)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1]) : $l31;
continue 1;
}
B149:
namespace\f48(1903025958, 116);
namespace\__trap();
B148:
namespace\f48(1903025958, 262);
namespace\__trap();
B147:
namespace\f48(1966535251, 5);
namespace\__trap();
B146:
namespace\f48(1966535251, 42);
namespace\__trap();
B121:
namespace\f48(1903025958, 70);
namespace\__trap();
B120:
namespace\f48(1903025958, 326);
namespace\__trap();
B119:
namespace\f48(1903025958, 396);
namespace\__trap();
B118:
namespace\f48(1903025958, 413);
namespace\__trap();
B117:
$l34 = 0;
$l39 = 0;
$l45 = 1;
$l37 = 0;
goto B115;
B116:
$l34 = 0;
$l37 = 0;
$l45 = (int)(((namespace\__loadI64($l1 + 48)) === 0));
if (((($l16 & ($l45 & ((int)(($l15 === 0))))) !== 1))) { goto B558; }
$l37 = 1;
if ((((namespace\__loadI3216U($l1 + 108)) === 0))) { goto B558; }
$l37 = 0;
$t149 = namespace\__loadI328U($l0 + 3273);
if ((((($l29 | $t149) & 1) === 0))) { goto B558; }
$t151 = namespace\__loadI64($l0 + 1568);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t151 ^ \PHP_INT_MIN)))) { goto B557; }
$l12 = ((namespace\__loadI32($l0 + 1560)) + ((($l39 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 3050)) !== 1))) { goto B575; }
$t156 = namespace\__loadF64($l12 + 2808);
$t157 = namespace\__loadF64($l12 + 2816);
$l31 = $t156 * $t157;
goto B574;
B575:
$l31 = (namespace\__loadF64($l12 + 2816));
B574:
$t159 = namespace\__loadI64($l0 + 2280);
$l12 = (namespace\__loadI32($l1 + 96));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t159 ^ \PHP_INT_MIN)))) { goto B556; }
$l37 = 0;
$l12 = ((namespace\__loadI32($l0 + 2272)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t163 = namespace\__loadF64($l12 + 48);
$t164 = namespace\__loadF64($l12 + 80);
$t165 = namespace\__loadF64($l12 + 32);
$t166 = namespace\__loadF64($l12 + 64);
if (((((int)(($l28 > (($t163 + ($t164 + ($l31 + ($t165 + $t166)))) + (0.02))))) === 0))) { goto B558; }
$l37 = 1;
B558:
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 !== 4294967295))) { goto B606; }
$l39 = 0;
goto B605;
B606:
$l39 = 0;
$t170 = namespace\__loadI64($l0 + 2624);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN)))) { goto B605; }
$l34 = 1;
$t172 = namespace\__loadI32($l40);
$l12 = (($l12 * 696) & 0xFFFFFFFF);
$l13 = ($t172 + $l12) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l13 + 464) & 0xFFFFFFFF))) !== 0))) { goto B619; }
$l34 = (int)(((namespace\__loadI64((($l13 + 488) & 0xFFFFFFFF))) !== 0));
B619:
$t177 = namespace\__loadI32((((((namespace\__loadI32($l40)) + $l12) & 0xFFFFFFFF) + 660) & 0xFFFFFFFF));
$l39 = $l16 & ((int)(($t177 > 1)));
B605:
$l33 = (F614::run($l17));
if ((($l36 === 0))) { goto B635; }
namespace\__storeI64($l11 + 264, (namespace\__loadI64($l11 + 696)));
namespace\__storeI64($l11 + 256, (namespace\__loadI64($l11 + 688)));
namespace\__storeI64($l11 + 248, (namespace\__loadI64($l11 + 680)));
goto B554;
B635:
if (($l38)) { goto B646; }
namespace\f64(($l11 + 680) & 0xFFFFFFFF);
B646:
$l14 = (namespace\__loadI64($l0 + 2704));
namespace\__storeI64($l11 + 264, $l14);
namespace\__storeI64($l11 + 256, (namespace\__loadI64($l0 + 2696)));
namespace\__storeI64($l11 + 248, (namespace\__loadI64($l0 + 2688)));
if ((($l14 > 0))) { goto B555; }
if ((($l14 === -5764607523034234880))) { goto B555; }
goto B554;
B557:
namespace\f48(1903025958, 477);
namespace\__trap();
B556:
namespace\f48(1903025958, 486);
namespace\__trap();
B555:
namespace\f73(($l11 + 248) & 0xFFFFFFFF);
B554:
$l14 = (namespace\__loadI64($l11 + 264));
$l12 = (F615::run($l17, $l18, ($l11 + 248) & 0xFFFFFFFF));
if ((($l14 < 1))) { goto B676; }
namespace\f64(($l11 + 248) & 0xFFFFFFFF);
B676:
$l12 = $l12 ^ 1;
B115:
if ((((namespace\__loadI328U($l0 + 3270)) !== 1))) { goto B683; }
if (((((namespace\__loadI328U($l0 + 3272)) & 1) === 0))) { goto B683; }
namespace\__storeI328($l0 + 3272, 0);
$t196 = namespace\f464($l0);
if (((((int)(($l30 <= $t196))) === 0))) { goto B683; }
$t198 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l30 + $t198);
B683:
$l31 = (namespace\f464($l0));
$l46 = (F451::run($l0));
$l13 = 0;
if (((((int)(((namespace\__loadI64($l0 + 3032)) === 0))) === 0))) { goto B710; }
$l44 = 0.0;
$l38 = 0;
goto B709;
B710:
$t203 = namespace\__loadI64($l0 + 2648);
$l19 = (namespace\__loadI32($l0 + 3224));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN)))) { goto B708; }
$l19 = ((namespace\__loadI32($l0 + 2640)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t207 = namespace\__loadF64($l19 + 888);
$t208 = namespace\__loadF64($l19 + 896);
$t209 = namespace\__loadI64($l19 + 744);
F616::run(($l11 + 5112) & 0xFFFFFFFF, $l0, $l1, $t207, $t208, $t209);
$l38 = (namespace\__loadI328U($l11 + 5136));
$l44 = 0.0;
$t211 = namespace\__loadF64($l11 + 5112);
$t212 = namespace\__loadF64($l19 + 888);
$l30 = $t211 - $t212;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B709; }
$l44 = $l30;
if ((($l30 != (0.0)))) { goto B709; }
$l44 = 0.0;
B709:
$l30 = $l31 + (0.02);
$l19 = $l12 ^ 1;
if (($l19 & 1)) { goto B743; }
if (((((int)(($l28 <= $l30))) === 0))) { goto B743; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B743; }
$t219 = namespace\__loadF64($l1 + 16);
$l13 = (F617::run($l0, $l17, $l31 + $t219));
B743:
$l44 = $l28 + $l44;
if ((($l13 | $l19) & 1)) { goto B757; }
if (((((int)(($l44 <= $l30))) === 0))) { goto B757; }
F618::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B702; }
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B757:
$l16 = (namespace\__loadI328U($l0 + 3270));
if ((((($l33 & ($l12 & $l38)) & 1) === 0))) { goto B770; }
if (($l16 & 1)) { goto B770; }
if (((((int)(($l44 <= ($l46 + (0.02))))) === 0))) { goto B770; }
F467::run($l0);
F618::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B702; }
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B770:
if ((($l19 | $l16) & 1)) { goto B703; }
$t230 = namespace\__loadF64($l0 + 3144);
$t231 = namespace\__loadF64($l0 + 3152);
if (((((int)(($t230 > ($t231 + (0.02))))) === 0))) { goto B703; }
if ((($l28 > $l30))) { goto B790; }
if (((($l13 & 1) === 0))) { goto B704; }
$t235 = namespace\__loadI64($l0 + 2648);
$l19 = (namespace\__loadI32($l0 + 3224));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t235 ^ \PHP_INT_MIN)))) { goto B707; }
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) === 0))) { goto B790; }
$l13 = 1;
goto B703;
B790:
if (((($l26 & 255) === 2))) { goto B807; }
if ((((namespace\__loadI328U($l1)) === 0))) { goto B703; }
$t244 = namespace\__loadI64($l0 + 2648);
$l19 = (namespace\__loadI32($l0 + 3224));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t244 ^ \PHP_INT_MIN)))) { goto B706; }
if ((((namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) { goto B703; }
if (((((F619::run($l17, $l31, $l18, $l20, 0)) & 1) === 0))) { goto B703; }
if (((F619::run($l17, $l46, $l18, $l20, 0)) & 1)) { goto B703; }
B807:
F467::run($l0);
if (((((F611::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10)) & 1) === 0))) { goto B830; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B830; }
$t258 = namespace\__loadI64($l0 + 2648);
$l13 = (namespace\__loadI32($l0 + 3224));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t258 ^ \PHP_INT_MIN)))) { goto B705; }
$l28 = (namespace\__loadF64($l1 + 32));
$l32 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32($l1 + 100));
if ((($l13 === 4294967295))) { goto B830; }
$t266 = namespace\__loadI64($l0 + 2624);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t266 ^ \PHP_INT_MIN)))) { goto B830; }
$l31 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2616)) + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF)));
if (((((int)(($l31 > (0.5)))) === 0))) { goto B830; }
$l32 = $l31;
B830:
$l31 = (namespace\f464($l0));
$l46 = (F451::run($l0));
$l30 = $l31 + (0.02);
if (((((int)(($l28 <= $l30))) === 0))) { goto B865; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B865; }
$l13 = 1;
$t276 = namespace\__loadF64($l1 + 16);
if (((F617::run($l0, $l17, $l31 + $t276)) & 1)) { goto B703; }
B865:
$t279 = F620::run($l0, $l1);
if (((((int)((($l28 + $t279) <= $l30))) === 0))) { goto B704; }
F618::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B702; }
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B708:
namespace\f48(1903025958, 641);
namespace\__trap();
B707:
namespace\f48(1903025958, 790);
namespace\__trap();
B706:
namespace\f48(1903025958, 808);
namespace\__trap();
B705:
namespace\f48(1903025958, 864);
namespace\__trap();
B704:
$l13 = 0;
B703:
if ((($l37 === 0))) { goto B906; }
$l30 = $l31 + (0.02);
if (((((int)(($l28 > $l30))) === 0))) { goto B906; }
$l19 = (namespace\__loadI32($l0 + 3236));
$l37 = ($l19 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l37 < $l19))) { goto B903; }
if ((($l37 > 255))) { goto B906; }
$l44 = $l46 + (0.02);
if (((($l26 & 255) !== 2))) { goto B920; }
if (((((int)(($l28 > $l44))) === 0))) { goto B906; }
B920:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B926; }
if (((((namespace\__loadI3216U($l1 + 108)) & 65535) === 0))) { goto B926; }
$t293 = namespace\__loadI64($l0 + 1568);
$l19 = (namespace\__loadI32($l1 + 92));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t293 ^ \PHP_INT_MIN)))) { goto B904; }
$l19 = ((namespace\__loadI32($l0 + 1560)) + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 3050)) !== 1))) { goto B939; }
$t299 = namespace\__loadF64($l19 + 2808);
$t300 = namespace\__loadF64($l19 + 2816);
$l47 = $t299 * $t300;
goto B938;
B939:
$l47 = (namespace\__loadF64($l19 + 2816));
B938:
$t302 = namespace\__loadI64($l0 + 2280);
$l19 = (namespace\__loadI32($l1 + 96));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t302 ^ \PHP_INT_MIN)))) { goto B905; }
$l19 = ((namespace\__loadI32($l0 + 2272)) + ((($l19 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t306 = namespace\__loadF64($l19 + 32);
$t307 = namespace\__loadF64($l19 + 64);
if (((((int)((($l47 + ($t306 + $t307)) > $l30))) === 0))) { goto B926; }
if (((((int)(($l28 > $l44))) === 0))) { goto B906; }
if (((namespace\__loadI328U($l0 + 3270)))) { goto B926; }
F467::run($l0);
B926:
F621::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B906:
$l19 = (namespace\__loadI32($l0 + 3236));
$l37 = ($l19 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l37 < $l19))) { goto B975; }
if ((($l37 > 255))) { goto B982; }
$t315 = F622::run($l15);
if ((($l45 | $t315) & 1)) { goto B982; }
if ((($l12 & ($l13 ^ 4294967295)) & 1)) { goto B989; }
$l30 = $l46 + (0.02);
goto B988;
B989:
$l30 = $l46 + (0.02);
if (((($l26 & 255) !== 2))) { goto B988; }
if ((($l28 <= $l30))) { goto B982; }
B988:
if (((($l34 & ((int)(($l28 <= $l30)))) !== 1))) { goto B981; }
B982:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B1004; }
if (((((int)(($l28 > ($l31 + (0.02))))) === 0))) { goto B1004; }
F467::run($l0);
$t324 = F611::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10);
B1004:
F618::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B702; }
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B981:
if ((($l39 === 0))) { goto B902; }
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B901; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 704) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, 0, 111);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, 0, 111);
$l14 = (namespace\__loadI64($l0 + 2624));
$l1 = (namespace\__loadI32($l11 + 796));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1030; }
$t332 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32($l11 + 788));
if (((($l5 ^ \PHP_INT_MIN) < ($t332 ^ \PHP_INT_MIN)))) { goto B1037; }
namespace\f48(592564970, 30);
namespace\__trap();
B1037:
$t335 = namespace\__loadI64($l0 + 2280);
$l3 = (namespace\__loadI32($l11 + 792));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t335 ^ \PHP_INT_MIN)))) { goto B1046; }
$l13 = (namespace\__loadI32($l0 + 2616));
$l1 = ($l13 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l1 + 660) & 0xFFFFFFFF)));
$l48 = (namespace\__loadF64($l1 + 568));
$l49 = (namespace\__loadF64($l1 + 560));
$l1 = ((namespace\__loadI32($l0 + 1560)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI328U($l1 + 3104));
$l5 = (namespace\__loadI328U($l1 + 3096));
$l50 = (namespace\__loadI328U($l1 + 3085));
$l1 = ((namespace\__loadI32($l0 + 2272)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 64));
$l31 = (namespace\__loadF64($l1 + 32));
$l30 = (namespace\__loadF64($l1 + 80));
$l32 = (namespace\__loadF64($l1 + 48));
F459::run(($l11 + 8680) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, $l20, $l13, $l14);
namespace\__storeI64($l11 + 8672, (namespace\__loadI64($l11 + 752)));
$l51 = (namespace\__loadI64($l11 + 744));
namespace\__storeI64($l11 + 8664, $l51);
namespace\__storeI64($l11 + 8656, (namespace\__loadI64($l11 + 736)));
namespace\__storeI64($l11 + 736, 0);
namespace\__storeI64($l11 + 744, 0);
namespace\__storeI64($l11 + 752, 0);
F623::run(($l11 + 920) & 0xFFFFFFFF, ($l11 + 8656) & 0xFFFFFFFF);
namespace\__storeI328($l11 + 8544, 0);
$l52 = $l32 + $l30;
$l53 = $l31 + $l28;
$l54 = $l48 * (0.5);
$l55 = $l49 + $l48;
$l19 = (($l4 > 1)) ? $l4 : 1;
$l43 = $l19;
$l56 = (\is_int($v64 = $l43 + -1) ? $v64 : namespace\__add64($l43, -1));
$l57 = ($l0 + 1896) & 0xFFFFFFFF;
$l16 = ((($l11 + 8544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l58 = ((($l11 + 5016) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l34 = ((($l11 + 8712) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l4 = ((($l11 + 8712) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l13 = ((($l11 + 8712) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l36 = ((($l11 + 10024) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l1 = ((($l11 + 10024) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l3 = ((($l11 + 10024) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l59 = ((($l11 + 10377) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l60 = ((($l11 + 1112) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l61 = ((($l11 + 10640) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l62 = ((($l11 + 1432) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l11 + 828) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l64 = ((($l11 + 8712) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l11 + 9688) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l66 = ((($l11 + 9792) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l67 = ((($l11 + 1768) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l68 = ((($l11 + 1656) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l69 = ((($l11 + 1544) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l70 = (float)$l19;
$l71 = (($l11 + 8544) & 0xFFFFFFFF) | 1;
$l72 = (namespace\__loadI64($l11 + 936));
$l73 = (namespace\__loadI64($l11 + 928));
$l23 = (namespace\__loadI32($l11 + 920));
$l74 = $l5 & 1;
$l17 = 0;
$l75 = 0;
$l76 = 1;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l77 = $l50 & 1;
$l78 = $l76 & 1;
$l79 = ($l78) ? $l53 : (($l77) ? $l53 : (0.0));
$l80 = (($l75 > 256)) ? $l75 : 256;
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1147; }
if (((($l5 & 255) === 0))) { goto B1146; }
B1147:
if (((namespace\__loadI328U($l0 + 3271)))) { goto B1155; }
if ((($l75 === $l80))) { goto B1154; }
$l42 = (namespace\__loadI32($l0 + 3224));
$l28 = (F597::run($l0));
$l31 = (F457::run($l0));
$l30 = (namespace\__loadF64($l0 + 3144));
$l81 = (namespace\f464($l0));
namespace\__storeI64($l11 + 8520, 0);
namespace\__storeI64($l11 + 8528, 0);
namespace\__storeI64($l11 + 8536, 0);
namespace\__storeI64($l11 + 8496, 0);
namespace\__storeI64($l11 + 8504, 0);
namespace\__storeI64($l11 + 8512, 0);
$l75 = ($l75 + 1) & 0xFFFFFFFF;
$l82 = $l31 + $l30;
$l83 = $l81 + $l82;
$l84 = $l2 + $l28;
$t367 = namespace\__loadF64($l11 + 8680);
$l85 = $l84 + $t367;
$l32 = 0.0;
$l21 = 0;
$l86 = 0;
$l87 = $l79 + $l82;
$l30 = $l87;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l17 & 255;
if ((((((int)((($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) | ((int)(($l15 !== 0)))) !== 1))) { goto B1191; }
if ((($l86 < 512))) { goto B1190; }
B1191:
$l19 = (namespace\__loadI328U($l0 + 3270));
goto B1145;
B1190:
$l28 = $l83 - $l30;
$l86 = ($l86 + 1) & 0xFFFFFFFF;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1206; }
if ((($l15 === 0))) { goto B1205; }
B1206:
$l14 = (namespace\__loadI64($l0 + 1568));
goto B1204;
B1205:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1217; }
$l14 = (namespace\__loadI64($l0 + 1568));
$l37 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 112);
$l5 = ($l23 + $l37) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B1204; }
$l19 = (namespace\__loadI32($l5 + 92));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1216; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) !== 1))) { goto B1204; }
namespace\__zero24($l11 + 8472);
namespace\__storeI64($l11 + 8464, 0);
if (((namespace\__loadI328U($l5)))) { goto B1240; }
$l44 = 0.0;
goto B1239;
B1240:
$l44 = (namespace\__loadF64($l5 + 32));
$t386 = namespace\__loadI32((($l5 + 96) & 0xFFFFFFFF));
F111::run(($l11 + 8464) & 0xFFFFFFFF, $t386, $l20);
B1239:
if (((($l21 & 1) === 0))) { goto B1253; }
$t388 = namespace\__loadF64($l11 + 8464);
$l31 = (F624::run($l32, $t388));
goto B1252;
B1253:
$l31 = 0.0;
if ((($l78 === 0))) { goto B1252; }
$l31 = (namespace\__loadF64($l11 + 8464));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1264; }
if ((($l31 != (0.0)))) { goto B1252; }
B1264:
$l31 = 0.0;
B1252:
if (((((int)((($l44 + $l31) > ($l28 + (0.02))))) === 0))) { goto B1274; }
$l19 = (namespace\__loadI328U($l0 + 3270));
if ((((($l21 | ($l19 ^ 4294967295)) & 1) === 0))) { goto B1274; }
$l5 = 0;
goto B1144;
B1274:
if ((($l72 !== 0))) { goto B1284; }
namespace\__store24($l11 + 8712, 0, $l73, $l23);
F625::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 8728));
$l73 = (namespace\__loadI64($l11 + 8720));
$l23 = (namespace\__loadI32($l11 + 8712));
B1284:
$l5 = ($l23 + $l37) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 10640) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l5, 0);
$l17 = (namespace\__loadI328U($l11 + 8544));
if ((($l19 === 0))) { goto B1306; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 8360) & 0xFFFFFFFF, $l61, 104);
$t404 = namespace\__loadF64($l11 + 8488);
$t405 = namespace\__loadF64($l11 + 8360);
$l28 = $l30 + $l31;
$t406 = namespace\__loadF64($l11 + 8368);
F598::run(($l11 + 8360) & 0xFFFFFFFF, ($l85 + $t404) - $t405, $l28 - $t406, $l57, $l40);
F599::run($l0, ($l11 + 8360) & 0xFFFFFFFF, $l42);
$l30 = $l44 + $l28;
$l32 = (namespace\__loadF64($l11 + 8480));
namespace\f454(($l11 + 8520) & 0xFFFFFFFF, ($l11 + 8360) & 0xFFFFFFFF);
$l21 = 1;
B1306:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
B1217:
namespace\f48(592564970, 197);
namespace\__trap();
B1216:
namespace\f48(592564970, 200);
namespace\__trap();
B1204:
$l24 = ((($l73 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l73;
$l41 = ((($l51 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l51;
$l38 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 112);
$l5 = ($l23 + $l38) & 0xFFFFFFFF;
$l37 = ($l14 & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l0 + 1560));
$l14 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B1350; }
if ((($l24 === $l14))) { goto B1347; }
if ((((namespace\__loadI328U($l5)) === 0))) { goto B1341; }
$l19 = (namespace\__loadI32((($l5 + 92) & 0xFFFFFFFF)));
if ((($l19 >= $l37))) { goto B1349; }
if ((((namespace\__loadI328U((((($l33 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) === 0))) { goto B1341; }
$l41 = $l14;
B1350:
if (((($l21 & ((int)(($l32 >= (0.0))))) !== 1))) { goto B1368; }
if ((($l32 != (0.0)))) { goto B1367; }
B1368:
$l32 = 0.0;
B1367:
$l88 = $l28 - $l32;
if (((((int)(($l88 <= (0.5)))) === 0))) { goto B1348; }
$l19 = (namespace\__loadI328U($l0 + 3270));
if ((((($l21 | ($l19 ^ 4294967295)) & 1) === 0))) { goto B1348; }
goto B1145;
B1349:
namespace\f48(592564970, 346);
namespace\__trap();
B1348:
if ((($l15 === 0))) { goto B1390; }
$l28 = (namespace\__loadF64($l11 + 8576));
$l5 = $l16;
goto B1389;
B1390:
$l28 = 0.0;
$l5 = 1;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1388; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1346; }
$l19 = ($l23 + $l38) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19)) === 0))) { goto B1388; }
$l5 = ($l19 + 8) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l19 + 32));
B1389:
$l5 = (F626::run($l5, $l18, $l20)) ^ 1;
B1388:
$l19 = (namespace\__loadI328U($l0 + 3270));
if ((((($l21 | ($l19 ^ 4294967295)) & 1) === 0))) { goto B1415; }
if (((($l5 & 1) === 0))) { goto B1415; }
if ((($l28 > ($l88 + (0.02))))) { goto B1145; }
B1415:
$l28 = $l88 - (((($l41 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? (0.0) : (($l77) ? (0.0) : $l52));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1426; }
if ((($l28 != (0.0)))) { goto B1425; }
B1426:
$l28 = 0.0;
B1425:
$l19 = (($l73 === 0)) ? 1299392 : $l23;
F627::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, $l19, $l73, $l35, $l41, $l18, $l20, $l43, $l28);
$l89 = $l88;
$t436 = namespace\__loadI64($l11 + 72);
if (((($l43 ^ \PHP_INT_MIN) < ($t436 ^ \PHP_INT_MIN)))) { goto B1342; }
$l89 = $l88;
if (($l74)) { goto B1342; }
if (($l15)) { goto B1445; }
$l28 = 0.0;
$l44 = 0.0;
$l31 = 0.0;
goto B1444;
B1445:
$t440 = namespace\__loadI32($l11 + 8640);
F111::run(($l11 + 8328) & 0xFFFFFFFF, $t440, $l20);
$l28 = 0.0;
if (((F626::run($l16, $l18, $l20)) & 1)) { goto B1456; }
$l28 = (namespace\__loadF64($l11 + 8576));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1460; }
if ((($l28 != (0.0)))) { goto B1456; }
B1460:
$l28 = 0.0;
B1456:
$l31 = (namespace\__loadF64($l11 + 8328));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1471; }
if ((($l31 != (0.0)))) { goto B1470; }
B1471:
$l31 = 0.0;
B1470:
$t449 = namespace\__loadF64($l11 + 8576);
$l31 = ($l31 + (0.0)) + $t449;
$l44 = (namespace\__loadF64($l11 + 8344));
B1444:
$l33 = (int)(($l15 === 0));
$l24 = ((($l35 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l35;
$l37 = ($l23 + 4294967184) & 0xFFFFFFFF;
$l14 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l90 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l73;
$l5 = ($l37 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l14))) { goto B1494; }
if ((($l90 === $l14))) { goto B1345; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { continue 1; }
break;
}
$t455 = namespace\__loadI32((($l5 + 96) & 0xFFFFFFFF));
F111::run(($l11 + 8296) & 0xFFFFFFFF, $t455, $l20);
if (((F626::run(($l5 + 8) & 0xFFFFFFFF, $l18, $l20)) & 1)) { goto B1510; }
$l46 = (namespace\__loadF64($l5 + 32));
if ((($l28 > $l46))) { goto B1510; }
if ((($l46 != $l46))) { goto B1510; }
if ((($l28 == $l46))) { goto B1520; }
$l28 = $l46;
goto B1510;
B1520:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1510:
$l46 = (namespace\__loadF64($l11 + 8296));
if (((($l33 & 1) === 0))) { goto B1531; }
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1534; }
if ((($l46 != (0.0)))) { goto B1530; }
B1534:
$l46 = 0.0;
goto B1530;
B1531:
$l46 = (F624::run($l44, $l46));
B1530:
$t467 = namespace\__loadF64($l5 + 32);
$l31 = ($l31 + $l46) + $t467;
$l33 = 0;
$l44 = (namespace\__loadF64($l11 + 8312));
continue 1;
B1494:
break;
}
$l14 = (\is_int($v64 = $l41 - $l35) ? $v64 : namespace\__sub64($l41, $l35));
if ((namespace\__ltu64(((\is_int($v64 = $l14 + 3) ? $v64 : namespace\__add64($l14, 3))), $l14))) { goto B1344; }
$l31 = (namespace\__fdiv(((($l44 > (0.0))) ? ($l44 + $l31) : $l31), $l70)) + (0.01);
if ((($l28 > $l31))) { goto B1558; }
if ((($l31 != $l31))) { goto B1558; }
if ((($l28 == $l31))) { goto B1564; }
$l28 = $l31;
goto B1558;
B1564:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1558:
$l14 = (\is_int($v64 = $l35 + -3) ? $v64 : namespace\__add64($l35, -3));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B1573; }
F627::run(($l11 + 56) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, $l19, $l73, $l35, $l41, $l18, $l20, $l43, $l28);
$t474 = namespace\__loadI64($l11 + 56);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t474 ^ \PHP_INT_MIN)))) { goto B1573; }
$l31 = (namespace\__loadF64($l11 + 64));
if ((($l31 <= (0.0)))) { goto B1573; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l28 = $l28 + $l31;
continue 1;
}
B1573:
if ((($l28 < $l88))) { goto B1343; }
if ((($l88 != $l88))) { goto B1343; }
$l89 = $l88;
if ((($l28 != $l88))) { goto B1342; }
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) | (\unpack('q', \pack('e', $l28))[1]))))[1];
goto B1342;
B1347:
namespace\f48(592564970, 343);
namespace\__trap();
B1346:
namespace\f48(592564970, 422);
namespace\__trap();
B1345:
namespace\f48(592564970, 565);
namespace\__trap();
B1344:
namespace\f45(592564970, 638);
namespace\__trap();
B1343:
$l89 = $l28;
B1342:
$l24 = 0;
namespace\__storeI64($l11 + 8280, 0);
$l31 = $l30 + $l32;
namespace\__storeF64($l11 + 8288, $l31);
namespace\__storeI64($l11 + 8272, 0);
$l45 = $l76 & ($l21 ^ 1);
$l29 = 0;
$l32 = 0.0;
$l37 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l17 & 255;
if ((((((int)(($l5 !== 0))) | ((int)((($l35 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))))) !== 1))) { goto B1625; }
if ((($l37 > 1023))) { goto B1625; }
namespace\__zero24($l11 + 8248);
namespace\__storeI64($l11 + 8240, 0);
if ((($l5 === 0))) { goto B1656; }
$l44 = (namespace\__loadF64($l11 + 8576));
$t485 = namespace\__loadI32($l11 + 8640);
F111::run(($l11 + 8240) & 0xFFFFFFFF, $t485, $l20);
$t486 = namespace\__loadI32($l0 + 1560);
$l14 = (namespace\__loadI64($l0 + 1568));
$l17 = (F628::run($l16, (($l14 === 0)) ? 1299392 : $t486, $l14, 0)) & 255;
$t489 = namespace\__loadI32($l0 + 1560);
$l14 = (namespace\__loadI64($l0 + 1568));
$l26 = (F629::run($l16, (($l14 === 0)) ? 1299392 : $t489, $l14, 0)) & 255;
$l30 = 0.0;
$l15 = (F626::run($l16, $l18, $l20));
goto B1655;
B1656:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1654; }
$l17 = ($l23 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l17)) === 0))) { goto B1646; }
$l44 = (namespace\__loadF64($l17 + 32));
$t497 = namespace\__loadI32((($l17 + 96) & 0xFFFFFFFF));
F111::run(($l11 + 8240) & 0xFFFFFFFF, $t497, $l20);
$l33 = ($l17 + 8) & 0xFFFFFFFF;
$t498 = namespace\__loadI32($l0 + 1560);
$l14 = (namespace\__loadI64($l0 + 1568));
$l17 = (F628::run($l33, (($l14 === 0)) ? 1299392 : $t498, $l14, 0)) & 255;
$t501 = namespace\__loadI32($l0 + 1560);
$l14 = (namespace\__loadI64($l0 + 1568));
$l38 = (F629::run($l33, (($l14 === 0)) ? 1299392 : $t501, $l14, 0));
$l15 = (F626::run($l33, $l18, $l20));
$l26 = $l38 & 255;
$t505 = namespace\__loadF64($l11 + 8256);
$l30 = (F630::run($l23, $l73, $l35, $l41, $l26, $t505, $l18, $l20, $l89));
B1655:
$l33 = $l19 & 1;
if ((($l33 === 0))) { goto B1707; }
$t508 = namespace\__loadF64($l11 + 8240);
$l28 = (F624::run($l32, $t508));
goto B1706;
B1707:
$l28 = 0.0;
if (((($l45 & ((int)(($l24 === 0)))) !== 1))) { goto B1706; }
$l28 = (namespace\__loadF64($l11 + 8240));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1719; }
if ((($l28 != (0.0)))) { goto B1706; }
B1719:
$l28 = 0.0;
B1706:
if (((((F466::run($l17)) & 1) === 0))) { goto B1733; }
if ((($l17 === 7))) { goto B1732; }
if ((($l21 | $l19) & 1)) { goto B1739; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B1733; }
B1739:
namespace\__storeI328($l11 + 8544, 0);
if ((($l5 === 0))) { goto B1747; }
$t521 = namespace\__loadI32($l11 + 8636);
F544::run(($l11 + 5112) & 0xFFFFFFFF, $l18, $t521);
namespace\__storeI328($l11 + 8194, 0);
$l5 = (F140::run($l18, ($l11 + 5112) & 0xFFFFFFFF));
namespace\__copy($__bloodpdfEngineM, $l64, $l16, 84);
namespace\__storeI328($l11 + 8544, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 8712) & 0xFFFFFFFF, 91);
namespace\__storeI32($l11 + 8636, $l5);
goto B1625;
B1747:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1625; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1653; }
if ((($l72 !== 0))) { goto B1765; }
namespace\__store24($l11 + 8712, 0, $l73, $l23);
F625::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 8728));
$l73 = (namespace\__loadI64($l11 + 8720));
$l23 = (namespace\__loadI32($l11 + 8712));
B1765:
$l33 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 112);
$l5 = ($l23 + $l33) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 5016) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 91);
$l37 = (namespace\__loadI32($l5 + 92));
namespace\__storeI64($l11 + 5008, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l11 + 5000, (namespace\__loadI64($l5 + 96)));
namespace\__storeI328($l5, 0);
if ((($l17 === 0))) { goto B1625; }
namespace\__storeI64($l11 + 816, (namespace\__loadI64($l11 + 5008)));
namespace\__storeI64($l11 + 808, (namespace\__loadI64($l11 + 5000)));
F544::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l37);
namespace\__storeI328($l11 + 4954, 0);
$l17 = (F140::run($l18, ($l11 + 1872) & 0xFFFFFFFF));
namespace\__copy($__bloodpdfEngineM, $l63, $l58, 84);
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1803; }
if ((($l72 !== 0))) { goto B1806; }
namespace\__store24($l11 + 8712, 0, $l73, $l23);
F625::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 8728));
$l73 = (namespace\__loadI64($l11 + 8720));
$l23 = (namespace\__loadI32($l11 + 8712));
B1806:
$l5 = ($l23 + $l33) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B1821; }
F613::run($l5);
B1821:
namespace\__storeI328($l5, 1);
namespace\__copy($__bloodpdfEngineM, ($l5 + 1) & 0xFFFFFFFF, ($l11 + 828) & 0xFFFFFFFF, 91);
namespace\__storeI32($l5 + 92, $l17);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l11 + 808)));
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l11 + 816)));
goto B1625;
B1803:
namespace\f48(592564970, 930);
namespace\__trap();
B1733:
if ((($l33 === 0))) { goto B1730; }
if ((($l17 === 7))) { goto B1731; }
if (((($l29 & 255) === 7))) { goto B1731; }
$l19 = 1;
goto B1729;
B1732:
if ((($l33 === 0))) { goto B1730; }
B1731:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1652; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1637; }
$l28 = (namespace\__loadF64($l11 + 8288)) - $l31;
if (((((int)(($l32 >= (0.0)))) === 0))) { goto B1860; }
if ((($l32 != (0.0)))) { goto B1859; }
B1860:
$l32 = 0.0;
B1859:
$l46 = (namespace\__loadF64($l11 + 8280));
$l28 = $l28 + $l32;
if ((($l46 > $l28))) { goto B1868; }
if ((($l28 != $l28))) { goto B1868; }
if ((($l46 == $l28))) { goto B1876; }
$l46 = $l28;
goto B1868;
B1876:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1868:
namespace\__storeF64($l11 + 8288, $l31);
namespace\__storeF64($l11 + 8280, $l46);
$l32 = 0.0;
$l29 = 0;
$l28 = (namespace\__loadF64($l11 + 8240));
if ((($l28 >= (0.0)))) { goto B1888; }
$l28 = 0.0;
goto B1730;
B1888:
$l32 = 0.0;
$l29 = 0;
if ((($l28 != (0.0)))) { goto B1730; }
$l28 = 0.0;
$l32 = 0.0;
B1730:
$l19 = 0;
B1729:
$l46 = $l30 + $l44;
$l47 = (namespace\__loadF64($l11 + 8288)) - $l31;
$l91 = ($l89 - $l47) - $l28;
$l44 = $l91 + (0.02);
if (((($l15 ^ 4294967295) | (((int)(($l30 <= (0.0)))) ^ 4294967295)) & 1)) { goto B1910; }
if (((((int)(($l46 > $l44))) === 0))) { goto B1910; }
if ((($l5 === 0))) { goto B1915; }
namespace\__storeI328($l11 + 8544, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, $l16, 104);
goto B1647;
B1915:
if (((($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1648; }
namespace\f48(592564970, 1036);
namespace\__trap();
B1910:
if ((($l19 ^ 1) | (((int)(($l46 > $l44))) ^ 1))) { goto B1927; }
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1651; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1637; }
$l28 = (namespace\__loadF64($l11 + 8280));
if ((($l28 > $l47))) { goto B1935; }
if ((($l47 != $l47))) { goto B1935; }
if ((($l28 == $l47))) { goto B1942; }
$l28 = $l47;
goto B1935;
B1942:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1935:
namespace\__storeF64($l11 + 8288, $l31);
namespace\__storeF64($l11 + 8280, $l28);
$l29 = 0;
$l28 = 0.0;
$l32 = 0.0;
$l19 = 0;
B1927:
if ((($l5 === 0))) { goto B1957; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1112) & 0xFFFFFFFF, $l71, 111);
namespace\__storeI328($l11 + 8544, 0);
goto B1649;
B1957:
if (((($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1650; }
namespace\f48(592564970, 1236);
namespace\__trap();
B1654:
namespace\f48(592564970, 773);
namespace\__trap();
B1653:
namespace\f48(592564970, 911);
namespace\__trap();
B1652:
namespace\f45(592564970, 956);
namespace\__trap();
B1651:
namespace\f45(592564970, 1192);
namespace\__trap();
B1650:
if ((($l72 !== 0))) { goto B1981; }
namespace\__store24($l11 + 8712, 0, $l73, $l23);
F625::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 8728));
$l73 = (namespace\__loadI64($l11 + 8720));
$l23 = (namespace\__loadI32($l11 + 8712));
B1981:
$l5 = ($l23 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1112) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l5, 0);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
if ((($l17 === 0))) { goto B1638; }
B1649:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1224) & 0xFFFFFFFF, $l60, 104);
$t582 = namespace\__loadF64($l11 + 8264);
F631::run($l0, ($l11 + 1224) & 0xFFFFFFFF, $l28, $t582, (int)((($l39 & 255) !== 0)), $l43, $l24, $l85, $l49, $l48, $l31, $l42, ($l11 + 8288) & 0xFFFFFFFF, ($l11 + 8280) & 0xFFFFFFFF, ($l11 + 8272) & 0xFFFFFFFF, ($l11 + 8520) & 0xFFFFFFFF);
goto B1642;
B1648:
if ((($l72 !== 0))) { goto B2010; }
namespace\__store24($l11 + 8712, 0, $l73, $l23);
F625::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 8728));
$l73 = (namespace\__loadI64($l11 + 8720));
$l23 = (namespace\__loadI32($l11 + 8712));
B2010:
$l5 = ($l23 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 10377) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l5, 0);
if ((($l17 === 0))) { goto B1646; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, $l59, 104);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
B1647:
$t589 = namespace\__loadI328U($l0 + 3270);
$l22 = ((($l19 | $l21) ^ 4294967295) & $t589) & ((int)(($l24 === 0)));
if (((((int)(($l91 <= (0.5)))) === 0))) { goto B1645; }
if (($l22)) { goto B1645; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B1644;
B1646:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
goto B1638;
B1645:
$l30 = (namespace\__loadF64($l11 + 1792));
if (((((int)(($l30 <= $l44))) === 0))) { goto B2048; }
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2048:
$t594 = namespace\__loadI64($l0 + 1568);
$l92 = (namespace\__loadI32($l11 + 1852));
if ((!(($l92 ^ \PHP_INT_MIN) < ($t594 ^ \PHP_INT_MIN)))) { goto B2062; }
$t597 = namespace\__loadI64($l0 + 2280);
$l93 = (namespace\__loadI32($l11 + 1856));
if ((!(($l93 ^ \PHP_INT_MIN) < ($t597 ^ \PHP_INT_MIN)))) { goto B2061; }
$l5 = (namespace\__loadI32($l0 + 1560));
$t601 = namespace\__loadI32($l0 + 2272);
namespace\__copy($__bloodpdfEngineM, ($l11 + 10280) & 0xFFFFFFFF, ($t601 + ((($l93 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$l46 = (namespace\__loadF64($l11 + 10312));
$l47 = (namespace\__loadF64($l11 + 10344));
$l94 = (namespace\__loadF64($l11 + 10328));
$l95 = (namespace\__loadF64($l11 + 10360));
$t606 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
F459::run(($l11 + 10248) & 0xFFFFFFFF, ($l11 + 1768) & 0xFFFFFFFF, $l20, (($l14 === 0)) ? 1299392 : $t606, $l14);
$l94 = $l95 + $l94;
$l46 = $l47 + $l46;
if ((((namespace\__loadI328U($l11 + 1870)) !== 6))) { goto B2091; }
$l96 = (namespace\__loadI32($l11 + 1800));
$l14 = 0;
namespace\__storeI64($l67, 0);
$l90 = (namespace\__loadI64($l11 + 1808));
namespace\__storeI64($l67 + 8, 0);
$l97 = (namespace\__loadI64($l11 + 1816));
namespace\__storeI64($l67 + 16, 0);
namespace\__storeI64($l11 + 10224, 0);
namespace\__storeI64($l11 + 10232, 0);
namespace\__storeI64($l11 + 10240, 0);
namespace\__storeI64($l11 + 10200, 0);
namespace\__storeI64($l11 + 10208, 0);
namespace\__storeI64($l11 + 10216, 0);
namespace\__storeI64($l11 + 10176, 0);
namespace\__storeI64($l11 + 10184, 0);
namespace\__storeI64($l11 + 10192, 0);
namespace\__zero24($l11 + 10152);
namespace\__zero24($l11 + 10128);
$l98 = 4294967295;
$l47 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l96 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l90 === $l14))) { goto B2125; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10024) & 0xFFFFFFFF, $l5, 104);
if ((($l97 !== 0))) { goto B2131; }
F310::run(($l11 + 10024) & 0xFFFFFFFF);
B2131:
$l99 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l38 = (namespace\__loadI328U($l11 + 10127));
$l15 = (namespace\__loadI32($l11 + 10116));
$l33 = (namespace\__loadI32($l11 + 10112));
$l17 = (namespace\__loadI32($l11 + 10108));
$l30 = (namespace\__loadF64($l11 + 10048));
$l25 = (namespace\__loadI328U($l11 + 10126));
$t621 = ($l25 + 4294967289) & 0xFFFFFFFF;
if ($t621 === 0) { goto B2152; } elseif ($t621 === 1) { goto B2150; } elseif ($t621 === 2) { goto B2151; } elseif ($t621 === 3) { goto B2149; } else { goto B2148; }
B2152:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 10040)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 10032)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 10024)));
namespace\__storeF64($l11 + 8736, $l30);
namespace\__storeI32($l34, (namespace\__loadI32($l36)));
namespace\__storeI3216($l34 + 4, (namespace\__loadI3216U($l36 + 4)));
namespace\__storeI32($l11 + 8804, $l15);
namespace\__storeI32($l11 + 8800, $l33);
namespace\__storeI32($l11 + 8796, $l17);
namespace\__storeI328($l11 + 8815, $l38);
namespace\__storeI328($l11 + 8814, 7);
$l47 = $l47 + $l30;
namespace\f454(($l11 + 10176) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
$l14 = $l99;
continue 2;
B2151:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 10040)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 10032)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 10024)));
namespace\__storeF64($l11 + 8736, $l30);
namespace\__storeI32($l34, (namespace\__loadI32($l36)));
namespace\__storeI3216($l34 + 4, (namespace\__loadI3216U($l36 + 4)));
namespace\__storeI32($l11 + 8804, $l15);
namespace\__storeI32($l11 + 8800, $l33);
namespace\__storeI32($l11 + 8796, $l17);
namespace\__storeI328($l11 + 8815, $l38);
namespace\__storeI328($l11 + 8814, 9);
namespace\f454(($l11 + 10152) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
goto B2147;
B2150:
namespace\f456(0, 0, 0);
F632::run(($l11 + 10128) & 0xFFFFFFFF, $l3);
$l98 = (($l98 === 4294967295)) ? $l15 : $l98;
$l14 = $l99;
$l93 = $l33;
$l92 = $l17;
continue 2;
B2149:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 10040)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 10032)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 10024)));
namespace\__storeF64($l11 + 8736, $l30);
namespace\__storeI32($l34, (namespace\__loadI32($l36)));
namespace\__storeI3216($l34 + 4, (namespace\__loadI3216U($l36 + 4)));
namespace\__storeI32($l11 + 8804, $l15);
namespace\__storeI32($l11 + 8800, $l33);
namespace\__storeI32($l11 + 8796, $l17);
namespace\__storeI328($l11 + 8815, $l38);
namespace\__storeI328($l11 + 8814, 10);
namespace\f454(($l11 + 10128) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
goto B2147;
B2148:
$t658 = namespace\__loadI64($l0 + 1568);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t658 ^ \PHP_INT_MIN)))) { goto B2060; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF))) === 0))) { goto B2270; }
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 10040)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 10032)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 10024)));
namespace\__storeF64($l11 + 8736, $l30);
namespace\__storeI32($l34, (namespace\__loadI32($l36)));
namespace\__storeI3216($l34 + 4, (namespace\__loadI3216U($l36 + 4)));
namespace\__storeI32($l11 + 8804, $l15);
namespace\__storeI32($l11 + 8800, $l33);
namespace\__storeI32($l11 + 8796, $l17);
namespace\__storeI328($l11 + 8814, $l25);
namespace\__storeI328($l11 + 8815, $l38);
namespace\f454(($l11 + 10200) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
goto B2147;
B2270:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 10040)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 10032)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 10024)));
namespace\__storeF64($l11 + 8736, $l30);
namespace\__storeI32($l34, (namespace\__loadI32($l36)));
namespace\__storeI3216($l34 + 4, (namespace\__loadI3216U($l36 + 4)));
namespace\__storeI32($l11 + 8804, $l15);
namespace\__storeI32($l11 + 8800, $l33);
namespace\__storeI32($l11 + 8796, $l17);
namespace\__storeI328($l11 + 8814, $l25);
namespace\__storeI328($l11 + 8815, $l38);
namespace\f454(($l11 + 10224) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
B2147:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B2125:
break;
}
$l14 = (namespace\__loadI64(0 + 1299160));
$l99 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l99 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l99 + 1) ? $v64 : namespace\__add64($l99, 1)))) | ($l14 & -4294967296));
namespace\f154($l96, ($l96) ? ((($l97 === 0)) ? $l90 : 0) : $l90, $l97);
namespace\__storeI6432(0 + 1299160, $l14);
$l90 = (namespace\__loadI64($l11 + 10136));
if ((((1 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2353; }
F632::run($l67, ($l11 + 10224) & 0xFFFFFFFF);
F632::run($l67, ($l11 + 10176) & 0xFFFFFFFF);
F632::run($l67, ($l11 + 10128) & 0xFFFFFFFF);
F632::run($l67, ($l11 + 10152) & 0xFFFFFFFF);
F632::run($l67, ($l11 + 10200) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2353:
$l17 = (namespace\__loadI32($l11 + 10128));
$l5 = ($l17 + 24) & 0xFFFFFFFF;
$l30 = $l46 + $l47;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l90 !== $l14))) { goto B2373; }
$l14 = $l90;
goto B2057;
B2373:
$t692 = namespace\__loadF64($l5);
$l30 = $l30 + $t692;
if (((((int)(($l30 <= $l44))) === 0))) { goto B2057; }
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B2091:
$l5 = ($l5 + ((($l92 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l90 = (namespace\__loadI64($l11 + 1808));
if ((($l90 !== 0))) { goto B2389; }
$l17 = (namespace\__loadI3216U($l11 + 1868));
if (($l17)) { goto B2395; }
$l44 = 0.5;
goto B2394;
B2395:
if ((((namespace\__loadI328U($l5 + 3050)) !== 1))) { goto B2403; }
$t700 = namespace\__loadF64($l5 + 2808);
$t701 = namespace\__loadF64($l5 + 2816);
$l44 = $t700 * $t701;
goto B2394;
B2403:
$l44 = (namespace\__loadF64($l5 + 2816));
B2394:
if (((((int)(($l91 < (($l46 + $l44) + (-0.5))))) === 0))) { goto B2415; }
if (($l22)) { goto B2418; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B1644;
B2418:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2415:
$l30 = $l30 - $l91;
if (((((int)(($l30 > (0.0)))) === 0))) { goto B2428; }
if (((((int)(($l30 <= (0.5)))) === 0))) { goto B2427; }
B2428:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2427:
$l95 = (namespace\__loadF64($l11 + 1784));
namespace\__storeF64($l11 + 9424, $l95);
$l47 = (namespace\__loadF64($l11 + 1776));
namespace\__storeF64($l11 + 9416, $l47);
$l100 = (namespace\__loadF64($l11 + 1768));
namespace\__storeF64($l11 + 9408, $l100);
namespace\__storeF64($l11 + 9432, $l91);
$l44 = $l91 - $l46;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B2449; }
if ((($l44 != (0.0)))) { goto B2448; }
B2449:
$l44 = 0.0;
B2448:
namespace\__storeF64($l11 + 9680, $l44);
$l44 = (namespace\__loadF64($l11 + 10264));
namespace\__storeF64($l11 + 9672, $l44);
namespace\__storeF64($l11 + 9664, (namespace\__loadF64($l11 + 10256)));
$l46 = (namespace\__loadF64($l11 + 10248));
namespace\__storeF64($l11 + 9656, $l46);
namespace\__zero24($l11 + 9920);
F633::run(($l11 + 8712) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9408) & 0xFFFFFFFF, ($l11 + 9656) & 0xFFFFFFFF, 1, 0, ($l11 + 9920) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
if ((($l17 === 0))) { goto B2471; }
namespace\__storeI3216($l11 + 8812, $l17);
namespace\__storeI32($l11 + 8808, (namespace\__loadI32($l11 + 1864)));
B2471:
namespace\__storeF64($l11 + 9640, $l95);
namespace\__storeF64($l11 + 9632, $l47);
namespace\__storeF64($l11 + 9624, $l100);
namespace\__storeF64($l11 + 9648, $l30);
$l30 = $l30 - $l94;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B2483; }
if ((($l30 != (0.0)))) { goto B2482; }
B2483:
$l30 = 0.0;
B2482:
namespace\__storeF64($l11 + 9616, $l30);
namespace\__storeF64($l11 + 9608, $l44);
namespace\__storeF64($l11 + 9600, $l47);
namespace\__storeF64($l11 + 9592, $l46);
namespace\__zero24($l11 + 9512);
$l17 = 0;
F633::run(($l11 + 9920) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9624) & 0xFFFFFFFF, ($l11 + 9592) & 0xFFFFFFFF, 0, 1, ($l11 + 9512) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
$t719 = namespace\__loadI32($l11 + 1800);
$t720 = namespace\__loadI64($l11 + 1816);
namespace\f456($t719, 0, $t720);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 8712) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 9920) & 0xFFFFFFFF, 104);
goto B2056;
B2389:
$l14 = 1;
$l97 = 1;
if (((((F614::run(($l11 + 1768) & 0xFFFFFFFF)) & 1) === 0))) { goto B2510; }
$l17 = (namespace\__loadI32($l5 + 3000));
$l97 = ((($l17 > 1)) ? $l17 : 1);
$l5 = (namespace\__loadI32($l5 + 2996));
$l14 = ((($l5 > 1)) ? $l5 : 1);
B2510:
$l17 = (namespace\__loadI32($l11 + 1800));
$l44 = (namespace\__loadF64($l11 + 10256));
$l97 = (F634::run($l17, $l90, $l46, $l94, $l91, 0.02, $l44, 1, $l14, $l97, $l22, 1));
if ((($l97 > -1))) { goto B2521; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B1644;
B2521:
if (((($l97 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2533; }
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2533:
$l14 = 0;
namespace\__storeI64($l67, 0);
namespace\__storeI64($l67 + 8, 0);
$l99 = (namespace\__loadI64($l11 + 1816));
namespace\__storeI64($l67 + 16, 0);
$l5 = 0;
$l101 = 0;
if ((($l97 === 0))) { goto B2547; }
namespace\f78(($l11 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, $l97, 0, 1706283567);
$l5 = (namespace\__loadI32($l11 + 32));
$l101 = (namespace\__loadI64($l11 + 48));
B2547:
namespace\__store24($l11 + 9568, $l101, 0, $l5);
namespace\f78(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, (\is_int($v64 = $l90 - $l97) ? $v64 : namespace\__sub64($l90, $l97)), 0, 1706283567);
namespace\__storeI64($l11 + 9552, 0);
namespace\__storeI32($l11 + 9548, 0);
namespace\__storeI64($l11 + 9560, (namespace\__loadI64($l11 + 24)));
namespace\__storeI6432($l11 + 9544, (namespace\__loadI64($l11 + 8)));
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l90 === $l14))) { goto B2568; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, $l5, 104);
if ((($l99 !== 0))) { goto B2574; }
F310::run(($l11 + 8712) & 0xFFFFFFFF);
B2574:
namespace\f454(((($l14 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN))) ? (($l11 + 9568) & 0xFFFFFFFF) : (($l11 + 9544) & 0xFFFFFFFF), ($l11 + 8712) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B2568:
$l14 = (namespace\__loadI64(0 + 1299160));
$l97 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l97 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l97 + 1) ? $v64 : namespace\__add64($l97, 1)))) | ($l14 & -4294967296));
namespace\f154($l17, (($l99 === 0)) ? $l90 : 0, $l99);
namespace\__storeI6432(0 + 1299160, $l14);
$l14 = (namespace\__loadI64($l11 + 9576));
$l90 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((($l14 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2059; }
$l5 = ((namespace\__loadI32($l11 + 9568)) + (namespace\__mul32((($l90 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t742 = namespace\__loadF64($l5 + 8);
$t743 = namespace\__loadF64($l5 + 24);
$l47 = ($t742 + $t743) - $l44;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B2597; }
if ((($l47 != (0.0)))) { goto B2596; }
B2597:
$l47 = 0.0;
B2596:
$l100 = (namespace\__loadF64($l11 + 1784));
namespace\__storeF64($l11 + 9672, $l100);
$l95 = (namespace\__loadF64($l11 + 1776));
namespace\__storeF64($l11 + 9664, $l95);
$l102 = (namespace\__loadF64($l11 + 1768));
namespace\__storeF64($l11 + 9656, $l102);
$l103 = (namespace\__loadF64($l11 + 10264));
namespace\__storeF64($l11 + 9640, $l103);
namespace\__storeF64($l11 + 9632, $l44);
$l104 = (namespace\__loadF64($l11 + 10248));
namespace\__storeF64($l11 + 9624, $l104);
namespace\__storeF64($l11 + 9648, $l47);
$l44 = $l46 + $l47;
namespace\__storeF64($l11 + 9680, (($l91 > $l44)) ? ((($l91 < $l30)) ? $l91 : $l44) : $l44);
F633::run(($l11 + 9920) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9656) & 0xFFFFFFFF, ($l11 + 9624) & 0xFFFFFFFF, 1, 0, ($l11 + 9568) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l11 + 9552));
if ((($l14 === 0))) { goto B2058; }
$l5 = (namespace\__loadI32($l11 + 9544));
$l17 = ($l5 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t754 = namespace\__loadF64((($l17 + 4294967200) & 0xFFFFFFFF));
$t755 = namespace\__loadF64((($l17 + 4294967216) & 0xFFFFFFFF));
$l30 = (namespace\__loadF64($l5 + 8));
$l44 = ($t754 + $t755) - $l30;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B2635; }
if ((($l44 != (0.0)))) { goto B2634; }
B2635:
$l44 = 0.0;
B2634:
$l30 = $l95 - $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2652; }
F598::run($l5, 0.0, $l30, $l57, $l40);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B2652:
namespace\__storeF64($l11 + 9608, $l100);
namespace\__storeF64($l11 + 9600, $l95);
namespace\__storeF64($l11 + 9592, $l102);
namespace\__storeF64($l11 + 9528, $l103);
namespace\__storeF64($l11 + 9520, $l95);
namespace\__storeF64($l11 + 9512, $l104);
namespace\__storeF64($l11 + 9536, $l44);
namespace\__storeF64($l11 + 9616, $l94 + $l44);
$l17 = 0;
F633::run(($l11 + 9408) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9592) & 0xFFFFFFFF, ($l11 + 9512) & 0xFFFFFFFF, 0, 1, ($l11 + 9544) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
namespace\f456(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 9920) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 9408) & 0xFFFFFFFF, 104);
goto B2056;
B2062:
namespace\f48(853141783, 29);
namespace\__trap();
B2061:
namespace\f48(853141783, 37);
namespace\__trap();
B2060:
namespace\f48(853141783, 163);
namespace\__trap();
B2059:
namespace\f45(853141783, 755);
namespace\__trap();
B2058:
namespace\f48(853141783, 824);
namespace\__trap();
B2057:
$l5 = (int)(($l14 !== 0));
if (($l22 | $l5)) { goto B2693; }
F632::run($l67, ($l11 + 10224) & 0xFFFFFFFF);
F635::run(($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 10128) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, $l46, $l47);
F632::run($l67, ($l11 + 10200) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B1644;
B2693:
$l97 = ($l5) ? $l14 : 1;
if (((($l97 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2703; }
F632::run($l67, ($l11 + 10224) & 0xFFFFFFFF);
F635::run(($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 10128) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, $l46, $l47);
F632::run($l67, ($l11 + 10200) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1768) & 0xFFFFFFFF, 104);
goto B2047;
B2703:
$l14 = 0;
namespace\__zero24($l11 + 9656);
namespace\__storeI64($l11 + 9624, 0);
namespace\__storeI64($l11 + 9632, 0);
namespace\__storeI64($l11 + 9640, 0);
$l99 = (namespace\__loadI64($l11 + 10144));
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l90 === $l14))) { goto B2723; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 9920) & 0xFFFFFFFF, $l5, 104);
namespace\f454(((($l14 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN))) ? (($l11 + 9656) & 0xFFFFFFFF) : (($l11 + 9624) & 0xFFFFFFFF), ($l11 + 9920) & 0xFFFFFFFF);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B2723:
$l14 = (namespace\__loadI64(0 + 1299160));
$l97 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l97 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l97 + 1) ? $v64 : namespace\__add64($l97, 1)))) | ($l14 & -4294967296));
namespace\f154($l17, ($l17) ? ((($l99 === 0)) ? $l90 : 0) : $l90, $l99);
namespace\__storeI6432(0 + 1299160, $l14);
namespace\__storeI64($l11 + 9896, 0);
namespace\__storeI64($l11 + 9904, 0);
namespace\__storeI64($l11 + 9912, 0);
$l5 = (namespace\__loadI32($l11 + 10176));
$l14 = (namespace\__loadI64($l11 + 10184));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2748; }
F110::run(($l11 + 8712) & 0xFFFFFFFF, $l5, $l57, $l40);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
namespace\f454(($l11 + 9896) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
continue 1;
}
B2748:
namespace\__storeI64($l11 + 9424, (namespace\__loadI64($l11 + 9672)));
namespace\__storeI64($l11 + 9416, (namespace\__loadI64($l11 + 9664)));
namespace\__storeI64($l11 + 9408, (namespace\__loadI64($l11 + 9656)));
namespace\__storeI64($l11 + 8728, 0);
namespace\__storeI64($l11 + 8720, 0);
namespace\__storeI64($l11 + 8712, 0);
F636::run(($l11 + 9792) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 9408) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF, $l92, $l93, $l46, 0.0, 1, 0);
$l17 = (int)(($l98 === 4294967295));
if (($l17)) { goto B2770; }
$l14 = (namespace\__loadI64($l11 + 9832));
if (((((int)(($l14 === 0))) === 0))) { goto B2775; }
$l5 = 1299392;
goto B2774;
B2775:
$l5 = (namespace\__loadI32($l11 + 9824));
if ((((namespace\__loadI64($l11 + 9840)) !== 0))) { goto B2774; }
namespace\__store24($l11 + 9408, 0, $l14, $l5);
namespace\f519(($l11 + 9408) & 0xFFFFFFFF, $l14, $l14, 1706283567);
namespace\__storeI32($l11 + 9828, 0);
namespace\__storeI64($l11 + 9840, (namespace\__loadI64($l11 + 9424)));
namespace\__storeI64($l11 + 9832, (namespace\__loadI64($l11 + 9416)));
$l5 = (namespace\__loadI32($l11 + 9408));
namespace\__storeI32($l11 + 9824, $l5);
B2774:
$l5 = ($l5 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2770; }
if ((((namespace\__loadI328U((($l5 + 10) & 0xFFFFFFFF))) !== 8))) { goto B2807; }
namespace\__storeI32($l5, $l98);
B2807:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B2770:
if ((((namespace\__loadI64($l11 + 10232)) === 0))) { goto B2819; }
$l14 = (namespace\__loadI64($l66));
namespace\__storeI64($l66, 0);
$l90 = (namespace\__loadI64($l66 + 8));
namespace\__storeI64($l66 + 8, 0);
$l97 = (namespace\__loadI64($l66 + 16));
namespace\__storeI64($l66 + 16, 0);
namespace\__storeI64($l11 + 9608, $l97);
namespace\__storeI64($l11 + 9600, $l90);
namespace\__storeI64($l11 + 9592, $l14);
F632::run($l66, ($l11 + 10224) & 0xFFFFFFFF);
F632::run($l66, ($l11 + 9592) & 0xFFFFFFFF);
goto B2818;
B2819:
$t788 = namespace\__loadI32($l11 + 10224);
$t789 = namespace\__loadI64($l11 + 10240);
namespace\f154($t788, 0, $t789);
B2818:
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l11 + 9640)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l11 + 9632)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l11 + 9624)));
F636::run(($l11 + 9688) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 9896) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, 0.0, $l94, 0, 1);
$t793 = namespace\__loadI32($l11 + 1800);
$t794 = namespace\__loadI64($l11 + 1808);
$t795 = namespace\__loadI64($l11 + 1816);
namespace\f456($t793, $t794, $t795);
if (($l17)) { goto B2854; }
$l90 = (namespace\__loadI64($l0 + 2624));
if ((!(($l98 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2854; }
$t799 = namespace\__loadI32($l40);
namespace\__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($t799 + ((($l98 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F637::run(($l11 + 8712) & 0xFFFFFFFF);
$t800 = namespace\f74($l40, 696, 1706283567);
namespace\__copy($__bloodpdfEngineM, $t800, ($l11 + 8712) & 0xFFFFFFFF, 696);
$l14 = (namespace\__loadI64($l11 + 9728));
if (((((int)(($l14 === 0))) === 0))) { goto B2867; }
$l5 = 1299392;
goto B2866;
B2867:
$l5 = (namespace\__loadI32($l11 + 9720));
if ((((namespace\__loadI64($l11 + 9736)) !== 0))) { goto B2866; }
namespace\__store24($l11 + 9408, 0, $l14, $l5);
namespace\f519(($l11 + 9408) & 0xFFFFFFFF, $l14, $l14, 1706283567);
namespace\__storeI32($l11 + 9724, 0);
namespace\__storeI64($l11 + 9736, (namespace\__loadI64($l11 + 9424)));
namespace\__storeI64($l11 + 9728, (namespace\__loadI64($l11 + 9416)));
$l5 = (namespace\__loadI32($l11 + 9408));
namespace\__storeI32($l11 + 9720, $l5);
B2866:
$l17 = ($l90 & 0xFFFFFFFF);
$l5 = ($l5 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2854; }
if ((((namespace\__loadI328U((($l5 + 10) & 0xFFFFFFFF))) !== 8))) { goto B2900; }
namespace\__storeI32($l5, $l17);
B2900:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B2854:
if ((((namespace\__loadI64($l11 + 10208)) === 0))) { goto B2912; }
F632::run($l65, ($l11 + 10200) & 0xFFFFFFFF);
goto B2911;
B2912:
$t814 = namespace\__loadI32($l11 + 10200);
$t815 = namespace\__loadI64($l11 + 10216);
namespace\f154($t814, 0, $t815);
B2911:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 9792) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 9688) & 0xFFFFFFFF, 104);
$l17 = 0;
B2056:
$l5 = 0;
goto B1643;
B2047:
$l5 = 0;
$l17 = 1;
goto B1643;
B1644:
$l5 = 1;
$l17 = 0;
B1643:
namespace\__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1656) & 0xFFFFFFFF, 111);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, 0, 111);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1432) & 0xFFFFFFFF, ($l11 + 1544) & 0xFFFFFFFF, 111);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, 0, 111);
if (($l5)) { goto B2941; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1328) & 0xFFFFFFFF, $l64, 104);
$t817 = namespace\__loadF64($l11 + 8264);
F631::run($l0, ($l11 + 1328) & 0xFFFFFFFF, $l28, $t817, (int)((($l39 & 255) !== 0)), $l43, $l24, $l85, $l49, $l48, $l31, $l42, ($l11 + 8288) & 0xFFFFFFFF, ($l11 + 8280) & 0xFFFFFFFF, ($l11 + 8272) & 0xFFFFFFFF, ($l11 + 8520) & 0xFFFFFFFF);
if (($l17)) { goto B1642; }
namespace\__copy($__bloodpdfEngineM, $l64, $l62, 104);
if ((((namespace\__loadI328U($l11 + 8544)) !== 1))) { goto B2950; }
F613::run(($l11 + 8544) & 0xFFFFFFFF);
B2950:
namespace\__storeI328($l11 + 8544, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 8712) & 0xFFFFFFFF, 111);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1641; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1625; }
namespace\__storeF64($l11 + 8288, $l31);
goto B1639;
B2941:
if (($l17)) { goto B1638; }
namespace\__copy($__bloodpdfEngineM, $l64, $l62, 104);
if ((((namespace\__loadI328U($l11 + 8544)) !== 1))) { goto B2969; }
F613::run(($l11 + 8544) & 0xFFFFFFFF);
B2969:
namespace\__storeI328($l11 + 8544, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 8712) & 0xFFFFFFFF, 111);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1640; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1625; }
$l30 = (namespace\__loadF64($l11 + 8280));
$l28 = (namespace\__loadF64($l11 + 8288)) - $l31;
if ((($l30 > $l28))) { goto B2982; }
if ((($l28 != $l28))) { goto B2982; }
if ((($l30 == $l28))) { goto B2991; }
$l30 = $l28;
goto B2982;
B2991:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
B2982:
namespace\__storeF64($l11 + 8288, $l31);
namespace\__storeF64($l11 + 8280, $l30);
goto B1639;
B1642:
$l19 = 1;
$l32 = (namespace\__loadF64($l11 + 8256));
$l29 = $l26;
goto B1638;
B1641:
namespace\f45(592564970, 1104);
namespace\__trap();
B1640:
namespace\f45(592564970, 1151);
namespace\__trap();
B1639:
$l29 = 0;
$l32 = 0.0;
$l19 = 0;
B1638:
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l11 + 8544));
continue 1;
B1637:
break;
}
$l19 = 1;
B1625:
$l33 = (namespace\__loadI328U($l11 + 8544));
$l37 = $l33 | ((int)((($l35 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))));
$l28 = (namespace\__loadF64($l11 + 8280));
if (((($l19 & 1) === 0))) { goto B3033; }
if (((((int)(($l32 > (0.0)))) === 0))) { goto B3033; }
if (($l37)) { goto B3033; }
$l30 = $l88;
$t840 = namespace\__loadF64($l11 + 8288);
$l32 = $l32 + ($t840 - $l31);
if ((($l88 < $l32))) { goto B3041; }
$l30 = $l88;
if ((($l32 != $l32))) { goto B3041; }
if ((($l88 == $l32))) { goto B3049; }
$l30 = $l32;
goto B3041;
B3049:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l88))[1]))))[1];
B3041:
if ((($l28 > $l30))) { goto B3057; }
if ((($l30 != $l30))) { goto B3057; }
if ((($l28 == $l30))) { goto B3062; }
$l28 = $l30;
goto B3057;
B3062:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B3057:
namespace\__storeF64($l11 + 8280, $l28);
B3033:
$l28 = ($l37) ? ((($l88 > $l28)) ? $l88 : $l28) : $l28;
$l41 = (namespace\__loadI64($l11 + 8272));
if ((($l41 === 0))) { goto B3075; }
if ((($l28 > (0.0)))) { goto B3074; }
B3075:
$l30 = $l31 + $l28;
goto B3073;
B3074:
if (($l39 & 255)) { goto B3088; }
$l14 = 0;
goto B3087;
B3088:
$l14 = (\is_int($v64 = $l56 - $l41) ? $v64 : namespace\__sub64($l56, $l41));
if (((($l56 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3086; }
$l41 = ((($l56 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l56;
B3087:
$l30 = $l31 + $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B3073; }
$l5 = (namespace\f74(($l11 + 8496) & 0xFFFFFFFF, 24, 1185129941));
namespace\__storeF64($l5 + 16, $l30);
namespace\__storeF64($l5 + 8, $l31);
namespace\__storeF64($l5, $l54 + ($l49 + ($l85 + ($l55 * (namespace\__u64tof($l14))))));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B3086:
namespace\f45(592564970, 1332);
namespace\__trap();
B3073:
$l32 = 0.0;
$l21 = 1;
$l17 = 0;
if ((($l37 === 0))) { continue 2; }
goto B1143;
B1341:
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
break;
}
B1155:
if (((($l5 & 255) === 1))) { goto B1153; }
goto B1146;
B1154:
if (((($l5 & 255) !== 1))) { goto B1146; }
B1153:
F613::run(($l11 + 8544) & 0xFFFFFFFF);
B1146:
F638::run($l23, $l73, $l72);
$t857 = namespace\__loadI32($l11 + 736);
$t858 = namespace\__loadI64($l11 + 744);
$t859 = namespace\__loadI64($l11 + 752);
namespace\f456($t857, $t858, $t859);
goto B901;
B1145:
$l5 = $l17;
B1144:
if ((((($l21 | $l19) & 1) === 0))) { goto B1142; }
$l33 = $l17;
B1143:
$l19 = ((int)(!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) & ((int)((($l33 & 255) === 0)));
$l28 = ($l19) ? $l52 : (($l77) ? $l52 : (0.0));
$l31 = 0.0;
$l30 = $l30 - $l87;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B3155; }
$l31 = $l30;
if ((($l30 != (0.0)))) { goto B3155; }
$l31 = 0.0;
B3155:
namespace\__storeF64($l11 + 1096, (namespace\__loadF64($l11 + 720)));
namespace\__storeF64($l11 + 1088, $l82);
$t864 = namespace\__loadF64($l11 + 704);
namespace\__storeF64($l11 + 1080, $l84 + $t864);
$l31 = ($l79 + $l31) + $l28;
$l31 = ($l19) ? $l31 : ((($l81 > $l31)) ? $l81 : $l31);
namespace\__storeF64($l11 + 1104, $l31);
$l28 = ($l31 - $l79) - $l28;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B3173; }
if ((($l28 != (0.0)))) { goto B3172; }
B3173:
$l28 = 0.0;
B3172:
namespace\__storeF64($l11 + 1072, $l28);
namespace\__storeF64($l11 + 1064, (namespace\__loadF64($l11 + 8696)));
namespace\__storeF64($l11 + 1056, $l87);
namespace\__storeF64($l11 + 1048, $l85);
if ((($l78 === 0))) { goto B3187; }
F458::run($l0, ($l11 + 704) & 0xFFFFFFFF, $l42, $l82);
B3187:
F639::run(($l11 + 944) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 1080) & 0xFFFFFFFF, ($l11 + 1048) & 0xFFFFFFFF, $l76, $l19, ($l11 + 8520) & 0xFFFFFFFF, $l18, $l20, $l40);
$l14 = (F148::run(($l11 + 944) & 0xFFFFFFFF, $l40));
$l41 = (namespace\__loadI64($l0 + 2624));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1139; }
$l5 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B3201; }
namespace\__store24($l11 + 8712, 0, $l41, $l5);
namespace\f149(($l11 + 8712) & 0xFFFFFFFF, $l41, $l41, 1185129941);
$l5 = (namespace\__loadI32($l11 + 8712));
$l41 = (namespace\__loadI64($l11 + 8720));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l11 + 8728)), $l41, $l5);
B3201:
$l17 = namespace\__mul32((($l14 & 0xFFFFFFFF)), 696);
$l37 = ($l5 + $l17) & 0xFFFFFFFF;
$l5 = ($l37 + 456) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l37 + 472) & 0xFFFFFFFF))) === 0))) { goto B3223; }
namespace\f85((namespace\__loadI6432U($l5)));
B3223:
namespace\__zero24($l5);
$l17 = ((namespace\__loadI32($l40)) + $l17) & 0xFFFFFFFF;
$l5 = ($l17 + 480) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l17 + 496) & 0xFFFFFFFF))) === 0))) { goto B3236; }
namespace\f85((namespace\__loadI6432U($l5)));
B3236:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l11 + 8512)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l11 + 8504)));
namespace\__storeI64($l5, (namespace\__loadI64($l11 + 8496)));
F600::run($l0, $l42, ($l11 + 944) & 0xFFFFFFFF);
$l76 = 0;
namespace\__storeI328($l0 + 3270, 0);
$t888 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l31 + $t888);
$l17 = 0;
if (($l19)) { continue 2; }
F467::run($l0);
$t890 = namespace\__loadI6432U($l0 + 3224);
F469::run($l0, $l6, $l7, $l8, $l9, $l10, $t890);
$l17 = $l33;
continue 2;
B1142:
if ((((namespace\__loadI64($l11 + 8512)) === 0))) { goto B3263; }
namespace\f85((namespace\__loadI6432U($l11 + 8496)));
B3263:
$t894 = namespace\__loadI32($l11 + 8520);
$t895 = namespace\__loadI64($l11 + 8528);
$t896 = namespace\__loadI64($l11 + 8536);
namespace\f154($t894, $t895, $t896);
F467::run($l0);
continue 1;
}
B1139:
break;
}
namespace\f48(592564970, 1499);
namespace\__trap();
B1046:
namespace\f48(592564970, 47);
namespace\__trap();
B1030:
namespace\f48(592564970, 8);
namespace\__trap();
B975:
namespace\f45(1903025958, 1052);
namespace\__trap();
B905:
namespace\f48(1903025958, 982);
namespace\__trap();
B904:
namespace\f48(1903025958, 971);
namespace\__trap();
B903:
namespace\f45(1903025958, 943);
namespace\__trap();
B902:
$t897 = ($l15 + 4294967291) & 0xFFFFFFFF;
if ($t897 === 0) { goto B3306; } elseif ($t897 === 1) { goto B3308; } else { goto B3307; }
B3308:
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B3316; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F640::run($l0, ($l11 + 5112) & 0xFFFFFFFF, $l2, $l6, $l7, $l8, $l9, $l10);
B3316:
namespace\__storeI328($l0 + 3269, 1);
F610::run($l0, $l27);
goto B103;
B3307:
if ((($l15 !== 4))) { goto B3305; }
if (((($l25 & 255) > 1))) { goto B3305; }
B3306:
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B3302; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1432) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
$l25 = ($l0 + 2688) & 0xFFFFFFFF;
$l98 = (F615::run(($l11 + 1432) & 0xFFFFFFFF, $l18, $l25));
namespace\__storeI64($l11 + 10632, (namespace\__loadI64($l11 + 1480)));
$l73 = (namespace\__loadI64($l11 + 1472));
namespace\__storeI64($l11 + 10624, $l73);
$l35 = (namespace\__loadI64($l11 + 1464));
namespace\__storeI64($l11 + 10616, $l35);
$l14 = 0;
namespace\__storeI64($l11 + 1464, 0);
namespace\__storeI64($l11 + 1472, 0);
namespace\__storeI64($l11 + 1480, 0);
$l5 = ($l35 & 0xFFFFFFFF);
if ((($l73 === 0))) { goto B3354; }
$l1 = ($l5 + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 !== $l14))) { goto B3361; }
$l14 = $l73;
goto B3358;
B3361:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (((((F641::run($l1, $l18, $l20)) & 1) === 0))) { continue 1; }
break;
}
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
B3358:
$l15 = 1;
$l33 = (namespace\__loadI32($l11 + 1516));
if (($l13 & 1)) { goto B3382; }
$t914 = namespace\__loadI64($l0 + 1568);
$l101 = $l33;
if ((!(($l101 ^ \PHP_INT_MIN) < ($t914 ^ \PHP_INT_MIN)))) { goto B3379; }
$l15 = (int)(((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF))) !== 2));
goto B3381;
B3382:
$t918 = namespace\__loadI64($l0 + 1568);
$l101 = $l33;
if ((!(($l101 ^ \PHP_INT_MIN) < ($t918 ^ \PHP_INT_MIN)))) { goto B3380; }
B3381:
$l26 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3073) & 0xFFFFFFFF)));
$l38 = (namespace\__loadI328U($l11 + 1534));
if ((($l13 | ((int)(($l38 === 5)))) & 1)) { goto B3405; }
$l28 = (F451::run($l0));
$l31 = (namespace\__loadF64($l11 + 1456));
if ((($l31 > ($l28 + (0.02))))) { goto B3405; }
if ((((int)(!(($l14 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) | ($l15 ^ 1))) { goto B3416; }
$t928 = namespace\f464($l0);
if ((($l31 > ($t928 + (0.02))))) { goto B3405; }
B3416:
namespace\__zero24($l11 + 10592);
$l39 = 0;
goto B3404;
B3405:
namespace\__zero24($l11 + 10592);
$l1 = ((namespace\__loadI32($l0 + 3248)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B3402; }
namespace\__storeI32($l0 + 3248, $l1);
$l35 = (namespace\__loadI64($l11 + 10632));
namespace\__storeI64($l11 + 10632, 0);
namespace\__storeI64($l11 + 10616, 0);
namespace\__storeI64($l11 + 10624, 0);
$l14 = $l73;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B3444; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, $l1, 104);
if ((($l35 !== 0))) { goto B3450; }
F310::run(($l11 + 1544) & 0xFFFFFFFF);
B3450:
$t935 = namespace\__loadI64($l0 + 1568);
$l4 = (namespace\__loadI32($l11 + 1628));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t935 ^ \PHP_INT_MIN)))) { goto B3403; }
namespace\f454((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) === 2)) ? (($l11 + 10592) & 0xFFFFFFFF) : (($l11 + 10616) & 0xFFFFFFFF), ($l11 + 1544) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B3444:
$l14 = (namespace\__loadI64(0 + 1299160));
$l41 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l41 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1)))) | ($l14 & -4294967296));
namespace\f154($l5, ($l5) ? ((($l35 === 0)) ? $l73 : 0) : $l73, $l35);
namespace\__storeI6432(0 + 1299160, $l14);
$l39 = 1;
$l73 = (namespace\__loadI64($l11 + 10624));
B3404:
$l14 = 0;
$l1 = 0;
$l35 = 0;
if ((($l73 === 0))) { goto B3481; }
namespace\f78(($l11 + 88) & 0xFFFFFFFF, 0, 0, 0, 8, $l73, 0, 2668262901);
$l1 = (namespace\__loadI32($l11 + 88));
$l35 = (namespace\__loadI64($l11 + 104));
B3481:
namespace\__store24($l11 + 9688, $l35, 0, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 === $l14))) { goto B3494; }
namespace\__storeI64((namespace\f74(($l11 + 9688) & 0xFFFFFFFF, 8, 2668262901)), $l14);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B3494:
if ((((1 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3505; }
$l19 = (namespace\__loadI32($l11 + 10616));
$l97 = (namespace\__loadI64($l11 + 9696));
$l3 = (namespace\__loadI32($l11 + 9688));
goto B3303;
B3505:
namespace\__storeI64($l11 + 9424, (namespace\__loadI64($l11 + 9704)));
namespace\__storeI64($l11 + 9416, (namespace\__loadI64($l11 + 9696)));
namespace\__storeI64($l11 + 9408, (namespace\__loadI64($l11 + 9688)));
F642::run(($l11 + 9408) & 0xFFFFFFFF);
$l19 = (namespace\__loadI32($l11 + 10616));
$l97 = (namespace\__loadI64($l11 + 9696));
$l3 = (namespace\__loadI32($l11 + 9688));
$l37 = (namespace\__loadI32($l11 + 9408));
$l43 = (namespace\__loadI64($l11 + 9416));
$l72 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l72 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3304; }
$l56 = $l72 << (1 & 63);
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3546; }
$l1 = 0;
$l14 = $l73;
$l35 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3554; }
$l72 = $l56;
continue 3;
B3554:
if ((($l35 === 0))) { goto B3560; }
$t963 = namespace\__loadI64((($l37 + $l1) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + $l1) & 0xFFFFFFFF), $t963);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
B3560:
break;
}
namespace\f48(1334131450, 315);
namespace\__trap();
B3546:
$l14 = (\is_int($v64 = $l41 + $l56) ? $v64 : namespace\__add64($l41, $l56));
$l99 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l73 : $l14;
$l4 = ($l37 + (((($l41 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l41 + $l72) ? $v64 : namespace\__add64($l41, $l72));
$l51 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l73 : $l14;
$l24 = $l51;
$l35 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3585; }
if (((($l24 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN)))) { goto B3584; }
B3585:
$l14 = 0;
$l90 = (\is_int($v64 = $l51 - $l35) ? $v64 : namespace\__sub64($l51, $l35));
$l90 = ((($l51 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN))) ? 0 : $l90;
$l51 = (\is_int($v64 = $l97 - $l35) ? $v64 : namespace\__sub64($l97, $l35));
$l51 = ((($l97 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? 0 : $l51;
$l17 = ($l3 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = 0;
$l1 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = (\is_int($v64 = $l41 + $l14) ? $v64 : namespace\__add64($l41, $l14));
if ((($l90 !== $l14))) { goto B3603; }
$l14 = (\is_int($v64 = $l99 - $l24) ? $v64 : namespace\__sub64($l99, $l24));
$l14 = ((($l99 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l41 = (\is_int($v64 = $l97 - $l24) ? $v64 : namespace\__sub64($l97, $l24));
$l41 = ((($l97 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? 0 : $l41;
$l4 = ($l3 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3614; }
$l41 = $l99;
continue 4;
B3614:
if ((($l41 === 0))) { goto B3620; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3611; }
namespace\__storeI64($l1, (namespace\__loadI64($l4)));
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
B3620:
break;
}
namespace\f48(1334131450, 286);
namespace\__trap();
B3611:
namespace\f48(1334131450, 282);
namespace\__trap();
B3603:
if ((($l51 === $l14))) { goto B3642; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3599; }
$t973 = namespace\__loadI64((($l17 + $l5) & 0xFFFFFFFF));
namespace\__storeI64((($l4 + $l5) & 0xFFFFFFFF), $t973);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
B3642:
break;
}
namespace\f48(1334131450, 260);
namespace\__trap();
B3599:
namespace\f48(1334131450, 256);
namespace\__trap();
B3584:
if ((!(($l24 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B3662; }
$l14 = (namespace\__loadI64((($l3 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3537; }
$l90 = (namespace\__loadI64((($l3 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l90 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3536; }
$t979 = namespace\__loadF64((((($l19 + (namespace\__mul32((($l90 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t980 = namespace\__loadF64((((($l19 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
if ((($t979 > ($t980 + (0.5))))) { goto B3674; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3535; }
namespace\__storeI64($l4, $l90);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
goto B3673;
B3674:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3534; }
namespace\__storeI64($l4, $l14);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
B3673:
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
continue 1;
B3662:
break;
}
break;
}
break;
}
namespace\f48(1334131450, 212);
namespace\__trap();
B3537:
namespace\f48(1334131450, 208);
namespace\__trap();
B3536:
namespace\f48(1334131450, 200);
namespace\__trap();
B3535:
namespace\f48(1334131450, 217);
namespace\__trap();
B3534:
namespace\f48(1334131450, 230);
namespace\__trap();
B3403:
namespace\f48(1334131450, 116);
namespace\__trap();
B3402:
namespace\f45(1334131450, 104);
namespace\__trap();
B3380:
namespace\f48(1334131450, 57);
namespace\__trap();
B3379:
namespace\f48(1334131450, 48);
namespace\__trap();
B3354:
$t984 = namespace\__loadI64($l11 + 10632);
namespace\f154($l5, 0, $t984);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, 104);
F643::run($l0, ($l11 + 5112) & 0xFFFFFFFF, $l2);
goto B3302;
B3305:
if (((($l33 & 1) === 0))) { goto B3733; }
$l12 = (namespace\__loadI32($l0 + 3224));
$l31 = (namespace\__loadF64($l0 + 3144));
F621::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
if (((($l13 & 1) === 0))) { goto B3741; }
F644::run($l0, $l12, $l28 + $l31);
B3741:
namespace\__storeI328($l0 + 3269, 1);
goto B702;
B3733:
$l37 = (namespace\__loadI328U($l1));
$l9 = 0;
namespace\__storeI328($l1, 0);
if ((($l37 === 0))) { goto B3760; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1872) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
$t991 = namespace\__loadI64($l0 + 2280);
$l12 = (namespace\__loadI32($l11 + 1960));
if (((($l12 ^ \PHP_INT_MIN) < ($t991 ^ \PHP_INT_MIN)))) { goto B3759; }
namespace\f48(229756985, 5);
namespace\__trap();
B3760:
namespace\__storeI3216($l11 + 568, 0);
namespace\__zero24($l11 + 544);
$l44 = -1.0;
$l49 = 0.0;
$l30 = 0.0;
$l47 = 0.0;
$l91 = 0.0;
$l89 = 0.0;
$l55 = 0.0;
$l8 = 0;
$l6 = 0;
$l34 = 0;
$l31 = 0.0;
goto B3758;
B3759:
$t994 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32($l11 + 1956));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t994 ^ \PHP_INT_MIN)))) { goto B3757; }
$l12 = ((namespace\__loadI32($l0 + 2272)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l12 + 88));
$l91 = (namespace\__loadF64($l12 + 72));
$l89 = (namespace\__loadF64($l12 + 56));
$l55 = (namespace\__loadF64($l12 + 40));
$l54 = (namespace\__loadF64($l12 + 24));
$l88 = (namespace\__loadF64($l12 + 8));
$l19 = (namespace\__loadI32($l0 + 1560));
$l31 = (namespace\__loadF64($l12 + 32));
$l46 = (namespace\__loadF64($l12 + 64));
$l30 = (namespace\__loadF64($l12 + 48));
$l85 = (namespace\__loadF64($l12 + 80));
$l12 = (($l5 * 3128) & 0xFFFFFFFF);
$l9 = 1;
$t1009 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
$l8 = (($l14 === 0)) ? 1299392 : $t1009;
if (((F645::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l8, $l14)) & 1)) { goto B3820; }
$l9 = 0;
if ((((namespace\__loadI328U($l0 + 3274)) !== 1))) { goto B3820; }
$l9 = ((namespace\__loadI328U($l11 + 1975)) & 64) >> (6 & 31);
B3820:
$l5 = ($l19 + $l12) & 0xFFFFFFFF;
$l6 = (F453::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l20, $l8, $l14));
$l19 = (namespace\__loadI32($l0 + 2616));
$l14 = (namespace\__loadI64($l0 + 2624));
$l12 = 0;
$l8 = (namespace\__loadI32($l11 + 1964));
if ((($l8 === 4294967295))) { goto B3843; }
$l12 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3843; }
$l12 = (int)(((namespace\__loadI64((((($l19 + ((($l8 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B3843:
$l33 = $l9 | $l6;
$l38 = (namespace\__loadI328U($l5 + 3036));
$l47 = (namespace\__loadF64($l11 + 1880));
$l8 = (namespace\__loadI3216U($l11 + 1972));
F459::run(($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF, $l20, (($l14 === 0)) ? 1299392 : $l19, $l14);
$l19 = (int)(($l8 !== 0));
$l44 = -1.0;
if (((namespace\__loadI328U((($l5 + 1464) & 0xFFFFFFFF))))) { goto B3864; }
$l44 = $l88 + ($l54 + ($l55 + ($l89 + ($l91 + $l49))));
B3864:
$l25 = ($l1 + 1) & 0xFFFFFFFF;
$l30 = $l85 + $l30;
$l31 = $l46 + $l31;
$l8 = $l33 & 1;
$l6 = (int)(($l38 !== 0));
$l16 = $l12 | $l19;
$l14 = (namespace\__loadI64($l11 + 1912));
$t1029 = namespace\__loadI32($l11 + 1904);
$l12 = ((((namespace\__mul32((($l14 & 0xFFFFFFFF)), 104)) + $t1029) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l19 = ($l11 + 1904) & 0xFFFFFFFF;
$l34 = (namespace\__loadI328U($l5 + 3104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3886; }
$l49 = 0.0;
goto B3883;
B3886:
$t1032 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t1032 ^ \PHP_INT_MIN)))) { goto B3756; }
$l5 = ((namespace\__loadI32($l0 + 1560)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l5 + 3036) & 0xFFFFFFFF))) === 2))) { goto B3898; }
if ((((namespace\__loadI328U((($l5 + 3087) & 0xFFFFFFFF))) === 0))) { goto B3897; }
B3898:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 4294967192) & 0xFFFFFFFF;
continue 1;
B3897:
break;
}
$t1040 = namespace\__loadI32((($l12 + 88) & 0xFFFFFFFF));
F111::run(($l11 + 5112) & 0xFFFFFFFF, $t1040, $l20);
$l49 = 0.0;
$l46 = (namespace\__loadF64($l11 + 5128));
if (((((int)(($l46 > (0.0)))) === 0))) { goto B3883; }
$t1043 = namespace\__loadF64($l11 + 8720);
$t1044 = namespace\__loadF64($l11 + 8736);
$t1045 = namespace\__loadF64($l12 + 8);
$t1046 = namespace\__loadF64($l12 + 24);
$l49 = (namespace\f353((($t1043 + $t1044) - $t1045) - $t1046, 0.0, $l46));
B3883:
$t1048 = namespace\__loadI32($l0 + 3224);
$t1049 = F457::run($l0);
$t1050 = namespace\__loadF64($l0 + 3144);
F458::run($l0, ($l11 + 1872) & 0xFFFFFFFF, $t1048, $t1049 + $t1050);
$l14 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l35 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l19 + 8, 0);
$l41 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l19 + 16, 0);
namespace\__storeI64($l11 + 10656, $l41);
namespace\__storeI64($l11 + 10648, $l35);
namespace\__storeI64($l11 + 10640, $l14);
if ((($l33 | $l16) & 1)) { goto B3946; }
if ((($l38 === 0))) { goto B3945; }
B3946:
namespace\__copy($__bloodpdfEngineM, ($l11 + 5119) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B3953; }
F613::run($l1);
B3953:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l25, ($l11 + 5112) & 0xFFFFFFFF, 111);
goto B3944;
B3945:
namespace\f456(0, 0, 0);
B3944:
namespace\__storeI64($l11 + 546, (namespace\__loadI64($l11 + 10640)));
namespace\__storeI64($l11 + 554, (namespace\__loadI64($l11 + 10648)));
namespace\__storeI64($l11 + 562, (namespace\__loadI64($l11 + 10656)));
$l91 = (namespace\__loadF64($l11 + 8720));
$t1062 = namespace\__loadF64($l11 + 8736);
$l55 = $l91 + $t1062;
$l89 = (namespace\__loadF64($l11 + 8712));
B3758:
$l14 = (namespace\__loadI64($l11 + 546));
namespace\__storeI64($l11 + 546, 0);
namespace\__storeI64($l11 + 520, $l14);
$l14 = (namespace\__loadI64($l11 + 554));
namespace\__storeI64($l11 + 554, 0);
namespace\__storeI64($l11 + 528, $l14);
$l14 = (namespace\__loadI64($l11 + 562));
namespace\__storeI64($l11 + 562, 0);
namespace\__storeI64($l11 + 536, $l14);
if (($l37)) { goto B3990; }
$t1068 = namespace\__loadI32($l11 + 520);
$t1069 = namespace\__loadI64($l11 + 528);
$t1070 = namespace\__loadI64($l11 + 536);
namespace\f154($t1068, $t1069, $t1070);
$l12 = 0;
goto B103;
B3990:
if (((((int)(($l31 > (0.0)))) === 0))) { goto B4000; }
$t1072 = namespace\f464($l0);
if (((((int)(($l31 > $t1072))) === 0))) { goto B4000; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B4000; }
F467::run($l0);
B4000:
$l19 = 0;
if ((($l8 === 0))) { goto B4012; }
if (($l6)) { goto B4012; }
if (((((namespace\__loadI328U($l0 + 3276)) & 1) === 0))) { goto B4012; }
if (((namespace\__loadI32($l0 + 3248)))) { goto B4012; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B4012; }
$t1084 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
$l19 = (F646::run($l17, $l18, (($l14 === 0)) ? 1299392 : $t1084, $l14)) ^ 1;
B4012:
$l16 = ((($l6 | $l8) | $l9) & ($l19 ^ 4294967295)) & 1;
if ((($l16 === 0))) { goto B4032; }
$l12 = ((namespace\__loadI32($l0 + 3248)) + 1) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B3755; }
namespace\__storeI32($l0 + 3248, $l12);
B4032:
$t1090 = namespace\__loadI64($l0 + 2648);
$l5 = (namespace\__loadI32($l0 + 3224));
$l14 = $l5;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t1090 ^ \PHP_INT_MIN)))) { goto B3754; }
$l46 = (namespace\__loadF64($l0 + 3144));
$l41 = (namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B4054; }
F647::run(($l11 + 496) & 0xFFFFFFFF, $l0, $l5);
goto B4053;
B4054:
namespace\__zero24($l11 + 496);
B4053:
$l54 = (namespace\__loadF64($l0 + 3184));
$l88 = (namespace\__loadF64($l0 + 3176));
$l25 = (namespace\__loadI32($l0 + 3232));
if ((($l6 === 0))) { goto B4070; }
namespace\__storeI32($l0 + 3232, $l5);
$t1101 = namespace\__loadI64($l0 + 2648);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t1101 ^ \PHP_INT_MIN)))) { goto B3753; }
$l85 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 816) & 0xFFFFFFFF)));
namespace\__storeF64($l0 + 3184, $l47);
namespace\__storeF64($l0 + 3176, $l46 + $l85);
B4070:
$l12 = 0;
$l47 = (namespace\__loadF64($l0 + 3160));
$l85 = (namespace\__loadF64($l0 + 3152));
$t1107 = namespace\__loadI328U($l1);
if (((($l19 & ((int)(($t1107 !== 0)))) === 0))) { goto B4088; }
$t1109 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
F459::run(($l11 + 464) & 0xFFFFFFFF, $l17, $l20, (($l14 === 0)) ? 1299392 : $t1109, $l14);
$l48 = (namespace\__loadF64($l1 + 32));
$l94 = (namespace\__loadF64($l1 + 24));
$l95 = (namespace\__loadF64($l1 + 16));
$l83 = (namespace\__loadF64($l1 + 8));
$l20 = (namespace\__loadI328U($l1 + 111));
$l37 = (namespace\__loadI32($l1 + 100));
$l18 = (namespace\__loadI32($l1 + 96));
$l33 = (namespace\__loadI32($l1 + 92));
$l38 = (namespace\__loadI328U($l1 + 110));
$l35 = 0;
$l14 = (namespace\__loadI64($l11 + 504));
if ((($l14 === 0))) { goto B4115; }
namespace\f78(($l11 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, $l14, 0, 3806051917);
$l12 = (namespace\__loadI32($l11 + 112));
$l35 = (namespace\__loadI64($l11 + 128));
B4115:
namespace\__store24($l11 + 440, $l35, 0, $l12);
$l12 = (namespace\__loadI32($l11 + 496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B4132; }
$l35 = (namespace\__loadI64($l12));
namespace\__storeI64((namespace\f74(($l11 + 440) & 0xFFFFFFFF, 8, 3806051917)), $l35);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
B4132:
$l12 = (namespace\f255(($l0 + 3000) & 0xFFFFFFFF, 240, 3806051917));
namespace\__storeF64($l12 + 16, $l94);
namespace\__storeF64($l12 + 8, $l95);
namespace\__storeF64($l12, $l83);
namespace\__storeI64($l12 + 32, 0);
namespace\__storeI64($l12 + 40, 0);
namespace\__storeI64($l12 + 48, 0);
namespace\__storeI328($l12 + 103, $l20);
namespace\__storeI328($l12 + 102, $l38);
namespace\__storeI3216($l12 + 100, 0);
namespace\__storeI32($l12 + 96, 0);
namespace\__storeI32($l12 + 92, $l37);
namespace\__storeI32($l12 + 88, $l18);
namespace\__storeI32($l12 + 84, $l33);
namespace\__storeI32($l12 + 80, 0);
namespace\__storeI64($l12 + 72, -4167731427214848790);
namespace\__storeI64($l12 + 64, 0);
namespace\__storeI64($l12 + 56, -4167731427214848790);
namespace\__storeF64($l12 + 24, $l48);
namespace\__storeI64($l12 + 104, (namespace\__loadI64($l11 + 464)));
namespace\__storeI64($l12 + 112, (namespace\__loadI64($l11 + 472)));
namespace\__storeI64($l12 + 120, (namespace\__loadI64($l11 + 480)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l11 + 488)));
namespace\__storeI32($l12 + 224, $l5);
namespace\__storeF64($l12 + 160, $l2);
namespace\__storeF64($l12 + 168, $l46);
namespace\__storeI64($l12 + 176, $l41);
namespace\__storeF64($l12 + 184, $l31);
namespace\__storeF64($l12 + 192, $l30);
namespace\__storeI328($l12 + 233, $l23);
namespace\__storeI328($l12 + 232, $l9);
namespace\__storeF64($l12 + 200, $l32);
namespace\__storeI328($l12 + 234, (int)(($l44 >= (0.0))));
namespace\__storeF64($l12 + 208, $l85);
namespace\__storeF64($l12 + 216, $l47);
namespace\__storeI32($l12 + 228, 0);
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l11 + 440)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l11 + 448)));
namespace\__storeI64($l12 + 152, (namespace\__loadI64($l11 + 456)));
$t1136 = namespace\__loadI64($l0 + 3008);
namespace\__storeI64($l0 + 3008, (\is_int($v64 = $t1136 + 1) ? $v64 : namespace\__add64($t1136, 1)));
B4088:
$l12 = (int)(($l21 > 1));
$l20 = (int)(($l22 > 1));
if (((($l23 & 1) === 0))) { goto B4198; }
namespace\__storeF64($l0 + 3160, $l30 + $l47);
namespace\__storeF64($l0 + 3152, $l31 + $l85);
B4198:
$l26 = ($l12) ? $l21 : 1;
$l21 = ($l20) ? $l22 : 1;
$t1138 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l31 + $t1138);
if (((((int)(($l31 > (0.0)))) === 0))) { goto B4208; }
namespace\__storeI328($l0 + 3270, 0);
if ((($l36 === 0))) { goto B4208; }
namespace\__storeI328($l0 + 3269, 1);
B4208:
$l22 = $l3 & 1;
$l12 = ($l11 + 5416) & 0xFFFFFFFF;
$l3 = ($l11 + 5392) & 0xFFFFFFFF;
$l20 = ($l11 + 5368) & 0xFFFFFFFF;
$l37 = ($l11 + 5344) & 0xFFFFFFFF;
$l18 = ($l11 + 5320) & 0xFFFFFFFF;
$l33 = ($l11 + 5296) & 0xFFFFFFFF;
$l39 = ($l11 + 5224) & 0xFFFFFFFF;
$l38 = ($l11 + 5464) & 0xFFFFFFFF;
$l35 = $l26;
$l10 = $l21;
$l29 = $l29 & 1;
$l19 = $l19 & 1;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4229; }
$l26 = 0;
$l21 = (namespace\__loadI32($l1 + 100));
if ((($l21 === 4294967295))) { goto B4234; }
$t1145 = namespace\__loadI64($l0 + 2624);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t1145 ^ \PHP_INT_MIN)))) { goto B4234; }
$l26 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l40)) + ((($l21 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B4234:
if (($l26)) { goto B4246; }
if (((((namespace\__loadI3216U($l1 + 108)) & 65535) === 0))) { goto B4229; }
B4246:
F648::run($l0, $l17, $l2, $l46, $l31);
if ((($l36 === 0))) { goto B4229; }
namespace\__storeI328($l0 + 3269, 1);
B4229:
$t1153 = namespace\__loadI32($l11 + 520);
$l14 = (namespace\__loadI64($l11 + 528));
F460::run(($l11 + 296) & 0xFFFFFFFF, (($l14 === 0)) ? 1299392 : $t1153, $l14, $l0);
F623::run(($l11 + 272) & 0xFFFFFFFF, ($l11 + 520) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, $l1, 112);
namespace\__storeI328($l1, 0);
namespace\__storeI64($l11 + 5512, 0);
$l1 = (namespace\__loadI32($l0 + 3224));
namespace\__storeI32($l11 + 5504, $l1);
namespace\__fill($__bloodpdfEngineM, $l39, 0, 48);
namespace\__zero24($l38);
namespace\__storeI64($l33, (namespace\__loadI64($l11 + 296)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l11 + 304)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l11 + 312)));
namespace\__storeI64($l18, (namespace\__loadI64($l11 + 320)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l11 + 328)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l11 + 336)));
namespace\__storeI64($l37, (namespace\__loadI64($l11 + 344)));
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l11 + 352)));
namespace\__storeI64($l37 + 16, (namespace\__loadI64($l11 + 360)));
$l48 = (namespace\__loadF64($l0 + 3168));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l11 + 384)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l11 + 376)));
namespace\__storeI64($l20, (namespace\__loadI64($l11 + 368)));
namespace\__storeI64($l3, (namespace\__loadI64($l11 + 392)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l11 + 400)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l11 + 408)));
namespace\__storeI64($l12, (namespace\__loadI64($l11 + 416)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l11 + 424)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l11 + 432)));
namespace\__storeI328($l11 + 5724, $l27);
namespace\__storeF64($l11 + 5536, $l2);
$l12 = (int)(($l15 === 4));
namespace\__storeI64($l11 + 5496, ($l12) ? $l24 : 0);
namespace\__storeI64($l11 + 5488, $l12);
$l12 = 1;
namespace\__storeI328($l11 + 5727, $l13 & 1);
namespace\__storeF64($l11 + 5544, $l85);
namespace\__storeF64($l11 + 5552, $l47);
namespace\__storeF64($l11 + 5560, $l31);
namespace\__storeF64($l11 + 5568, $l30);
namespace\__storeF64($l11 + 5576, $l28);
namespace\__storeI328($l11 + 5726, $l22);
namespace\__storeI328($l11 + 5725, $l29);
namespace\__storeI64($l11 + 5584, $l35);
namespace\__storeI64($l11 + 5592, $l10);
namespace\__storeI328($l11 + 5731, $l23);
namespace\__storeI328($l11 + 5730, $l9);
namespace\__storeI328($l11 + 5729, $l6);
namespace\__storeI328($l11 + 5728, $l8);
$l2 = (namespace\__loadF64($l0 + 3144));
namespace\__storeI328($l11 + 5732, $l34);
namespace\__storeF64($l11 + 5616, $l44);
namespace\__storeF64($l11 + 5608, $l89);
namespace\__storeF64($l11 + 5600, $l32);
namespace\__storeI328($l11 + 5734, $l19);
namespace\__storeI328($l11 + 5733, $l16);
namespace\__storeF64($l11 + 5624, $l55);
namespace\__storeI32($l11 + 5712, $l5);
namespace\__storeI64($l11 + 5640, $l41);
namespace\__storeF64($l11 + 5632, $l46);
namespace\__storeI64($l11 + 5288, (namespace\__loadI64($l11 + 512)));
namespace\__storeI64($l11 + 5280, (namespace\__loadI64($l11 + 504)));
namespace\__storeI64($l11 + 5272, (namespace\__loadI64($l11 + 496)));
namespace\__storeI32($l11 + 5716, $l25);
namespace\__storeF64($l11 + 5680, $l91);
namespace\__storeF64($l11 + 5672, $l48);
namespace\__storeF64($l11 + 5664, $l49);
namespace\__storeF64($l11 + 5656, $l54);
namespace\__storeF64($l11 + 5648, $l88);
namespace\__storeI64($l11 + 5528, 0);
namespace\__storeI64($l11 + 5520, 0);
namespace\__storeI64($l11 + 5456, (namespace\__loadI64($l11 + 288)));
namespace\__storeI64($l11 + 5448, (namespace\__loadI64($l11 + 280)));
namespace\__storeI64($l11 + 5440, (namespace\__loadI64($l11 + 272)));
namespace\__storeI32($l11 + 5720, $l1);
namespace\__storeF64($l11 + 5704, $l2);
namespace\__storeI64($l11 + 5696, $l14);
namespace\__storeI64($l11 + 5688, 0);
F649::run($l4, ($l11 + 5112) & 0xFFFFFFFF);
goto B103;
B3757:
namespace\f48(229756985, 13);
namespace\__trap();
B3756:
namespace\f48(229756985, 162);
namespace\__trap();
B3755:
namespace\f45(1903025958, 1328);
namespace\__trap();
B3754:
namespace\f48(1903025958, 1340);
namespace\__trap();
B3753:
namespace\f48(1903025958, 1377);
namespace\__trap();
B3304:
if ((((namespace\__loadI64($l11 + 9424)) === 0))) { goto B3303; }
namespace\f85($l37);
B3303:
$l41 = 1;
$l14 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? $l73 : 1), -1);
$l35 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN))) ? $l97 : 1), -1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B4400; }
if ((($l97 === 0))) { goto B4396; }
$l24 = (namespace\__loadI64($l3));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4397; }
if ((($l35 === 0))) { goto B4398; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l43 = (namespace\__loadI64($l3));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4399; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l97 = (\is_int($v64 = $l97 + -1) ? $v64 : namespace\__add64($l97, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$t1191 = namespace\__loadF64((((($l19 + (namespace\__mul32((($l43 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t1192 = namespace\__loadF64((((($l19 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l41 = namespace\__add64($l41, (((int)(($t1191 > ($t1192 + (0.5)))))));
continue 1;
}
B4400:
$l45 = 1;
if ((($l38 !== 5))) { goto B4429; }
$t1194 = namespace\__loadI64($l0 + 1568);
if ((!(($l101 ^ \PHP_INT_MIN) < ($t1194 ^ \PHP_INT_MIN)))) { goto B4428; }
$l14 = 0;
$l1 = ((namespace\__loadI32($l0 + 1560)) + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l1 + 2080));
$l45 = 1;
$l24 = (namespace\__loadI64((($l1 + 2224) & 0xFFFFFFFF)));
if ((($l24 !== 0))) { goto B4441; }
if (((($l35 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B4429; }
B4441:
$l4 = (namespace\__loadI32($l1 + 2216));
namespace\__storeI64($l11 + 5136, $l24);
namespace\__storeI32($l11 + 5128, (($l24 === 0)) ? 1299392 : $l4);
$l1 = (namespace\__loadI32($l1 + 2072));
namespace\__storeI64($l11 + 5120, $l35);
namespace\__storeI32($l11 + 5112, (($l35 === 0)) ? 1299392 : $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 2))) { goto B4459; }
$l45 = 0;
goto B4429;
B4459:
$l35 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ((($l11 + 5112) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1204 = namespace\__loadI64($l1 + 8);
$l14 = (\is_int($v64 = $t1204 + 1) ? $v64 : namespace\__add64($t1204, 1));
$l1 = ((namespace\__loadI32($l1)) + 54) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + 64) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((((int)(($l14 === 0))) === 0))) { goto B4474; }
$l14 = $l35;
continue 2;
B4474:
$l5 = (namespace\__loadI328U((($l1 + 4294967290) & 0xFFFFFFFF)));
$t1208 = namespace\__loadI328U($l1);
$l3 = ((int)(($l5 === 5))) & ((int)((((($t1208 + 4294967295) & 0xFFFFFFFF) & 255) < 3)));
$l1 = $l4;
if (((((($l5 + 4294967295) & 0xFFFFFFFF) & 255) < 3))) { continue 1; }
$l1 = $l4;
if (($l3)) { continue 1; }
break;
}
break;
}
B4429:
$t1211 = namespace\__loadI32($l0 + 3224);
$t1212 = F457::run($l0);
$t1213 = namespace\__loadF64($l0 + 3144);
F458::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $t1211, $t1212 + $t1213);
$t1214 = namespace\__loadI64($l0 + 2280);
$l1 = (namespace\__loadI32($l11 + 1520));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1214 ^ \PHP_INT_MIN)))) { goto B4500; }
$l1 = ((namespace\__loadI32($l0 + 2272)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 80));
$l31 = (namespace\__loadF64($l1 + 48));
$t1220 = namespace\__loadF64($l1 + 32);
$t1221 = namespace\__loadF64($l1 + 64);
$l55 = $t1220 + $t1221;
$l96 = 0;
if (($l39)) { goto B4516; }
$t1223 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
$l96 = (F453::run(($l11 + 1432) & 0xFFFFFFFF, $l18, $l20, (($l14 === 0)) ? 1299392 : $t1223, $l14));
B4516:
if (((((int)(($l55 > (0.0)))) === 0))) { goto B4525; }
$t1227 = namespace\f464($l0);
if (((((int)(($l55 > $t1227))) === 0))) { goto B4525; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B4525; }
F467::run($l0);
B4525:
$l62 = (namespace\__loadI32($l0 + 3224));
namespace\__storeI32($l11 + 828, $l62);
$l89 = (namespace\__loadF64($l0 + 3144));
namespace\__storeF64($l11 + 704, $l89);
$t1233 = namespace\__loadI64($l0 + 2648);
if ((!(($l62 ^ \PHP_INT_MIN) < ($t1233 ^ \PHP_INT_MIN)))) { goto B4542; }
namespace\__storeI64($l11 + 10280, (namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l62 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))));
if ((($l39 === 0))) { goto B4550; }
F647::run(($l11 + 1768) & 0xFFFFFFFF, $l0, $l62);
goto B4549;
B4550:
namespace\__zero24($l11 + 1768);
B4549:
namespace\__storeI64($l11 + 5016, 0);
namespace\__storeI328($l11 + 10248, 1);
$t1238 = namespace\__loadI64($l0 + 1568);
if ((!(($l101 ^ \PHP_INT_MIN) < ($t1238 ^ \PHP_INT_MIN)))) { goto B4562; }
$l54 = $l31 + $l28;
$l88 = (namespace\__loadF64($l0 + 3160));
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B4569; }
namespace\__storeF64($l0 + 3160, $l54 + $l88);
B4569:
$l23 = ($l0 + 3144) & 0xFFFFFFFF;
$t1244 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l55 + $t1244);
$t1245 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
F459::run(($l11 + 5112) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l20, (($l14 === 0)) ? 1299392 : $t1245, $l14);
$l28 = (namespace\__loadF64($l11 + 5120));
F623::run(($l11 + 1328) & 0xFFFFFFFF, ($l11 + 10616) & 0xFFFFFFFF);
$l68 = (namespace\__loadI328U($l0 + 3274));
namespace\__storeI328($l0 + 3274, $l68 | ($l13 & 1));
$l34 = ($l0 + 1616) & 0xFFFFFFFF;
$l16 = ($l0 + 2320) & 0xFFFFFFFF;
$l38 = ($l0 + 1896) & 0xFFFFFFFF;
$l69 = $l15 ^ 1;
$l92 = $l39 & ($l98 ^ 1);
$l42 = ((($l11 + 8712) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l36 = ((($l11 + 10377) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l71 = (($l11 + 1872) & 0xFFFFFFFF) | 1;
$l64 = ((($l11 + 10640) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l90 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l90 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4395; }
if (((namespace\__loadI328U($l0 + 3271)))) { goto B4607; }
$l24 = (namespace\__loadI64($l11 + 9696));
if ((!(($l90 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4599; }
$l19 = (namespace\__loadI32($l11 + 9688));
$l60 = ((($l90 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l19 + $l60) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l3));
$l35 = (namespace\__loadI64($l11 + 1336));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4604; }
$l4 = (namespace\__loadI32($l11 + 1328));
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1)))) { goto B4606; }
$l46 = 0.0;
$l32 = 0.0;
goto B4605;
B4607:
$t1261 = namespace\__loadI32($l11 + 1328);
$t1262 = namespace\__loadI64($l11 + 1336);
$t1263 = namespace\__loadI64($l11 + 1344);
F638::run($t1261, $t1262, $t1263);
if (((((int)(((namespace\__loadI64($l11 + 9704)) === 0))) === 0))) { goto B4394; }
goto B4393;
B4606:
$l46 = (namespace\__loadF64($l1 + 16));
$t1267 = namespace\__loadF64($l1 + 32);
$l32 = $l46 + $t1267;
B4605:
$l47 = $l46 - $l28;
$l49 = (((int)(($l47 >= (0.0)))) ^ ((int)(($l47 != (0.0))))) ? (0.0) : $l47;
$l51 = (\is_int($v64 = $l90 + -1) ? $v64 : namespace\__add64($l90, -1));
$l21 = (namespace\__loadI328U($l11 + 1534)) & 255;
$l17 = (int)(($l21 !== 5));
$l43 = $l90;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l32 + (-1.0);
$l44 = ($l32 + $l49) - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l43;
$l43 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l15 = (int)(!(($l43 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)));
if (($l15)) { goto B4663; }
if ((!(($l43 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4669; }
$l5 = ($l19 + (((($l43 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l5));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4672; }
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1)))) { goto B4679; }
$l28 = 0.0;
$l31 = 0.0;
goto B4678;
B4679:
$t1275 = namespace\__loadF64($l1 + 32);
$l31 = (namespace\__loadF64($l1 + 16));
$l28 = $t1275 + $l31;
B4678:
if (((((int)(($l31 < $l30))) === 0))) { goto B4663; }
if (($l17)) { goto B4662; }
$t1279 = namespace\f464($l0);
if (((((int)(($l44 > ($t1279 + (0.02))))) === 0))) { goto B4662; }
$l14 = (namespace\__loadI64($l5));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4700; }
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4662; }
$l14 = (namespace\__loadI64($l0 + 1568));
$l5 = (namespace\__loadI32($l1 + 92));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4710; }
$l33 = (namespace\__loadI32($l0 + 1560));
$l5 = ($l33 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1289 = namespace\__loadI328U($l5 + 3074);
$l37 = (F650::run($l26, $t1289));
if (((namespace\__loadI328U($l5 + 3036)))) { goto B4662; }
if ((((namespace\__loadI328U((($l5 + 1608) & 0xFFFFFFFF))) === 0))) { goto B4662; }
$l5 = $l37 & 255;
if ((($l5 > 4))) { goto B4662; }
if ((($l5 === 3))) { goto B4662; }
$l99 = (namespace\__loadI64($l0 + 2280));
$l5 = (namespace\__loadI32($l1 + 96));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN)))) { goto B4709; }
$t1300 = namespace\__loadF64($l1 + 16);
$l29 = (namespace\__loadI32($l0 + 2272));
$t1302 = namespace\__loadF64((($l29 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = $t1300 - $t1302;
$l91 = $l31 + (-1.0);
$l85 = $l31 + (0.5);
$l22 = ($l14 & 0xFFFFFFFF);
$l14 = $l51;
$l5 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B4663; }
$l97 = (namespace\__loadI64($l5));
if ((!(($l97 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4756; }
$l1 = ($l4 + (namespace\__mul32((($l97 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4754; }
$l37 = (namespace\__loadI32($l1 + 96));
if ((!(($l37 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN)))) { goto B4765; }
$l31 = (namespace\__loadF64($l1 + 16));
$t1311 = namespace\__loadF64($l1 + 32);
$l37 = ($l29 + ((($l37 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1312 = namespace\__loadF64($l37 + 16);
if ((((($l31 + $t1311) + $t1312) <= $l85))) { goto B4754; }
$t1314 = namespace\__loadF64($l37);
if (((($l31 - $t1314) > $l91))) { goto B4662; }
$l1 = (namespace\__loadI32($l1 + 92));
if ((($l1 >= $l22))) { goto B4755; }
$l1 = ($l33 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 3036)))) { goto B4662; }
if ((((namespace\__loadI32($l1 + 588)) > 1))) { goto B4662; }
if (((namespace\__loadI32($l1 + 592)))) { goto B4662; }
$l97 = (namespace\__loadI64((($l1 + 552) & 0xFFFFFFFF)));
$t1325 = namespace\__loadI64((($l1 + 544) & 0xFFFFFFFF));
if (((((($l97 < -6917529027641081856)) ? (((($l97 >> 56) & 255)) & 31) : $t1325) !== 0))) { goto B4662; }
$l97 = (namespace\__loadI64((($l1 + 2208) & 0xFFFFFFFF)));
$t1328 = namespace\__loadI64((($l1 + 2200) & 0xFFFFFFFF));
if (((((($l97 < -6917529027641081856)) ? (((($l97 >> 56) & 255)) & 31) : $t1328) !== 0))) { goto B4662; }
if (((namespace\__loadI328U((($l1 + 1488) & 0xFFFFFFFF))))) { goto B4662; }
if (((((int)(((namespace\__loadF64($l1 + 2928)) <= (0.0)))) === 0))) { goto B4662; }
$t1334 = namespace\__loadI328U($l1 + 3074);
if (((((F650::run($l26, $t1334)) & 255) < 2))) { goto B4754; }
goto B4662;
B4765:
namespace\f48(2003119852, 38);
namespace\__trap();
B4756:
namespace\f48(2003119852, 33);
namespace\__trap();
B4755:
namespace\f48(308796871, 1);
namespace\__trap();
B4754:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B4710:
namespace\f48(2048776097, 1);
namespace\__trap();
B4709:
namespace\f48(2003119852, 21);
namespace\__trap();
B4700:
namespace\f48(2003119852, 1);
namespace\__trap();
B4672:
namespace\f48(1334131450, 576);
namespace\__trap();
B4669:
namespace\f48(1334131450, 578);
namespace\__trap();
B4663:
$l30 = 0.0;
$l28 = $l32 - $l46;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B4846; }
$l30 = $l28;
if ((($l28 != (0.0)))) { goto B4846; }
$l30 = 0.0;
B4846:
$l1 = ((int)(($l90 === 0))) & ((int)(($l21 === 5)));
$l5 = $l1 | (((int)(($l47 >= (0.0)))) ^ 1);
$l1 = ($l5 ^ ($l5 | ((int)(($l47 != (0.0)))))) ^ $l1;
$l99 = (namespace\__loadI64($l11 + 5016));
$l31 = 0.0;
if ((($l43 !== $l73))) { goto B4861; }
$l31 = 0.0;
if ((($l99 === 0))) { goto B4861; }
$l5 = (F651::run(($l11 + 1432) & 0xFFFFFFFF, $l18));
$t1343 = namespace\__loadF64($l0 + 3160);
$l31 = ($l5 & 1) ? ((($t1343 == $l88)) ? $l54 : (0.0)) : (0.0);
B4861:
$l28 = ($l1) ? $l47 : (0.0);
$l1 = 0;
$l14 = $l90;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l19 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4892; }
$l24 = (namespace\__loadI64($l1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4891; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l4 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { continue 1; }
break;
}
$t1349 = namespace\__loadI64($l0 + 1568);
$l1 = (namespace\__loadI32($l5 + 92));
if (((($l1 ^ \PHP_INT_MIN) < ($t1349 ^ \PHP_INT_MIN)))) { goto B4890; }
namespace\f48(1334131450, 719);
namespace\__trap();
B4892:
$l33 = (F466::run($l17));
$l37 = 0;
$l1 = 0;
$t1353 = namespace\__loadI328U($l0 + 3270);
if ((($l69 | $t1353) & 1)) { goto B4921; }
$l1 = 0;
$t1355 = namespace\f464($l0);
if (((((int)((($l30 + $l28) > ($t1355 + (0.02))))) === 0))) { goto B4921; }
$l1 = 0;
$t1357 = namespace\f464($l0);
$t1358 = namespace\__loadI328U($l11 + 10248);
$l47 = $t1357 - ((($l99 !== 0)) ? $l28 : (($t1358 & 1) ? $l28 : (0.0)));
if ((($l47 <= (1.0)))) { goto B4921; }
$l51 = (\is_int($v64 = $l90 + -1) ? $v64 : namespace\__add64($l90, -1));
$l85 = $l47 + (-0.5);
$l19 = ($l19 + $l60) & 0xFFFFFFFF;
$l1 = 0;
$l24 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l1;
$l14 = (\is_int($v64 = $l51 + $l24) ? $v64 : namespace\__add64($l51, $l24));
$l1 = ($l19 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B4941; }
$l97 = (namespace\__loadI64($l1));
if ((!(($l97 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4889; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l5 = ($l4 + (namespace\__mul32((($l97 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { continue 1; }
break;
}
$l44 = (namespace\__loadF64($l5 + 16)) - $l46;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B4965; }
if ((($l44 != (0.0)))) { goto B4964; }
B4965:
$l44 = 0.0;
B4964:
$l1 = 1;
if ((($l44 >= $l85))) { continue 1; }
$t1369 = namespace\__loadF64($l5 + 32);
$l49 = $l47 - $l44;
$l91 = $l49 + (0.02);
if (((((int)(($t1369 <= $l91))) === 0))) { goto B4978; }
$l22 = 1;
$l1 = $l29;
continue 1;
B4978:
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (((((F641::run($l5, $l18, $l20)) & 1) === 0))) { goto B4988; }
if ((((F652::run($l5, $l18, $l20, $l49)) > $l91))) { goto B4988; }
$l1 = 1;
if (((F619::run($l5, $l49, $l18, $l20, 0)) & 1)) { goto B4988; }
$l22 = 1;
continue 1;
B4988:
$l1 = 1;
if ((($l44 > (0.5)))) { continue 1; }
break;
}
$l1 = 0;
goto B4921;
B4941:
$l1 = $l29 & $l22;
B4921:
$l5 = 0;
if ((($l39 === 0))) { goto B4885; }
$l37 = $l1;
$l5 = $l1;
$t1379 = F451::run($l0);
if ((($l1 | (((int)(($l30 > ($t1379 + (0.02))))) ^ 4294967295)) & 1)) { goto B4885; }
$l37 = 1;
$t1381 = namespace\__loadI328U($l11 + 1534);
if ((($l98 | ((int)(($t1381 !== 5)))) & 1)) { goto B4886; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B4886; }
$t1385 = namespace\__loadF64($l0 + 3144);
$t1386 = namespace\__loadF64($l0 + 3152);
if ((($t1385 <= ($t1386 + (0.02))))) { goto B4886; }
$l51 = (\is_int($v64 = $l43 - $l90) ? $v64 : namespace\__sub64($l43, $l90));
$l97 = namespace\__add64(((\is_int($v64 = $l41 - $l90) ? $v64 : namespace\__sub64($l41, $l90))), 1);
$t1388 = namespace\f464($l0);
$l44 = ($l46 - $l28) + $t1388;
$l14 = 0;
$l1 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l97 !== $l14))) { goto B5040; }
$l14 = $l51;
goto B4887;
B5040:
$l24 = (namespace\__loadI64($l1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4888; }
$l5 = ($l4 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B5050; }
$t1394 = namespace\__loadF64($l5 + 16);
if (((F619::run(($l5 + 8) & 0xFFFFFFFF, $l44 - $t1394, $l18, $l20, 0)) & 1)) { goto B4887; }
B5050:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B4891:
namespace\f48(1334131450, 709);
namespace\__trap();
B4890:
$l5 = ((namespace\__loadI32($l0 + 1560)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l5 + 3083));
$l5 = (namespace\__loadI328U($l5 + 3082));
$t1400 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t1400 === 0) { goto B4884; } elseif ($t1400 === 1) { goto B4882; } elseif ($t1400 === 2) { goto B4883; } elseif ($t1400 === 3) { goto B4883; } elseif ($t1400 === 4) { goto B4883; } elseif ($t1400 === 5) { goto B4883; } else { goto B4882; }
B4889:
namespace\f48(1395797795, 18);
namespace\__trap();
B4888:
namespace\f48(1146629169, 5);
namespace\__trap();
B4887:
$l5 = (int)(!(($l14 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)));
goto B4885;
B4886:
$l5 = 1;
B4885:
if (((($l33 & 1) === 0))) { goto B5089; }
$l1 = (int)(($l99 === 0));
$t1402 = namespace\__loadI328U($l0 + 3270);
if (((($l1 & $t1402) !== 1))) { goto B5092; }
if (((((($l17 + 4294967289) & 0xFFFFFFFF) & 255) < 252))) { goto B5088; }
B5092:
$l5 = (namespace\__loadI328U($l11 + 10248));
F653::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l55, $l17, ($l11 + 828) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 10248) & 0xFFFFFFFF, ($l11 + 5016) & 0xFFFFFFFF);
if (((($l39 & ($l1 & $l5)) !== 1))) { goto B5088; }
$l89 = (namespace\__loadF64($l11 + 704));
$l62 = (namespace\__loadI32($l11 + 828));
F647::run(($l11 + 1224) & 0xFFFFFFFF, $l0, $l62);
if ((((namespace\__loadI64($l11 + 1784)) === 0))) { goto B5110; }
namespace\f85((namespace\__loadI6432U($l11 + 1768)));
B5110:
namespace\__storeI64($l11 + 1784, (namespace\__loadI64($l11 + 1240)));
namespace\__storeI64($l11 + 1776, (namespace\__loadI64($l11 + 1232)));
namespace\__storeI64($l11 + 1768, (namespace\__loadI64($l11 + 1224)));
goto B5088;
B5089:
$t1415 = namespace\__loadI328U($l0 + 3270);
if ((($l5 | $t1415) & 1)) { goto B5125; }
$t1417 = namespace\f464($l0);
if ((((($l30 + $l28) + $l31) > ($t1417 + (0.02))))) { goto B5129; }
if ((($l92 === 0))) { goto B5125; }
$t1420 = namespace\__loadF64($l0 + 3144);
$t1421 = namespace\__loadF64($l0 + 3152);
if (((((int)(($t1420 > ($t1421 + (0.02))))) === 0))) { goto B5125; }
$t1423 = namespace\f464($l0);
if (((((F654::run($l4, $l35, $l3, (\is_int($v64 = $l43 - $l90) ? $v64 : namespace\__sub64($l43, $l90)), ($l46 - $l28) + $t1423, 1, $l18)) & 1) === 0))) { goto B5125; }
B5129:
$l1 = (namespace\__loadI328U($l11 + 10248));
F653::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l55, 0, ($l11 + 828) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 10248) & 0xFFFFFFFF, ($l11 + 5016) & 0xFFFFFFFF);
if (((($l39 & ($l1 & ((int)(($l99 === 0))))) !== 1))) { goto B5088; }
$l89 = (namespace\__loadF64($l11 + 704));
$l62 = (namespace\__loadI32($l11 + 828));
if ((((namespace\__loadI64($l11 + 1784)) === 0))) { goto B5153; }
namespace\f85((namespace\__loadI6432U($l11 + 1768)));
B5153:
namespace\__zero24($l11 + 1768);
$l14 = (namespace\__loadI64($l0 + 2648));
$l24 = (\is_int($v64 = $l14 - $l62) ? $v64 : namespace\__sub64($l14, $l62));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? 0 : $l24;
$l1 = (((($l62 * 920) & 0xFFFFFFFF)) + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B5088; }
$l24 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2640)) + $l1) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f74(($l11 + 1768) & 0xFFFFFFFF, 8, 2668262901)), $l24);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B5125:
$t1438 = namespace\__loadI328U($l11 + 10248);
if (((((((int)(($l99 !== 0))) | $t1438) & 1) === 0))) { goto B5088; }
if ((($l28 == (0.0)))) { goto B5088; }
$t1441 = namespace\__loadF64($l23);
namespace\__storeF64($l23, $l28 + $t1441);
B5088:
if (((($l37 & 1) === 0))) { goto B5195; }
$l97 = (\is_int($v64 = $l43 - $l90) ? $v64 : namespace\__sub64($l43, $l90));
goto B5194;
B5195:
if ((($l92 === 0))) { goto B5193; }
$l97 = (\is_int($v64 = $l43 - $l90) ? $v64 : namespace\__sub64($l43, $l90));
$t1444 = namespace\f464($l0);
if (((((F654::run($l4, $l35, $l3, $l97, $l46 + $t1444, 0, $l18)) & 1) === 0))) { goto B5193; }
B5194:
$l93 = (namespace\__loadI328U($l0 + 3273));
namespace\__storeI328($l0 + 3273, 1);
$l1 = ((namespace\__loadI32($l0 + 3236)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B5212; }
$l49 = (namespace\__loadF64($l0 + 3168));
$l60 = (namespace\__loadI328U($l0 + 3269));
$l67 = (namespace\__loadI328U($l0 + 3270));
$l47 = (namespace\__loadF64($l0 + 3144));
$l17 = (namespace\__loadI32($l0 + 3224));
namespace\__storeI32($l0 + 3236, $l1);
$l57 = ($l17 + 128) & 0xFFFFFFFF;
$l22 = (((($l17 * 920) & 0xFFFFFFFF)) + 568) & 0xFFFFFFFF;
$l99 = $l17;
$l24 = 0;
$l86 = (namespace\__loadI32($l11 + 1332));
$l90 = (namespace\__loadI64($l11 + 1344));
$l85 = $l47;
$l29 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l97))) { goto B5251; }
if (((namespace\__loadI328U($l0 + 3271)))) { goto B5251; }
$l14 = (namespace\__loadI64((($l3 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B5249; }
$l1 = ($l14 & 0xFFFFFFFF);
if ((($l90 !== 0))) { goto B5262; }
namespace\__storeI64($l11 + 1128, 0);
namespace\__storeI64($l11 + 1120, $l35);
$l86 = 0;
namespace\__storeI32($l11 + 1116, 0);
namespace\__storeI32($l11 + 1112, $l4);
F625::run(($l11 + 1112) & 0xFFFFFFFF, $l35, $l35, 164928061);
$l90 = (namespace\__loadI64($l11 + 1128));
$l35 = (namespace\__loadI64($l11 + 1120));
$l4 = (namespace\__loadI32($l11 + 1112));
B5262:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l1 = ($l4 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l1, 0);
if ((($l5 === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, $l42, 104);
$l44 = (namespace\__loadF64($l11 + 1664));
$l28 = $l47 + ($l44 - $l46);
$l1 = 0;
$l5 = $l22;
$l14 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== 128))) { goto B5298; }
$l1 = $l57;
goto B5295;
B5298:
$l41 = (namespace\__loadI64($l0 + 2648));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B5248; }
$l37 = (namespace\__loadI32($l0 + 2640));
$l19 = ($l37 + $l5) & 0xFFFFFFFF;
$t1473 = namespace\__loadF64((($l19 + 288) & 0xFFFFFFFF));
$t1474 = namespace\__loadF64($l0 + 3160);
$l31 = $t1473 - $t1474;
if ((($l28 < ($l31 + (-0.01))))) { goto B5308; }
$l30 = (namespace\__loadF64($l0 + 3152));
if (((((int)(($l31 <= ($l30 + (0.5))))) === 0))) { goto B5317; }
$l1 = ($l14 & 0xFFFFFFFF);
goto B5295;
B5317:
if (((($l1 ^ $l17) === 4294967295))) { goto B5247; }
$l33 = ($l17 + $l1) & 0xFFFFFFFF;
if ((((($l33 + 4294957297) & 0xFFFFFFFF) > 4294957295))) { goto B5327; }
namespace\__storeI328($l0 + 3271, 1);
goto B5294;
B5327:
$l28 = $l28 - $l31;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if (((($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B5335; }
$l41 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l11 + 9936, $l41);
namespace\__storeI64($l11 + 9928, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l11 + 9920, (namespace\__loadI64($l19)));
if ((($l41 > 0))) { goto B5347; }
if ((($l41 !== -5764607523034234880))) { goto B5346; }
B5347:
namespace\f73(($l11 + 9920) & 0xFFFFFFFF);
$l37 = (namespace\__loadI32($l0 + 2640));
$l41 = (namespace\__loadI64($l11 + 9936));
B5346:
$t1488 = namespace\__loadI328U($l0 + 3275);
$t1489 = namespace\__loadF64($l37 + 864);
F590::run(($l11 + 5112) & 0xFFFFFFFF, $l16, $l34, ($l33 + 1) & 0xFFFFFFFF, ($l11 + 9920) & 0xFFFFFFFF, $t1488, $t1489, 0);
if ((($l41 < 1))) { goto B5362; }
namespace\f64(($l11 + 9920) & 0xFFFFFFFF);
B5362:
F591::run($l0, ($l11 + 5112) & 0xFFFFFFFF);
B5335:
$l28 = $l28 + $l30;
$l5 = ($l5 + 920) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
B5308:
break;
}
$l1 = ($l17 + $l1) & 0xFFFFFFFF;
B5295:
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { goto B5293; }
B5294:
namespace\__storeI64($l11 + 1344, $l90);
namespace\__storeI64($l11 + 1336, $l35);
namespace\__storeI32($l11 + 1332, $l86);
namespace\__storeI32($l11 + 1328, $l4);
$t1493 = namespace\__loadI32($l11 + 1688);
$t1494 = namespace\__loadI64($l11 + 1696);
$t1495 = namespace\__loadI64($l11 + 1704);
namespace\f456($t1493, $t1494, $t1495);
goto B5250;
B5293:
namespace\__storeI32($l0 + 3224, $l1);
$t1496 = namespace\__loadI64($l0 + 2648);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1496 ^ \PHP_INT_MIN)))) { goto B5246; }
$l5 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 9792, (namespace\__loadI64((($l5 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l11 + 9800, (namespace\__loadI64((($l5 + 576) & 0xFFFFFFFF))));
$l14 = (namespace\__loadI64((($l5 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l11 + 9808, $l14);
if ((($l14 > 0))) { goto B5406; }
if ((($l14 !== -5764607523034234880))) { goto B5405; }
B5406:
namespace\f73(($l11 + 9792) & 0xFFFFFFFF);
B5405:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B5414; }
namespace\f64($l25);
B5414:
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l11 + 9808)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l11 + 9800)));
namespace\__storeI64($l25, (namespace\__loadI64($l11 + 9792)));
if ((($l1 !== $l17))) { goto B5427; }
$l31 = $l28;
$l1 = $l60;
$l5 = $l67;
goto B5426;
B5427:
$l31 = 0.0;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B5436; }
$l31 = $l28;
if ((($l28 != (0.0)))) { goto B5436; }
$l31 = 0.0;
B5436:
$t1512 = namespace\__loadF64($l0 + 3152);
$l5 = (int)(($l28 <= ($t1512 + (0.5))));
$l1 = 0;
B5426:
namespace\__storeF64($l0 + 3144, $l31);
namespace\__storeI328($l0 + 3270, $l5 & 1);
namespace\__storeI328($l0 + 3269, $l1 & 1);
$t1513 = namespace\__loadI64($l0 + 1568);
$l1 = (namespace\__loadI32($l11 + 1740));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1513 ^ \PHP_INT_MIN)))) { goto B5245; }
$l19 = 0;
$l1 = ((namespace\__loadI32($l0 + 1560)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1517 = namespace\__loadI328U($l1 + 3074);
if (((((F650::run($l26, $t1517)) & 255) > 1))) { goto B5457; }
if (((namespace\__loadI328U((($l1 + 1488) & 0xFFFFFFFF))))) { goto B5457; }
if ((((namespace\__loadI328U((($l1 + 1608) & 0xFFFFFFFF))) === 0))) { goto B5457; }
$l19 = (int)(((namespace\__loadI328U((($l1 + 1656) & 0xFFFFFFFF))) !== 0));
B5457:
if ((($l45 === 0))) { goto B5475; }
if (($l19)) { goto B5474; }
$l5 = (namespace\__loadI328U((($l1 + 1488) & 0xFFFFFFFF)));
if ((($l5 === 2))) { goto B5474; }
if ((($l5 !== 3))) { goto B5475; }
if ((((namespace\__loadF64((($l1 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B5474; }
B5475:
if ((((namespace\__loadI328U((($l1 + 3038) & 0xFFFFFFFF))) === 0))) { goto B5474; }
$t1534 = namespace\__loadF64($l11 + 1680);
F655::run(($l11 + 1656) & 0xFFFFFFFF, $l44 + $t1534, $l18, 0);
$t1535 = namespace\__loadF64($l23);
$l30 = (namespace\__loadF64($l11 + 1680));
$l28 = $t1535 + $l30;
$l44 = (namespace\__loadF64($l11 + 1664));
goto B5473;
B5474:
$l30 = (namespace\__loadF64($l11 + 1680));
$l28 = $l31 + $l30;
$l1 = 0;
if (((((F656::run(($l11 + 1656) & 0xFFFFFFFF, $l18)) & 1) === 0))) { goto B5240; }
B5473:
$l31 = ($l44 + ((($l30 > (0.0))) ? $l30 : (0.0))) + (0.02);
$l14 = 0;
$l1 = (namespace\__loadI32($l11 + 1688));
$l41 = (namespace\__loadI64($l11 + 1696));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 !== $l14))) { goto B5519; }
$l14 = $l41;
goto B5241;
B5519:
$t1544 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t1544 ^ \PHP_INT_MIN)))) { goto B5244; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B5530; }
if ((((F657::run($l1, $l18, 0)) > $l31))) { goto B5241; }
B5530:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B5251:
namespace\__storeI64($l11 + 1344, $l90);
namespace\__storeI64($l11 + 1336, $l35);
namespace\__storeI32($l11 + 1332, $l86);
namespace\__storeI32($l11 + 1328, $l4);
B5250:
$l1 = (namespace\__loadI32($l0 + 3236));
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l1))) { goto B5243; }
namespace\__storeI328($l0 + 3273, $l93);
namespace\__storeI32($l0 + 3236, $l4);
namespace\__storeI32($l0 + 3224, $l29);
namespace\__storeF64($l0 + 3168, $l49);
$t1554 = namespace\__loadI64($l0 + 2648);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t1554 ^ \PHP_INT_MIN)))) { goto B5242; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l29 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 1112, (namespace\__loadI64((($l1 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l11 + 1120, (namespace\__loadI64((($l1 + 576) & 0xFFFFFFFF))));
$l14 = (namespace\__loadI64((($l1 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l11 + 1128, $l14);
if ((($l14 > 0))) { goto B5571; }
if ((($l14 !== -5764607523034234880))) { goto B5570; }
B5571:
namespace\f73(($l11 + 1112) & 0xFFFFFFFF);
B5570:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B5579; }
namespace\f64($l25);
B5579:
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l11 + 1128)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l11 + 1120)));
namespace\__storeI64($l25, (namespace\__loadI64($l11 + 1112)));
namespace\__storeI328($l0 + 3269, 1);
namespace\__storeF64($l0 + 3144, $l85);
goto B5192;
B5249:
namespace\f48(82464030, 49);
namespace\__trap();
B5248:
namespace\f48(82464030, 73);
namespace\__trap();
B5247:
namespace\f45(82464030, 100);
namespace\__trap();
B5246:
namespace\f48(82464030, 183);
namespace\__trap();
B5245:
namespace\f48(82464030, 225);
namespace\__trap();
B5244:
namespace\f48(618886511, 5);
namespace\__trap();
B5243:
namespace\f45(82464030, 364);
namespace\__trap();
B5242:
namespace\f48(82464030, 383);
namespace\__trap();
B5241:
$l1 = (int)((($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)));
B5240:
$l5 = (namespace\__loadI32($l0 + 3224));
namespace\__copy($__bloodpdfEngineM, $l64, ($l11 + 1656) & 0xFFFFFFFF, 104);
namespace\__storeI328($l11 + 1872, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 10640) & 0xFFFFFFFF, 111);
F658::run($l0, ($l11 + 1872) & 0xFFFFFFFF, $l2, $l19, $l6, $l7, $l8, $l9, $l10);
if ((((namespace\__loadI328U($l11 + 1872)) !== 1))) { goto B5627; }
F613::run(($l11 + 1872) & 0xFFFFFFFF);
B5627:
$l19 = (namespace\__loadI32($l0 + 3224));
if ((($l1 === 0))) { goto B5636; }
$l14 = (namespace\__loadI64($l0 + 2648));
$l51 = $l5;
$l41 = (\is_int($v64 = $l14 - $l51) ? $v64 : namespace\__sub64($l14, $l51));
$l41 = ((($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? 0 : $l41;
$l1 = ((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF;
$l37 = (($l19 > $l5)) ? $l19 : $l5;
$l14 = (\is_int($v64 = $l37 - $l51) ? $v64 : namespace\__sub64($l37, $l51));
$l44 = (namespace\__loadF64($l0 + 3152));
$l30 = (namespace\__loadF64($l0 + 3160));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B5653; }
if ((($l41 === 0))) { goto B5635; }
$l31 = (namespace\__loadF64($l1)) - $l30;
if ((($l28 <= ($l31 + (0.02))))) { goto B5660; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l28 = $l44 + ($l28 - $l31);
continue 1;
B5660:
break;
}
$l37 = $l5;
goto B5652;
B5653:
$t1580 = namespace\__loadF64($l23);
if (((((int)(($l28 < $t1580))) === 0))) { goto B5636; }
B5652:
F644::run($l0, $l37, $l28);
$l19 = (namespace\__loadI32($l0 + 3224));
B5636:
$l28 = (namespace\__loadF64($l23));
if ((($l19 <= $l29))) { goto B5687; }
$l85 = $l28;
$l29 = $l19;
continue 1;
B5687:
if ((($l19 !== $l29))) { continue 1; }
if (((((int)(($l28 > $l85))) === 0))) { continue 1; }
$l85 = $l28;
continue 1;
B5635:
break;
}
namespace\f48(1514833190, 13);
namespace\__trap();
B5212:
namespace\f45(82464030, 30);
namespace\__trap();
B5193:
$l19 = (namespace\__loadI32($l0 + 3224));
$t1588 = F597::run($l0);
$l28 = $l2 + $t1588;
$t1589 = F457::run($l0);
$t1590 = namespace\__loadF64($l0 + 3144);
$l31 = ($t1589 + $t1590) - $l46;
$l17 = (namespace\__loadI32($l11 + 1332));
$l24 = (namespace\__loadI64($l11 + 1344));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5720; }
$l14 = (namespace\__loadI64($l3));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B5191; }
$l1 = ($l14 & 0xFFFFFFFF);
if ((($l24 !== 0))) { goto B5730; }
namespace\__storeI64($l11 + 5128, 0);
namespace\__storeI64($l11 + 5120, $l35);
$l17 = 0;
namespace\__storeI32($l11 + 5116, 0);
namespace\__storeI32($l11 + 5112, $l4);
F625::run(($l11 + 5112) & 0xFFFFFFFF, $l35, $l35, 2668262901);
$l24 = (namespace\__loadI64($l11 + 5128));
$l35 = (namespace\__loadI64($l11 + 5120));
$l4 = (namespace\__loadI32($l11 + 5112));
B5730:
$l1 = ($l4 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 10377) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l1, 0);
if ((($l5 === 0))) { goto B5751; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10488) & 0xFFFFFFFF, $l36, 104);
F598::run(($l11 + 10488) & 0xFFFFFFFF, $l28, $l31, $l38, $l40);
F599::run($l0, ($l11 + 10488) & 0xFFFFFFFF, $l19);
F600::run($l0, $l19, ($l11 + 10488) & 0xFFFFFFFF);
B5751:
$l90 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B5720:
$t1602 = namespace\__loadF64($l23);
namespace\__storeF64($l23, $l30 + $t1602);
namespace\__storeI64($l11 + 1344, $l24);
namespace\__storeI32($l11 + 1328, $l4);
namespace\__storeI64($l11 + 1336, $l35);
namespace\__storeI32($l11 + 1332, $l17);
B5192:
namespace\__storeI328($l0 + 3270, 0);
$t1603 = namespace\__loadI64($l11 + 5016);
$l14 = (\is_int($v64 = $t1603 + 1) ? $v64 : namespace\__add64($t1603, 1));
if ((($l14 === 0))) { goto B5190; }
namespace\__storeI64($l11 + 5016, $l14);
$l1 = (F466::run($l21));
$l90 = $l43;
$l28 = $l32;
if (($l15)) { continue 5; }
$l90 = $l43;
$l28 = $l32;
if (((($l1 & 1) === 0))) { continue 5; }
F653::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l55, $l21, ($l11 + 828) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 10248) & 0xFFFFFFFF, ($l11 + 5016) & 0xFFFFFFFF);
$l90 = $l43;
$l28 = $l32;
continue 5;
B5191:
namespace\f48(1334131450, 1085);
namespace\__trap();
B5190:
namespace\f45(1334131450, 1123);
namespace\__trap();
B4884:
if (($l17 & 255)) { goto B4882; }
B4883:
$l17 = $l5;
B4882:
$t1609 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t1609 === 0) { goto B5803; } elseif ($t1609 === 1) { continue 1; } elseif ($t1609 === 2) { continue 2; } elseif ($t1609 === 3) { continue 2; } elseif ($t1609 === 4) { continue 2; } elseif ($t1609 === 5) { continue 2; } else { continue 1; }
B5803:
if (($l21 & 255)) { continue 1; }
break;
}
$l1 = 1;
continue 1;
}
B4662:
if ((($l32 > $l28))) { continue 1; }
if ((($l28 != $l28))) { continue 1; }
break;
}
$l32 = (($l32 == $l28)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1]) : $l28;
continue 1;
}
B4604:
break;
}
namespace\f48(1334131450, 536);
namespace\__trap();
B4599:
namespace\f48(1334131450, 538);
namespace\__trap();
B4562:
namespace\f48(1334131450, 477);
namespace\__trap();
B4542:
namespace\f48(1334131450, 450);
namespace\__trap();
B4500:
namespace\f48(1334131450, 390);
namespace\__trap();
B4428:
namespace\f48(1334131450, 366);
namespace\__trap();
B4399:
namespace\f48(1334131450, 335);
namespace\__trap();
B4398:
namespace\f48(1334131450, 339);
namespace\__trap();
B4397:
namespace\f48(1334131450, 343);
namespace\__trap();
B4396:
namespace\f48(1334131450, 347);
namespace\__trap();
B4395:
$t1613 = namespace\__loadI32($l11 + 1328);
$t1614 = namespace\__loadI64($l11 + 1336);
$t1615 = namespace\__loadI64($l11 + 1344);
F638::run($t1613, $t1614, $t1615);
if ((((namespace\__loadI64($l11 + 9704)) === 0))) { goto B4393; }
B4394:
namespace\f85((namespace\__loadI6432U($l11 + 9688)));
B4393:
namespace\__storeF64($l0 + 3160, $l88);
namespace\__storeI328($l0 + 3274, $l68);
$t1619 = namespace\__loadF64($l0 + 3144);
$l31 = $l54 + $t1619;
namespace\__storeF64($l0 + 3144, $l31);
if ((($l39 === 0))) { goto B5879; }
$t1621 = namespace\__loadI64($l0 + 1568);
$l1 = (namespace\__loadI32($l11 + 1516));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1621 ^ \PHP_INT_MIN)))) { goto B5875; }
if (((($l13 & 1) === 0))) { goto B5878; }
$t1625 = namespace\__loadF64($l11 + 1456);
F644::run($l0, $l62, $l89 + $t1625);
goto B5877;
B5879:
if ((((namespace\__loadI64($l11 + 1784)) === 0))) { goto B5893; }
namespace\f85((namespace\__loadI6432U($l11 + 1768)));
B5893:
$t1629 = namespace\__loadI32($l11 + 10592);
$t1630 = namespace\__loadI64($l11 + 10600);
$t1631 = namespace\__loadI64($l11 + 10608);
namespace\f154($t1629, $t1630, $t1631);
if (((($l96 & 1) === 0))) { goto B5874; }
$t1633 = namespace\__loadI32($l11 + 828);
$t1634 = namespace\__loadF64($l11 + 704);
$t1635 = namespace\__loadF64($l0 + 3144);
$t1636 = namespace\__loadI64($l11 + 10280);
$t1637 = namespace\__loadI328U($l11 + 10248);
F659::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $t1633, $t1634, $t1635, $t1636, $t1637, 1);
$t1638 = namespace\__loadI32($l11 + 1464);
$t1639 = namespace\__loadI64($l11 + 1472);
$t1640 = namespace\__loadI64($l11 + 1480);
namespace\f456($t1638, $t1639, $t1640);
goto B3302;
B5878:
if (((((F606::run(((namespace\__loadI32($l0 + 1560)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B5877; }
$l14 = (namespace\__loadI64($l0 + 2648));
$l41 = $l62;
$l35 = (\is_int($v64 = $l14 - $l41) ? $v64 : namespace\__sub64($l14, $l41));
$l35 = ((($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? 0 : $l35;
$t1645 = namespace\__loadF64($l11 + 1456);
$l28 = $l89 + $t1645;
$t1646 = namespace\__loadI32($l0 + 2640);
$l1 = (((((($l62 * 920) & 0xFFFFFFFF)) + $t1646) & 0xFFFFFFFF) + 832) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l0 + 3224));
$l14 = namespace\__sub64((((($l62 > $l4)) ? $l62 : $l4)), $l41);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B5934; }
if ((($l35 === 0))) { goto B5876; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$t1650 = namespace\__loadF64($l1);
$l28 = $l28 - $t1650;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B5934:
$l30 = (F451::run($l0));
if ((($l28 < $l30))) { goto B5949; }
if ((($l30 != $l30))) { goto B5949; }
if ((($l28 == $l30))) { goto B5956; }
$l28 = $l30;
goto B5949;
B5956:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) | (\unpack('q', \pack('e', $l28))[1]))))[1];
B5949:
if ((($l31 > $l28))) { goto B5964; }
if ((($l28 != $l28))) { goto B5964; }
if ((($l31 == $l28))) { goto B5969; }
$l31 = $l28;
goto B5964;
B5969:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B5964:
namespace\__storeF64($l23, $l31);
B5877:
$l4 = (namespace\__loadI32($l11 + 1768));
$l90 = (namespace\__loadI64($l11 + 1776));
$t1660 = namespace\__loadI32($l0 + 2616);
$l14 = (namespace\__loadI64($l0 + 2624));
F459::run(($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l20, (($l14 === 0)) ? 1299392 : $t1660, $l14);
$l85 = (namespace\__loadF64($l11 + 1440));
F623::run(($l11 + 9792) & 0xFFFFFFFF, ($l11 + 10592) & 0xFFFFFFFF);
$l1 = ((namespace\__loadI32($l0 + 3224)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B5990; }
$l6 = (($l90 === 0)) ? 1299392 : $l4;
$t1665 = namespace\__loadF64($l11 + 1456);
$l49 = $l85 + $t1665;
$l97 = ((($l62 > $l1)) ? $l62 : $l1);
$l17 = ($l11 + 5119) & 0xFFFFFFFF;
$l91 = (namespace\__loadF64($l11 + 1448));
$l55 = (namespace\__loadF64($l11 + 1432));
$l3 = (namespace\__loadI32($l11 + 9792));
$l41 = (namespace\__loadI64($l11 + 9800));
$l24 = (namespace\__loadI64($l11 + 9808));
$l43 = $l62;
$l10 = $l43;
$l46 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l97))) { goto B5873; }
$t1672 = namespace\__loadI64($l0 + 2648);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t1672 ^ \PHP_INT_MIN)))) { goto B6017; }
$t1674 = namespace\__loadI32($l0 + 2640);
$l19 = ($l10 & 0xFFFFFFFF);
$l8 = (($l19 * 920) & 0xFFFFFFFF);
$l1 = ($t1674 + $l8) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 816));
$l4 = ($l1 + 808) & 0xFFFFFFFF;
$t1676 = namespace\__loadI6432U($l0 + 3224);
$l13 = (int)(($l10 === $t1676));
$t1677 = namespace\__loadF64((($l13) ? $l23 : (($l1 + 832) & 0xFFFFFFFF)));
$t1678 = namespace\__loadF64($l0 + 3152);
$l9 = (int)(($l10 === $l43));
$l30 = ($l9) ? $l89 : $t1678;
$l31 = $t1677 - $l30;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B6029; }
if ((($l31 != (0.0)))) { goto B6028; }
B6029:
$l31 = 0.0;
B6028:
$l44 = (namespace\__loadF64($l4));
$l32 = $l28 + $l30;
$l14 = 0;
$l35 = 0;
$l7 = (\is_int($v64 = $l10 - $l43) ? $v64 : namespace\__sub64($l10, $l43));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B6049; }
$l35 = (namespace\__loadI64((($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B6049:
$l73 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l30 = $l2 + $l44;
F660::run(($l11 + 10856) & 0xFFFFFFFF, $l0, $l19, $l35);
$l47 = $l32 - $l46;
$l46 = $l46 + $l31;
$l28 = $l46 + (-0.001);
$l7 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = ((($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l14;
$l5 = ($l14 & 0xFFFFFFFF);
$l1 = (($l5 * 112) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l14))) { goto B6073; }
if ((($l35 === $l14))) { goto B6072; }
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 0))) { goto B6070; }
F661::run(($l11 + 9920) & 0xFFFFFFFF, $l0, ($l4 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l11 + 9920)) !== 1))) { goto B6087; }
$t1690 = namespace\__loadI6432U($l11 + 9928);
if (((($l10 ^ \PHP_INT_MIN) < ($t1690 ^ \PHP_INT_MIN)))) { goto B6086; }
$l44 = (namespace\__loadF64($l11 + 9936));
goto B6069;
B6087:
if (($l13)) { goto B6070; }
if (((((int)(((namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF))) >= $l28))) === 0))) { goto B6085; }
B6086:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B6085:
break;
}
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l44 = $l47;
goto B6068;
B6073:
namespace\__storeF64($l11 + 10656, $l91);
namespace\__storeF64($l11 + 10640, $l30 + $l55);
$l28 = (namespace\__loadF64($l11 + 8720));
$l44 = (namespace\__loadF64($l11 + 8736));
namespace\__storeF64($l11 + 10664, $l31);
namespace\__storeF64($l11 + 10648, $l32);
$l47 = ($l9) ? ($l28 - $l85) : (0.0);
$l32 = $l32 + $l47;
$t1698 = namespace\__loadF64($l11 + 8712);
$l30 = $l30 + $t1698;
$l28 = ($l31 - $l47) - (($l13) ? (($l49 - $l28) - $l44) : (0.0));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B6128; }
if ((($l28 != (0.0)))) { goto B6127; }
B6128:
$l28 = 0.0;
B6127:
namespace\__storeF64($l11 + 1680, $l28);
namespace\__storeF64($l11 + 1672, (namespace\__loadF64($l11 + 8728)));
namespace\__storeF64($l11 + 1664, $l32);
namespace\__storeF64($l11 + 1656, $l30);
F639::run(($l11 + 1872) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 1656) & 0xFFFFFFFF, $l9, $l13, ($l11 + 10856) & 0xFFFFFFFF, $l18, $l20, $l40);
$l14 = (namespace\__loadI64($l0 + 2648));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B6071; }
$l1 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B6149; }
namespace\__store24($l11 + 1112, 0, $l14, $l1);
F601::run(($l11 + 1112) & 0xFFFFFFFF, $l14, $l14, 3013669345);
$l1 = (namespace\__loadI32($l11 + 1112));
$l14 = (namespace\__loadI64($l11 + 1120));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l11 + 1128)), $l14, $l1);
B6149:
namespace\f454(((($l1 + $l8) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF);
$l10 = $l73;
$l41 = $l7;
continue 2;
B6072:
namespace\f48(1506834672, 101);
namespace\__trap();
B6071:
namespace\f48(1506834672, 235);
namespace\__trap();
B6070:
$l44 = $l47;
B6069:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
B6068:
if ((($l24 !== 0))) { goto B6183; }
namespace\__store24($l11 + 1112, 0, $l7, $l3);
F625::run(($l11 + 1112) & 0xFFFFFFFF, $l7, $l7, 3013669345);
$l24 = (namespace\__loadI64($l11 + 1128));
$l7 = (namespace\__loadI64($l11 + 1120));
$l3 = (namespace\__loadI32($l11 + 1112));
B6183:
$l1 = ($l3 + ((($l5 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10752) & 0xFFFFFFFF, $l17, 104);
F598::run(($l11 + 10752) & 0xFFFFFFFF, $l30, $l44, $l38, $l40);
F599::run($l0, ($l11 + 10752) & 0xFFFFFFFF, $l19);
namespace\f454(($l11 + 10856) & 0xFFFFFFFF, ($l11 + 10752) & 0xFFFFFFFF);
continue 1;
}
B6017:
break;
}
namespace\f48(1506834672, 35);
namespace\__trap();
B5990:
namespace\f45(1506834672, 17);
namespace\__trap();
B5876:
namespace\f48(1334131450, 1211);
namespace\__trap();
B5875:
namespace\f48(1334131450, 1173);
namespace\__trap();
B5874:
$t1716 = namespace\__loadI32($l11 + 1464);
$t1717 = namespace\__loadI64($l11 + 1472);
$t1718 = namespace\__loadI64($l11 + 1480);
namespace\f456($t1716, $t1717, $t1718);
goto B3302;
B5873:
F638::run($l3, $l41, $l24);
if ((((namespace\__loadI64($l11 + 1784)) === 0))) { goto B6233; }
namespace\f85((namespace\__loadI6432U($l11 + 1768)));
B6233:
$t1722 = namespace\__loadI32($l11 + 1464);
$t1723 = namespace\__loadI64($l11 + 1472);
$t1724 = namespace\__loadI64($l11 + 1480);
namespace\f456($t1722, $t1723, $t1724);
$l1 = (namespace\__loadI32($l0 + 3248));
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l1))) { goto B3301; }
namespace\__storeI32($l0 + 3248, $l4);
B3302:
namespace\__storeI328($l0 + 3269, 1);
F610::run($l0, $l27);
goto B103;
B3301:
namespace\f45(1334131450, 1240);
namespace\__trap();
B901:
namespace\__storeI328($l0 + 3269, 1);
F610::run($l0, $l27);
goto B103;
B702:
F610::run($l0, $l27);
$l12 = 0;
B103:
$__bloodpdfEngineG0 = ($l11 + 10880) & 0xFFFFFFFF;
return $l12;
}
}
