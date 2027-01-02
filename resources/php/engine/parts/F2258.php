<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2258 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 5696) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__fill($__bloodpdfEngineM, ($l10 + 2152) & 0xFFFFFFFF, 0, 480);
if ((($l7 > 16))) { goto B43; }
$l11 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B43; }
$l12 = (namespace\__loadI32($l5 + 360));
if ((($l12 >= 65536))) { goto B43; }
$l13 = ($l5 + 360) & 0xFFFFFFFF;
namespace\__storeI32($l13, ($l12 + 1) & 0xFFFFFFFF);
$l14 = (namespace\__loadI32($l0 + 144));
$l12 = ($l14 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 26)) !== 1))) { goto B43; }
$l15 = (namespace\__loadI32($l12 + 4));
F906::run(($l10 + 624) & 0xFFFFFFFF, $l0, $l1);
$l16 = (namespace\__loadI64($l10 + 640));
namespace\__storeI64($l10 + 1656, $l16);
namespace\__storeI64($l10 + 1648, (namespace\__loadI64($l10 + 632)));
namespace\__storeI64($l10 + 1640, (namespace\__loadI64($l10 + 624)));
F1910::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 1640) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l10 + 616));
$l18 = (namespace\__loadI64($l10 + 608));
$l12 = (namespace\__loadI32($l10 + 600));
if ((($l16 < 1))) { goto B79; }
namespace\f64(($l10 + 1640) & 0xFFFFFFFF);
B79:
namespace\__store24($l10 + 4896, $l17, $l18, $l12);
if (((namespace\f341(1229376, ($l10 + 4896) & 0xFFFFFFFF)) & 1)) { goto B89; }
if (((F1919::run($l0, $l1)) & 1)) { goto B88; }
B89:
if ((($l17 < 1))) { goto B43; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
goto B43;
B88:
F2259::run(($l10 + 768) & 0xFFFFFFFF, $l2);
namespace\__copy($__bloodpdfEngineM, ($l10 + 4400) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 496);
$l19 = 0;
F2253::run(($l10 + 4400) & 0xFFFFFFFF, $l0, $l1, $l3, $l4, $l6, 0);
if (((namespace\__loadI328U($l10 + 4886)))) { goto B130; }
if (((((int)(((namespace\__loadF64($l10 + 4816)) > (0.0)))) === 0))) { goto B130; }
$l20 = 0;
$l19 = 0;
$l16 = (namespace\__loadI64($l10 + 4624));
$t26 = namespace\__loadI64($l10 + 4616);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t26) === 0))) { goto B140; }
$l19 = 0;
if (((namespace\__loadI328U($l10 + 4891)) & 1)) { goto B140; }
$l19 = 0;
$l16 = (F1639::run($l0, $l5, 2, ($l10 + 4608) & 0xFFFFFFFF));
if (((($l16 & 255) !== 1))) { goto B140; }
$l21 = (($l16 >> 32) & 4294967295);
$l22 = ($l21 & 0xFFFFFFFF);
F2260::run(($l10 + 576) & 0xFFFFFFFF, $l0, $l22, 1229544, 1240632);
$l19 = 0;
namespace\__storeI32($l10 + 748, 0);
$l16 = (namespace\__loadI64($l10 + 592));
namespace\__storeI64($l10 + 760, $l16);
$l23 = (namespace\__loadI64($l10 + 584));
namespace\__storeI64($l10 + 752, $l23);
$l24 = (namespace\__loadI32($l10 + 576));
namespace\__storeI32($l10 + 744, $l24);
$l25 = (int)(($l16 < -6917529027641081856));
if ((((($l25) ? (((($l16 >> 56) & 255)) & 31) : $l23) !== 17))) { goto B169; }
$l19 = (int)(((namespace\f21(($l25) ? (($l10 + 744) & 0xFFFFFFFF) : $l24, 1050237, 17)) === 0));
B169:
if ((($l16 < 1))) { goto B176; }
namespace\f64(($l10 + 744) & 0xFFFFFFFF);
B176:
namespace\__copy($__bloodpdfEngineM, ($l10 + 4352) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, 48);
$l26 = $l4;
$l27 = $l3;
if ((($l19 === 0))) { goto B184; }
$l19 = 0;
$t39 = namespace\__loadF64($l10 + 4840);
F1938::run(($l10 + 4320) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l3, $l4, $t39, $l5, 0);
$l26 = (namespace\__loadF64($l10 + 4336));
if ((($l26 <= (1.0E-9)))) { goto B130; }
$l27 = (namespace\__loadF64($l10 + 4344));
if ((($l27 <= (1.0E-9)))) { goto B130; }
namespace\__storeI64($l10 + 1600, 0);
namespace\__storeF64($l10 + 1592, $l26);
namespace\__storeI64($l10 + 1608, 0);
namespace\__storeF64($l10 + 1632, (namespace\__loadF64($l10 + 4328)));
namespace\__storeF64($l10 + 1624, (namespace\__loadF64($l10 + 4320)));
namespace\__storeF64($l10 + 1616, $l27);
F1504::run(($l10 + 4352) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, ($l10 + 1592) & 0xFFFFFFFF);
$l26 = 1.0;
$l27 = 1.0;
B184:
$l16 = 0;
namespace\__zero24($l10 + 4296);
if (((($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B215; }
$l19 = 1299584;
$l28 = 0;
$l22 = 0;
goto B214;
B215:
$l29 = (namespace\__loadF64($l10 + 4840));
F1917::run(($l10 + 5640) & 0xFFFFFFFF, $l0, $l22, 1223536);
if ((((namespace\__loadI328U($l10 + 5640)) === 0))) { goto B229; }
namespace\__storeI64($l10 + 5688, (namespace\__loadI64($l10 + 5664)));
namespace\__storeI64($l10 + 5680, (namespace\__loadI64($l10 + 5656)));
namespace\__storeI64($l10 + 5672, (namespace\__loadI64($l10 + 5648)));
F1909::run(($l10 + 5160) & 0xFFFFFFFF, ($l10 + 5672) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 5688)) >= 1))) { goto B228; }
goto B227;
B229:
namespace\__copy($__bloodpdfEngineM, ($l10 + 5256) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, 48);
goto B226;
B228:
namespace\f64(($l10 + 5672) & 0xFFFFFFFF);
B227:
F1504::run(($l10 + 5256) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
B226:
namespace\__copy($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, ($l10 + 5256) & 0xFFFFFFFF, 48);
$l19 = ((($l14 + ((($l22 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l30 = ((($l10 + 5472) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l10 + 5504) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l31 = ((($l10 + 5560) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l10 + 5016) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = (namespace\__loadI32($l19));
if ((($l19 === 4294967295))) { goto B259; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B118; }
$l22 = ($l14 + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l22 + 26)) !== 1))) { goto B268; }
if (((F1916::run($l0, $l19, $l6)) & 1)) { goto B268; }
if (((((F1919::run($l0, $l19)) & 1) === 0))) { goto B268; }
F906::run(($l10 + 552) & 0xFFFFFFFF, $l0, $l19);
$l21 = (namespace\__loadI64($l10 + 568));
namespace\__storeI64($l10 + 5152, $l21);
namespace\__storeI64($l10 + 5144, (namespace\__loadI64($l10 + 560)));
namespace\__storeI64($l10 + 5136, (namespace\__loadI64($l10 + 552)));
F1910::run(($l10 + 528) & 0xFFFFFFFF, ($l10 + 5136) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l10 + 544));
$l23 = (namespace\__loadI64($l10 + 536));
$l24 = (namespace\__loadI32($l10 + 528));
if ((($l21 < 1))) { goto B294; }
namespace\f64(($l10 + 5136) & 0xFFFFFFFF);
B294:
namespace\__store24($l10 + 5616, $l16, $l23, $l24);
F1917::run(($l10 + 5560) & 0xFFFFFFFF, $l0, $l19, 1223408);
if ((((namespace\__loadI328U($l10 + 5560)) === 0))) { goto B304; }
namespace\__storeI64($l10 + 5608, (namespace\__loadI64($l31 + 16)));
namespace\__storeI64($l10 + 5600, (namespace\__loadI64($l31 + 8)));
namespace\__storeI64($l10 + 5592, (namespace\__loadI64($l31)));
namespace\f65(($l10 + 504) & 0xFFFFFFFF, ($l10 + 5592) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l10 + 520));
$l21 = (namespace\__loadI64($l10 + 512));
$l34 = (namespace\__loadI32($l10 + 508));
$l35 = (namespace\__loadI32($l10 + 504));
if ((((namespace\__loadI64($l10 + 5608)) < 1))) { goto B323; }
namespace\f64(($l10 + 5592) & 0xFFFFFFFF);
B323:
namespace\__storeI64($l10 + 5120, $l21);
namespace\__storeI32($l10 + 5116, $l34);
namespace\__storeI32($l10 + 5112, $l35);
namespace\__storeI64($l10 + 5128, $l33);
F1910::run(($l10 + 480) & 0xFFFFFFFF, ($l10 + 5112) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 4972, 0);
$l21 = (namespace\__loadI64($l10 + 496));
namespace\__storeI64($l10 + 4984, $l21);
$l36 = (namespace\__loadI64($l10 + 488));
namespace\__storeI64($l10 + 4976, $l36);
$l34 = (namespace\__loadI32($l10 + 480));
namespace\__storeI32($l10 + 4968, $l34);
if ((($l33 < 1))) { goto B344; }
namespace\f64(($l10 + 5112) & 0xFFFFFFFF);
B344:
$l35 = (int)(($l21 < -6917529027641081856));
if ((((($l35) ? (((($l21 >> 56) & 255)) & 31) : $l36) !== 7))) { goto B349; }
$l28 = ((namespace\f21(($l35) ? (($l10 + 4968) & 0xFFFFFFFF) : $l34, 1060585, 7))) ? $l28 : 1;
B349:
if ((($l21 < 1))) { goto B304; }
namespace\f64(($l10 + 4968) & 0xFFFFFFFF);
B304:
F1917::run(($l10 + 5504) & 0xFFFFFFFF, $l0, $l19, 1223536);
if ((((namespace\__loadI328U($l10 + 5504)) === 0))) { goto B362; }
namespace\__storeI64($l10 + 5552, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l10 + 5544, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l10 + 5536, (namespace\__loadI64($l25)));
F1909::run(($l10 + 4920) & 0xFFFFFFFF, ($l10 + 5536) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 5552)) < 1))) { goto B373; }
namespace\f64(($l10 + 5536) & 0xFFFFFFFF);
B373:
namespace\__copy($__bloodpdfEngineM, ($l10 + 5064) & 0xFFFFFFFF, ($l10 + 4920) & 0xFFFFFFFF, 48);
F1504::run(($l10 + 5208) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, ($l10 + 5064) & 0xFFFFFFFF);
goto B361;
B362:
namespace\__copy($__bloodpdfEngineM, ($l10 + 5208) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
B361:
$l34 = (int)(($l16 < -6917529027641081856));
if ((((($l34) ? (((($l16 >> 56) & 255)) & 31) : $l23) !== 3))) { goto B386; }
if (((namespace\f21(($l34) ? (($l10 + 5616) & 0xFFFFFFFF) : $l24, 1058243, 3)))) { goto B386; }
if ((($l16 < 1))) { goto B393; }
namespace\f64(($l10 + 5616) & 0xFFFFFFFF);
B393:
F1941::run(($l10 + 5472) & 0xFFFFFFFF, $l0, $l19);
if ((((namespace\__loadI328U($l10 + 5472)) === 0))) { goto B268; }
$l23 = (namespace\__loadI64($l10 + 5496));
$l16 = (F1639::run($l0, $l5, 0, $l30));
if ((($l23 < 1))) { goto B406; }
namespace\f64($l30);
B406:
if (((($l16 & 255) !== 1))) { goto B268; }
$l37 = (F1914::run($l0, $l19, 1244864, $l27, $l29));
$l38 = (F1914::run($l0, $l19, 1244936, $l26, $l29));
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI64($l32, 0);
namespace\__storeF64($l10 + 5056, $l38);
namespace\__storeF64($l10 + 5048, $l37);
namespace\__storeI64($l10 + 5040, 4607182418800017408);
namespace\__storeI64($l10 + 5016, 4607182418800017408);
F1504::run(($l10 + 5424) & 0xFFFFFFFF, ($l10 + 5208) & 0xFFFFFFFF, ($l10 + 5016) & 0xFFFFFFFF);
$l16 = (($l16 >> 32) & 4294967295);
if ((!(($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B268; }
$l19 = ($l16 & 0xFFFFFFFF);
if (((F1916::run($l0, $l19, $l6)) & 1)) { goto B268; }
if (((((F1919::run($l0, $l19)) & 1) === 0))) { goto B268; }
F906::run(($l10 + 456) & 0xFFFFFFFF, $l0, $l19);
$l23 = (namespace\__loadI64($l10 + 472));
namespace\__storeI64($l10 + 5008, $l23);
namespace\__storeI64($l10 + 5000, (namespace\__loadI64($l10 + 464)));
namespace\__storeI64($l10 + 4992, (namespace\__loadI64($l10 + 456)));
F1910::run(($l10 + 432) & 0xFFFFFFFF, ($l10 + 4992) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l10 + 448));
$l21 = (namespace\__loadI64($l10 + 440));
$l24 = (namespace\__loadI32($l10 + 432));
if ((($l23 < 1))) { goto B449; }
namespace\f64(($l10 + 4992) & 0xFFFFFFFF);
B449:
namespace\__storeI64($l10 + 5408, $l21);
namespace\__storeI32($l10 + 5404, 0);
namespace\__storeI32($l10 + 5400, $l24);
namespace\__storeI64($l10 + 5416, $l16);
F1920::run(($l10 + 5376) & 0xFFFFFFFF, $l0, $l19, ($l10 + 5400) & 0xFFFFFFFF, $l27, $l26, $l29);
if ((($l16 < 1))) { goto B459; }
namespace\f64(($l10 + 5400) & 0xFFFFFFFF);
B459:
$l19 = (namespace\__loadI32($l10 + 5376));
$l16 = (namespace\__loadI64($l10 + 5384));
F1642::run(($l10 + 5352) & 0xFFFFFFFF, (($l16 === 0)) ? 1299584 : $l19, $l16, ($l10 + 5424) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 5392)) === 0))) { goto B469; }
namespace\f80($l19);
B469:
$l19 = (namespace\__loadI32($l10 + 5352));
$l16 = (namespace\__loadI64($l10 + 5360));
F1923::run(($l10 + 4296) & 0xFFFFFFFF, (($l16 === 0)) ? 1299584 : $l19, $l16);
if (((((int)(((namespace\__loadI64($l10 + 5368)) === 0))) === 0))) { goto B385; }
goto B268;
B386:
F1920::run(($l10 + 5328) & 0xFFFFFFFF, $l0, $l19, ($l10 + 5616) & 0xFFFFFFFF, $l27, $l26, $l29);
if ((($l16 < 1))) { goto B486; }
namespace\f64(($l10 + 5616) & 0xFFFFFFFF);
B486:
$l16 = (namespace\__loadI64($l10 + 5336));
if ((($l16 === 0))) { goto B491; }
$l19 = (namespace\__loadI32($l10 + 5328));
F1642::run(($l10 + 5304) & 0xFFFFFFFF, $l19, $l16, ($l10 + 5208) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 5344)) === 0))) { goto B499; }
namespace\f80($l19);
B499:
$l19 = (namespace\__loadI32($l10 + 5304));
$l16 = (namespace\__loadI64($l10 + 5312));
F1923::run(($l10 + 4296) & 0xFFFFFFFF, (($l16 === 0)) ? 1299584 : $l19, $l16);
if (((((int)(((namespace\__loadI64($l10 + 5320)) === 0))) === 0))) { goto B385; }
goto B268;
B491:
if ((((namespace\__loadI64($l10 + 5344)) === 0))) { goto B268; }
$l19 = (namespace\__loadI32($l10 + 5328));
B385:
namespace\f80($l19);
B268:
$l19 = ($l22 + 8) & 0xFFFFFFFF;
continue 1;
}
B259:
$l22 = (namespace\__loadI32($l10 + 4296));
$l16 = (namespace\__loadI64($l10 + 4304));
$l19 = (($l16 === 0)) ? 1299584 : $l22;
B214:
F1939::run(($l10 + 4264) & 0xFFFFFFFF, $l19, $l16);
if ((($l16 === 0))) { goto B139; }
if ((((namespace\__loadF64($l10 + 4280)) <= (1.0E-9)))) { goto B139; }
if ((((namespace\__loadF64($l10 + 4288)) <= (1.0E-9)))) { goto B139; }
F1858::run($l9, ($l10 + 4296) & 0xFFFFFFFF, $l28);
$l19 = 1;
B140:
if ((($l7 > 11))) { goto B545; }
$l16 = (namespace\__loadI64($l10 + 4648));
$t151 = namespace\__loadI64($l10 + 4640);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t151) === 0))) { goto B545; }
if (((namespace\__loadI328U($l10 + 4891)) & 1)) { goto B545; }
$l20 = (F2261::run($l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l2, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7, $l8, $l9)) & 255;
if ((($l20 === 2))) { goto B130; }
B545:
if (((((namespace\f341(1229568, ($l10 + 4896) & 0xFFFFFFFF)) & 1) === 0))) { goto B129; }
$l11 = (namespace\__loadI64($l9 + 8));
$l26 = (namespace\__loadF64($l10 + 4816));
if (((((int)(($l26 < (1.0)))) === 0))) { goto B566; }
F1855::run($l9, $l26);
B566:
$l2 = 0;
$l14 = (int)(($l17 < -6917529027641081856));
if ((((($l14) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 6))) { goto B574; }
$l2 = (int)(((namespace\f21(($l14) ? (($l10 + 4896) & 0xFFFFFFFF) : $l12, 1056996, 6)) === 0));
B574:
if ((($l17 < 1))) { goto B581; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B581:
if ((($l2 === 0))) { goto B128; }
$t166 = F1940::run($l0, $l1, $l13);
F2258::run($l0, $t166, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
goto B127;
B139:
$l19 = 0;
if ((((namespace\__loadI64($l10 + 4312)) === 0))) { goto B130; }
namespace\f80($l22);
B130:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
if ((($l17 < 1))) { goto B599; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B599:
if ((($l19 === 0))) { goto B43; }
goto B106;
B129:
$l2 = (int)(($l17 < -6917529027641081856));
$l22 = ($l2) ? (($l10 + 4896) & 0xFFFFFFFF) : $l12;
$l21 = ($l2) ? (((($l17 >> 56) & 255)) & 31) : $l18;
if ((($l21 !== 3))) { goto B120; }
if ((((namespace\f21($l22, 1057144, 3)) === 0))) { goto B126; }
if (((namespace\f21($l22, 1058243, 3)))) { goto B125; }
if ((($l17 < 1))) { goto B619; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B619:
$l12 = (namespace\__loadI32($l5 + 364));
if ((($l12 >= 4096))) { goto B124; }
namespace\__storeI32($l5 + 364, ($l12 + 1) & 0xFFFFFFFF);
F1941::run(($l10 + 3664) & 0xFFFFFFFF, $l0, $l1);
if ((((namespace\__loadI328U($l10 + 3664)) === 0))) { goto B115; }
$l18 = (namespace\__loadI64($l10 + 3688));
$l12 = ($l10 + 3672) & 0xFFFFFFFF;
$l17 = (F1639::run($l0, $l5, 0, $l12));
if ((($l18 < 1))) { goto B638; }
namespace\f64($l12);
B638:
if (((($l17 & 255) !== 1))) { goto B114; }
$l17 = (($l17 >> 32) & 4294967295);
if ((!(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B113; }
$l12 = ($l17 & 0xFFFFFFFF);
if (((((F1919::run($l0, $l12)) & 1) === 0))) { goto B112; }
$l16 = (namespace\__loadI64($l9 + 8));
$l26 = (namespace\__loadF64($l10 + 4816));
if (((((int)(($l26 < (1.0)))) === 0))) { goto B654; }
F1855::run($l9, $l26);
B654:
$t191 = namespace\__loadF64($l10 + 4840);
$l27 = (F1914::run($l0, $l1, 1244864, $l3, $t191));
$t193 = namespace\__loadF64($l10 + 4840);
$l29 = (F1914::run($l0, $l1, 1244936, $l4, $t193));
F2259::run(($l10 + 3168) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
$t195 = namespace\__loadI64($l6 + 2432);
namespace\__storeI328($l10 + 3646, (int)((($l17 ^ \PHP_INT_MIN) < ($t195 ^ \PHP_INT_MIN))));
F906::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l12);
$l18 = (namespace\__loadI64($l10 + 136));
namespace\__storeI64($l10 + 1504, $l18);
namespace\__storeI64($l10 + 1496, (namespace\__loadI64($l10 + 128)));
namespace\__storeI64($l10 + 1488, (namespace\__loadI64($l10 + 120)));
F1910::run(($l10 + 96) & 0xFFFFFFFF, ($l10 + 1488) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 112));
$l17 = (namespace\__loadI64($l10 + 104));
$l2 = (namespace\__loadI32($l10 + 96));
if ((($l18 < 1))) { goto B685; }
namespace\f64(($l10 + 1488) & 0xFFFFFFFF);
B685:
$l14 = 0;
namespace\__storeI32($l10 + 3148, 0);
namespace\__storeI32($l10 + 3144, $l2);
namespace\__storeI64($l10 + 3160, $l11);
namespace\__storeI64($l10 + 3152, $l17);
$l13 = (int)(($l11 < -6917529027641081856));
if ((((($l13) ? (((($l11 >> 56) & 255)) & 31) : $l17) !== 6))) { goto B695; }
$l14 = (int)(((namespace\f21(($l13) ? (($l10 + 3144) & 0xFFFFFFFF) : $l2, 1055919, 6)) === 0));
B695:
if ((($l11 < 1))) { goto B702; }
namespace\f64(($l10 + 3144) & 0xFFFFFFFF);
B702:
if ((($l14 === 0))) { goto B123; }
$t207 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 80) & 0xFFFFFFFF, $l0, $l1, 1247936, $l3, $t207);
if ((((namespace\__loadI64($l10 + 80)) !== 1))) { goto B122; }
$l2 = 0;
$l11 = (namespace\__loadI64($l10 + 88));
goto B121;
B128:
F2254::run($l0, $l1, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
B127:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
if (((((int)(($l26 < (1.0)))) === 0))) { goto B107; }
F2256::run($l9, $l11);
goto B107;
B126:
if ((($l17 < 1))) { goto B727; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B727:
$t213 = namespace\__loadF64($l10 + 4840);
$l27 = (F1914::run($l0, $l1, 1244864, $l3, $t213));
$t215 = namespace\__loadF64($l10 + 4840);
$l29 = (F1914::run($l0, $l1, 1244936, $l4, $t215));
$t217 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 16) & 0xFFFFFFFF, $l0, $l1, 1247936, $l3, $t217);
$l26 = (namespace\__loadF64($l10 + 24));
$l11 = (namespace\__loadI64($l10 + 16));
$t220 = namespace\__loadF64($l10 + 4840);
F1915::run($l10, $l0, $l1, 1241232, $l4, $t220);
$l3 = (($l11 === 0)) ? $l3 : $l26;
if (((((int)(($l3 > (0.0)))) === 0))) { goto B117; }
$t222 = namespace\__loadF64($l10 + 8);
$l4 = (((namespace\__loadI64($l10)) === 0)) ? $l4 : $t222;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B116; }
$l11 = (namespace\__loadI64($l9 + 8));
$l26 = (namespace\__loadF64($l10 + 4816));
if (((((int)(($l26 < (1.0)))) === 0))) { goto B756; }
F1855::run($l9, $l26);
B756:
$l12 = (namespace\__loadI328U($l10 + 4887));
if (($l12)) { goto B763; }
F2262::run(($l10 + 720) & 0xFFFFFFFF, $l27, $l29, $l3, $l4, ($l10 + 4400) & 0xFFFFFFFF);
F1858::run($l9, ($l10 + 720) & 0xFFFFFFFF, 0);
B763:
F2259::run(($l10 + 3768) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
F2250::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1);
if ((((namespace\__loadI328U($l10 + 768)) !== 1))) { goto B777; }
$l37 = (namespace\__loadF64($l10 + 800));
$l38 = (namespace\__loadF64($l10 + 792));
$l39 = (namespace\__loadF64($l10 + 784));
$l40 = (namespace\__loadF64($l10 + 776));
F1917::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1229784);
if (((namespace\__loadI328U($l10 + 768)))) { goto B776; }
$l17 = 0;
$l18 = 13;
$l2 = 0;
$l14 = 1052313;
goto B775;
B777:
if ((($l27 != (0.0)))) { goto B800; }
if ((($l29 == (0.0)))) { goto B799; }
B800:
namespace\__storeI64($l10 + 1520, 0);
namespace\__storeI64($l10 + 1512, 4607182418800017408);
namespace\__storeI64($l10 + 1528, 0);
namespace\__storeF64($l10 + 1552, $l29);
namespace\__storeF64($l10 + 1544, $l27);
namespace\__storeI64($l10 + 1536, 4607182418800017408);
F1504::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 1512) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
B799:
$l37 = $l4;
$l38 = $l3;
goto B774;
B776:
$l17 = (namespace\__loadI64($l10 + 792));
$l18 = (namespace\__loadI64($l10 + 784));
$l2 = (namespace\__loadI32($l10 + 780));
$l14 = (namespace\__loadI32($l10 + 776));
B775:
namespace\__storeI64($l10 + 3752, $l18);
namespace\__storeI32($l10 + 3748, $l2);
namespace\__storeI32($l10 + 3744, $l14);
namespace\__storeF64($l10 + 1584, $l4);
namespace\__storeF64($l10 + 1576, $l3);
namespace\__storeF64($l10 + 1568, $l29);
namespace\__storeF64($l10 + 1560, $l27);
namespace\__storeI64($l10 + 3760, $l17);
F2251::run(($l10 + 3696) & 0xFFFFFFFF, $l40, $l39, $l38, $l37, ($l10 + 1560) & 0xFFFFFFFF, ($l10 + 3744) & 0xFFFFFFFF);
if ((($l17 < 1))) { goto B837; }
namespace\f64(($l10 + 3744) & 0xFFFFFFFF);
B837:
F1504::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 3696) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
B774:
F2254::run($l0, $l1, ($l10 + 3768) & 0xFFFFFFFF, $l38, $l37, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1644::run(($l10 + 3768) & 0xFFFFFFFF);
if (($l12)) { goto B847; }
F1482::run($l9);
B847:
if (((((int)(($l26 < (1.0)))) === 0))) { goto B107; }
F2256::run($l9, $l11);
goto B107;
B125:
if ((((namespace\__loadI328U($l10 + 4891)) === 0))) { goto B109; }
goto B119;
B124:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B123:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
if ((($l27 != (0.0)))) { goto B867; }
if ((($l29 == (0.0)))) { goto B866; }
B867:
namespace\__storeI64($l10 + 1368, 0);
namespace\__storeI64($l10 + 1360, 4607182418800017408);
namespace\__storeI64($l10 + 1376, 0);
namespace\__storeF64($l10 + 1400, $l29);
namespace\__storeF64($l10 + 1392, $l27);
namespace\__storeI64($l10 + 1384, 4607182418800017408);
F1504::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 1360) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
B866:
F2258::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1644::run(($l10 + 3168) & 0xFFFFFFFF);
goto B108;
B122:
$t251 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 64) & 0xFFFFFFFF, $l0, $l12, 1247936, $l3, $t251);
$l2 = (int)(((namespace\__loadI64($l10 + 64)) === 0));
$l11 = (namespace\__loadI64($l10 + 72));
B121:
$t254 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, 1241232, $l4, $t254);
if ((((namespace\__loadI64($l10 + 48)) !== 1))) { goto B896; }
$l17 = (namespace\__loadI64($l10 + 56));
$l39 = \unpack('e', \pack('q', $l11))[1];
$l37 = ($l2) ? $l3 : $l39;
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
$l1 = 0;
$l40 = \unpack('e', \pack('q', $l17))[1];
$l38 = $l40;
goto B895;
B896:
$l37 = (namespace\__loadF64($l10 + 4840));
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
F1915::run(($l10 + 32) & 0xFFFFFFFF, $l0, $l12, 1241232, $l4, $l37);
$l39 = \unpack('e', \pack('q', $l11))[1];
$l37 = ($l2) ? $l3 : $l39;
$l40 = (namespace\__loadF64($l10 + 40));
$l1 = (int)((((namespace\__loadI64($l10 + 32)) & 255) === 0));
$l38 = ($l1) ? $l4 : $l40;
B895:
namespace\__copy($__bloodpdfEngineM, ($l10 + 3096) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, 48);
F2250::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI328U($l10 + 768)) !== 1))) { goto B927; }
$l4 = (namespace\__loadF64($l10 + 800));
$l3 = (namespace\__loadF64($l10 + 792));
$l41 = (namespace\__loadF64($l10 + 784));
$l42 = (namespace\__loadF64($l10 + 776));
F1917::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l12, 1229784);
$l38 = ($l1) ? $l4 : $l40;
$l37 = ($l2) ? $l3 : $l39;
if (((namespace\__loadI328U($l10 + 768)))) { goto B926; }
$l11 = 0;
$l17 = 13;
$l1 = 0;
$l2 = 1052313;
goto B925;
B927:
if ((($l27 != (0.0)))) { goto B951; }
if ((($l29 == (0.0)))) { goto B924; }
B951:
namespace\__storeI64($l10 + 1416, 0);
namespace\__storeI64($l10 + 1408, 4607182418800017408);
namespace\__storeI64($l10 + 1424, 0);
namespace\__storeF64($l10 + 1448, $l29);
namespace\__storeF64($l10 + 1440, $l27);
namespace\__storeI64($l10 + 1432, 4607182418800017408);
F1504::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 1408) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
goto B924;
B926:
$l11 = (namespace\__loadI64($l10 + 792));
$l17 = (namespace\__loadI64($l10 + 784));
$l1 = (namespace\__loadI32($l10 + 780));
$l2 = (namespace\__loadI32($l10 + 776));
B925:
namespace\__storeI64($l10 + 3080, $l17);
namespace\__storeI32($l10 + 3076, $l1);
namespace\__storeI32($l10 + 3072, $l2);
namespace\__storeF64($l10 + 1480, $l38);
namespace\__storeF64($l10 + 1472, $l37);
namespace\__storeF64($l10 + 1464, $l29);
namespace\__storeF64($l10 + 1456, $l27);
namespace\__storeI64($l10 + 3088, $l11);
F2251::run(($l10 + 3024) & 0xFFFFFFFF, $l42, $l41, $l3, $l4, ($l10 + 1456) & 0xFFFFFFFF, ($l10 + 3072) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B985; }
namespace\f64(($l10 + 3072) & 0xFFFFFFFF);
B985:
F1504::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 3024) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
B924:
F2253::run(($l10 + 3168) & 0xFFFFFFFF, $l0, $l12, $l3, $l4, $l6, 0);
if (((namespace\__loadI328U($l10 + 3654)))) { goto B111; }
if (((((int)(((namespace\__loadF64($l10 + 3584)) > (0.0)))) === 0))) { goto B110; }
if (((namespace\__loadI328U($l10 + 3655)))) { goto B1000; }
if (((((int)(($l37 > (0.0)))) === 0))) { goto B1000; }
if (((((int)(($l38 > (0.0)))) === 0))) { goto B1000; }
F2262::run(($l10 + 696) & 0xFFFFFFFF, $l27, $l29, $l37, $l38, ($l10 + 3096) & 0xFFFFFFFF);
F1858::run($l9, ($l10 + 696) & 0xFFFFFFFF, 0);
F2254::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1644::run(($l10 + 3168) & 0xFFFFFFFF);
F1482::run($l9);
goto B108;
B1000:
F2254::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1644::run(($l10 + 3168) & 0xFFFFFFFF);
goto B108;
B120:
if ((((namespace\__loadI328U($l10 + 4891)) === 0))) { goto B109; }
if ((($l21 !== 4))) { goto B119; }
if ((((namespace\f21($l22, 1050546, 4)) === 0))) { goto B109; }
B119:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
if ((($l17 < 1))) { goto B107; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
goto B107;
B118:
namespace\f48(2006229410, 44);
namespace\__trap();
B117:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B116:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B115:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B114:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B113:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B112:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B111:
F1644::run(($l10 + 3168) & 0xFFFFFFFF);
goto B108;
B110:
F1644::run(($l10 + 3168) & 0xFFFFFFFF);
goto B108;
B109:
if (((((namespace\f341(1229520, ($l10 + 4896) & 0xFFFFFFFF)) & 1) === 0))) { goto B1074; }
$t292 = namespace\__loadF64($l10 + 4840);
F1920::run(($l10 + 3000) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l3, $l4, $t292);
if (((((namespace\f341(1229976, ($l10 + 4896) & 0xFFFFFFFF)) & 1) === 0))) { goto B1073; }
$l18 = (namespace\__loadI64($l10 + 4696));
$t296 = namespace\__loadI64($l10 + 4688);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t296) !== 0))) { goto B1083; }
$l18 = (namespace\__loadI64($l10 + 4720));
$t299 = namespace\__loadI64($l10 + 4712);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t299) !== 0))) { goto B1083; }
$l18 = (namespace\__loadI64($l10 + 4744));
$t302 = namespace\__loadI64($l10 + 4736);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t302) === 0))) { goto B1073; }
B1083:
namespace\__storeI64($l10 + 2992, (namespace\__loadI64($l10 + 3016)));
namespace\__storeI64($l10 + 2984, (namespace\__loadI64($l10 + 3008)));
namespace\__storeI64($l10 + 2976, (namespace\__loadI64($l10 + 3000)));
F2263::run(($l10 + 2976) & 0xFFFFFFFF);
$l34 = 1;
goto B1072;
B1074:
$l12 = 0;
$l18 = (\is_int($v64 = $l21 + -4) ? $v64 : namespace\__add64($l21, -4));
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1065; }
$t308 = ($l18 & 0xFFFFFFFF);
if ($t308 === 0) { goto B1071; } elseif ($t308 === 1) { goto B1070; } else { goto B1071; }
B1073:
namespace\__zero24($l10 + 2976);
$l34 = 0;
B1072:
$l18 = (namespace\__loadI64($l10 + 4672));
$t310 = namespace\__loadI64($l10 + 4664);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t310) === 0))) { goto B1123; }
$l18 = (F1639::run($l0, $l5, 6, ($l10 + 4656) & 0xFFFFFFFF));
if (((($l18 & 255) !== 1))) { goto B1123; }
$l12 = 4294967295;
$l18 = (($l18 >> 32) & 4294967295);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1134; }
$l12 = (namespace\__loadI32((($l14 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 4));
B1134:
$l31 = ($l10 + 2928) & 0xFFFFFFFF;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 4294967295))) { goto B1143; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1069; }
$l2 = ($l14 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2 + 26)) !== 1))) { goto B1150; }
F906::run(($l10 + 184) & 0xFFFFFFFF, $l0, $l12);
$l16 = (namespace\__loadI64($l10 + 200));
namespace\__storeI64($l10 + 1352, $l16);
namespace\__storeI64($l10 + 1344, (namespace\__loadI64($l10 + 192)));
namespace\__storeI64($l10 + 1336, (namespace\__loadI64($l10 + 184)));
F1910::run(($l10 + 160) & 0xFFFFFFFF, ($l10 + 1336) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 676, 0);
$l18 = (namespace\__loadI64($l10 + 176));
namespace\__storeI64($l10 + 688, $l18);
$l23 = (namespace\__loadI64($l10 + 168));
namespace\__storeI64($l10 + 680, $l23);
$l24 = (namespace\__loadI32($l10 + 160));
namespace\__storeI32($l10 + 672, $l24);
if ((($l16 < 1))) { goto B1174; }
namespace\f64(($l10 + 1336) & 0xFFFFFFFF);
B1174:
$l15 = 0;
$l25 = (int)(($l18 < -6917529027641081856));
if ((((($l25) ? (((($l18 >> 56) & 255)) & 31) : $l23) !== 14))) { goto B1180; }
$l15 = (int)(((namespace\f21(($l25) ? (($l10 + 672) & 0xFFFFFFFF) : $l24, 1053534, 14)) === 0));
B1180:
if ((($l18 < 1))) { goto B1187; }
namespace\f64(($l10 + 672) & 0xFFFFFFFF);
B1187:
if ((($l15 === 0))) { goto B1150; }
F1917::run(($l10 + 2920) & 0xFFFFFFFF, $l0, $l12, 1229592);
if ((((namespace\__loadI328U($l10 + 2920)) === 0))) { goto B1150; }
namespace\__storeI64($l10 + 2968, (namespace\__loadI64($l31 + 16)));
namespace\__storeI64($l10 + 2960, (namespace\__loadI64($l31 + 8)));
namespace\__storeI64($l10 + 2952, (namespace\__loadI64($l31)));
$l26 = (F2083::run(($l10 + 2952) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI64($l10 + 2968)) < 1))) { goto B1206; }
namespace\f64(($l10 + 2952) & 0xFFFFFFFF);
B1206:
if ((($l27 > $l26))) { goto B1150; }
if ((($l26 != $l26))) { goto B1150; }
if ((($l27 == $l26))) { goto B1216; }
$l27 = $l26;
goto B1150;
B1216:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B1150:
$l12 = (namespace\__loadI32($l2 + 8));
continue 1;
}
B1143:
if ((($l27 > (0.1)))) { goto B1122; }
B1123:
if ((($l21 === 4))) { goto B1064; }
goto B1063;
B1122:
if ((($l21 !== 4))) { goto B1063; }
if (((namespace\f21($l22, 1052340, 4)))) { goto B1064; }
if (((((namespace\__loadI328U($l10 + 4476)) & 1) === 0))) { goto B1064; }
if (((namespace\__loadI328U($l10 + 4508)) & 1)) { goto B1064; }
if ((($l17 < 1))) { goto B1247; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B1247:
$l2 = (namespace\__loadI32($l10 + 3000));
$l11 = (namespace\__loadI64($l10 + 3008));
$l12 = (($l11 === 0)) ? 1299584 : $l2;
F1939::run(($l10 + 2888) & 0xFFFFFFFF, $l12, $l11);
F1642::run(($l10 + 2864) & 0xFFFFFFFF, $l12, $l11, ($l10 + 4400) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 3016)) === 0))) { goto B1259; }
namespace\f80($l2);
B1259:
$l12 = (namespace\__loadI32($l10 + 2864));
$l11 = (namespace\__loadI64($l10 + 2872));
F1939::run(($l10 + 2832) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $l12, $l11);
if ((((namespace\__loadI64($l10 + 2880)) === 0))) { goto B1270; }
namespace\f80($l12);
B1270:
$l4 = (F2086::run(($l10 + 4400) & 0xFFFFFFFF));
$t362 = namespace\__loadF64($l10 + 4816);
$t363 = namespace\__loadI328U($l10 + 4477);
$l12 = (namespace\__loadI32((((($l10 + 4400) & 0xFFFFFFFF) + (($t363) ? 474 : 72)) & 0xFFFFFFFF)));
$t365 = namespace\__loadF64($l10 + 4824);
namespace\__storeI328($l10 + 2831, (F2084::run(($t362 * ((float)($l12 >> (24 & 31)))) * $t365)));
namespace\__storeI328($l10 + 2830, $l12 >> (16 & 31));
namespace\__storeI328($l10 + 2829, $l12 >> (8 & 31));
namespace\__storeI328($l10 + 2828, $l12);
$t367 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 144) & 0xFFFFFFFF, $l0, $l1, 1229832, $l3, $t367);
namespace\__storeI64($l10 + 2800, -4647714812233515008);
namespace\__storeI64($l10 + 2792, -4647714812233515008);
namespace\__storeI64($l10 + 2808, 0);
namespace\__storeI64($l10 + 2816, 0);
$t368 = namespace\__loadF64($l10 + 152);
$t369 = namespace\__loadI64($l10 + 144);
$l3 = $l4 * ((($t369 === 0)) ? (0.0) : $t368);
namespace\__storeF64($l10 + 2784, $l3);
namespace\__storeF64($l10 + 2776, $l3);
namespace\__storeF64($l10 + 2768, $l3);
namespace\__storeF64($l10 + 2760, $l3);
F2264::run($l9, ($l10 + 2832) & 0xFFFFFFFF, ($l10 + 2760) & 0xFFFFFFFF, ($l10 + 2828) & 0xFFFFFFFF, $l27 * $l4);
goto B1061;
B1071:
$l12 = (int)(((namespace\f21($l22, 1050546, 4)) === 0));
goto B1065;
B1070:
if (((namespace\f21($l22, 1059418, 5)))) { goto B1065; }
if ((($l17 < 1))) { goto B1311; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B1311:
$t374 = namespace\__loadI32($l5 + 80);
$t375 = namespace\__loadI64($l5 + 88);
$l11 = (F598::run($l5, $t374, $t375, $l1));
$t377 = namespace\__loadI64($l5 + 112);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t377 ^ \PHP_INT_MIN)))) { goto B1316; }
$l5 = ((namespace\__loadI32($l5 + 104)) + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l5 + 16));
$l26 = (namespace\__loadF64($l5 + 8));
$l27 = (namespace\__loadF64($l5));
namespace\__zero24($l10 + 5216);
namespace\__storeI64($l10 + 5208, 0);
if ((((namespace\__loadI328U($l10 + 4885)) !== 1))) { goto B1336; }
$l37 = (namespace\__loadF64($l10 + 4816));
if ((($l37 <= (0.0)))) { goto B1336; }
$l29 = (namespace\__loadF64($l10 + 4840));
$l38 = (F1914::run($l0, $l1, 1244864, $l3, $l29));
$l39 = (F1914::run($l0, $l1, 1244936, $l4, $l29));
F1915::run(($l10 + 368) & 0xFFFFFFFF, $l0, $l1, 1247936, $l3, $l29);
$l16 = (namespace\__loadI64($l10 + 376));
$l17 = (namespace\__loadI64($l10 + 368));
F1915::run(($l10 + 352) & 0xFFFFFFFF, $l0, $l1, 1241232, $l4, $l29);
$l18 = (namespace\__loadI64($l10 + 360));
$l11 = (namespace\__loadI64($l10 + 352));
if ((($l17 !== 0))) { goto B1361; }
$l3 = namespace\__fdiv(($l27 * ((($l11 === 0)) ? $l26 : (\unpack('e', \pack('q', $l18))[1]))), $l26);
goto B1360;
B1361:
$l3 = \unpack('e', \pack('q', $l16))[1];
B1360:
if ((($l11 !== 0))) { goto B1370; }
$l4 = namespace\__fdiv(($l26 * $l3), $l27);
goto B1369;
B1370:
$l4 = \unpack('e', \pack('q', $l18))[1];
B1369:
if ((($l3 <= (0.0)))) { goto B1336; }
if ((($l4 <= (0.0)))) { goto B1336; }
namespace\__storeF64($l10 + 5448, $l4);
namespace\__storeF64($l10 + 5440, $l3);
namespace\__storeF64($l10 + 5432, $l39);
namespace\__storeF64($l10 + 5424, $l38);
F1917::run(($l10 + 5208) & 0xFFFFFFFF, $l0, $l1, 1229784);
if (((namespace\__loadI328U($l10 + 5208)))) { goto B1388; }
$l11 = 0;
$l17 = 13;
$l0 = 0;
$l1 = 1052313;
goto B1387;
B1388:
$l11 = (namespace\__loadI64($l10 + 5232));
$l17 = (namespace\__loadI64($l10 + 5224));
$l0 = (namespace\__loadI32($l10 + 5220));
$l1 = (namespace\__loadI32($l10 + 5216));
B1387:
namespace\__storeI64($l10 + 5176, $l11);
namespace\__storeI64($l10 + 5168, $l17);
namespace\__storeI32($l10 + 5164, $l0);
namespace\__storeI32($l10 + 5160, $l1);
F2251::run(($l10 + 768) & 0xFFFFFFFF, 0.0, 0.0, $l27, $l26, ($l10 + 5424) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
namespace\__storeF64($l10 + 5264, (namespace\__loadF64($l10 + 808)));
namespace\__storeF64($l10 + 5256, (namespace\__loadF64($l10 + 800)));
$t406 = namespace\__loadF64($l10 + 792);
namespace\__storeF64($l10 + 5280, $l26 * $t406);
$t407 = namespace\__loadF64($l10 + 768);
namespace\__storeF64($l10 + 5272, $l27 * $t407);
if (((((int)(($l37 < (1.0)))) === 0))) { goto B1420; }
F1855::run($l9, $l37);
B1420:
F1480::run($l9, ($l10 + 4400) & 0xFFFFFFFF);
F1910::run(($l10 + 328) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 5068, 0);
$l11 = (namespace\__loadI64($l10 + 344));
namespace\__storeI64($l10 + 5080, $l11);
namespace\__storeI64($l10 + 5072, (namespace\__loadI64($l10 + 336)));
namespace\__storeI32($l10 + 5064, (namespace\__loadI32($l10 + 328)));
if ((((namespace\__loadI64($l10 + 5176)) < 1))) { goto B1435; }
namespace\f64(($l10 + 5160) & 0xFFFFFFFF);
B1435:
$l0 = (namespace\f325(($l10 + 5064) & 0xFFFFFFFF, 1229472));
if ((($l11 < 1))) { goto B1443; }
namespace\f64(($l10 + 5064) & 0xFFFFFFFF);
B1443:
if (((($l0 & 1) === 0))) { goto B1448; }
namespace\__fill($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l10 + 808, -4647714812233515008);
namespace\__storeI64($l10 + 800, -4647714812233515008);
F2102::run($l9, ($l10 + 5424) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF);
B1448:
F1881::run($l9, $l7, ($l10 + 5256) & 0xFFFFFFFF);
F1482::run($l9);
if (((((int)(($l37 < (1.0)))) === 0))) { goto B1336; }
F1852::run($l9);
B1336:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1316:
if ((((namespace\__loadI328U($l10 + 4885)) !== 1))) { goto B1068; }
$l7 = ($l5 + 128) & 0xFFFFFFFF;
F597::run(($l10 + 416) & 0xFFFFFFFF, $l7, $l1);
if (((((int)(((namespace\__loadI648U($l10 + 416)) === 0))) === 0))) { goto B1067; }
$t422 = namespace\__loadF64($l10 + 4840);
F1915::run(($l10 + 400) & 0xFFFFFFFF, $l0, $l1, 1247936, $l3, $t422);
if ((((namespace\__loadI64($l10 + 400)) === 0))) { goto B1475; }
if (((((int)(((namespace\__loadF64($l10 + 408)) > (0.0)))) === 0))) { goto B1066; }
B1475:
$l3 = (namespace\__loadF64($l10 + 4840));
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
F1915::run(($l10 + 384) & 0xFFFFFFFF, $l0, $l1, 1241232, $l4, $l3);
if ((((namespace\__loadI64($l10 + 384)) === 0))) { goto B1487; }
if (((((int)(((namespace\__loadF64($l10 + 392)) > (0.0)))) === 0))) { goto B107; }
B1487:
F264::run($l7, $l1, 1);
F285::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1231032);
if (((namespace\__loadI328U($l10 + 768)))) { goto B1498; }
F285::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1230000);
if (((namespace\__loadI328U($l10 + 768)))) { goto B1498; }
$l11 = 0;
$l7 = 0;
$l12 = 1098293;
$l17 = 0;
goto B1497;
B1498:
$l17 = (namespace\__loadI64($l10 + 792));
$l11 = (namespace\__loadI64($l10 + 784));
$l7 = (namespace\__loadI32($l10 + 780));
$l12 = (namespace\__loadI32($l10 + 776));
B1497:
$l0 = (F247::run(($l5 + 256) & 0xFFFFFFFF, 32, 1057053569));
namespace\__storeI64($l0 + 24, $l17);
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI32($l0 + 12, $l7);
namespace\__storeI32($l0 + 8, $l12);
namespace\__storeI32($l0, $l1);
goto B107;
B1069:
namespace\f48(528526784, 903);
namespace\__trap();
B1068:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1067:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1066:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1065:
if ((($l17 < 1))) { goto B1542; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B1542:
if ((($l12 === 0))) { goto B1548; }
if ((((namespace\__loadI328U($l10 + 4885)) === 0))) { goto B1551; }
$l23 = (namespace\__loadI64($l9 + 8));
$l26 = (namespace\__loadF64($l10 + 4816));
$l12 = (int)(($l26 < (1.0)));
if ((($l12 === 0))) { goto B1557; }
F1855::run($l9, $l26);
B1557:
$l38 = ($l12) ? (1.0) : $l26;
$t448 = namespace\__loadF64($l10 + 4840);
$l27 = (F1914::run($l0, $l1, 1244864, $l3, $t448));
$t450 = namespace\__loadF64($l10 + 4840);
$l29 = (F1914::run($l0, $l1, 1244936, $l4, $t450));
$t452 = namespace\__loadF64($l10 + 4840);
$l39 = (F1914::run($l0, $l1, 1244888, $l3, $t452));
$t454 = namespace\__loadF64($l10 + 4840);
$l37 = (F1914::run($l0, $l1, 1244960, $l4, $t454));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 4294967295))) { goto B1547; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1582; }
$l12 = ($l14 + ((($l15 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 26)) !== 1))) { goto B1585; }
F906::run(($l10 + 304) & 0xFFFFFFFF, $l0, $l15);
$l18 = (namespace\__loadI64($l10 + 320));
namespace\__storeI64($l10 + 1328, $l18);
namespace\__storeI64($l10 + 1320, (namespace\__loadI64($l10 + 312)));
namespace\__storeI64($l10 + 1312, (namespace\__loadI64($l10 + 304)));
F1910::run(($l10 + 280) & 0xFFFFFFFF, ($l10 + 1312) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 652, 0);
$l17 = (namespace\__loadI64($l10 + 296));
namespace\__storeI64($l10 + 664, $l17);
$l16 = (namespace\__loadI64($l10 + 288));
namespace\__storeI64($l10 + 656, $l16);
$l13 = (namespace\__loadI32($l10 + 280));
namespace\__storeI32($l10 + 648, $l13);
if ((($l18 < 1))) { goto B1609; }
namespace\f64(($l10 + 1312) & 0xFFFFFFFF);
B1609:
$l2 = 0;
$l22 = (int)(($l17 < -6917529027641081856));
if ((((($l22) ? (((($l17 >> 56) & 255)) & 31) : $l16) !== 5))) { goto B1615; }
$l2 = (int)(((namespace\f21(($l22) ? (($l10 + 648) & 0xFFFFFFFF) : $l13, 1055255, 5)) === 0));
B1615:
if ((($l17 < 1))) { goto B1622; }
namespace\f64(($l10 + 648) & 0xFFFFFFFF);
B1622:
if (($l2)) { goto B1547; }
B1585:
$l15 = (namespace\__loadI32($l12 + 8));
continue 1;
B1582:
break;
}
namespace\f48(528526784, 1206);
namespace\__trap();
B1551:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1548:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1547:
namespace\__zero24($l10 + 2736);
namespace\__storeI64($l10 + 2712, 0);
namespace\__storeI64($l10 + 2720, 0);
namespace\__storeI64($l10 + 2728, 0);
namespace\__storeI64($l10 + 2680, (namespace\__loadI64($l10 + 4560)));
namespace\__storeI64($l10 + 2688, (namespace\__loadI64($l10 + 4568)));
$l11 = (namespace\__loadI64($l10 + 4576));
namespace\__storeI64($l10 + 2696, $l11);
$l27 = $l27 + $l39;
namespace\__storeF64($l10 + 2704, $l27);
if ((($l11 > 0))) { goto B1661; }
if ((($l11 !== -5764607523034234880))) { goto B1660; }
B1661:
namespace\f115(($l10 + 2680) & 0xFFFFFFFF);
B1660:
if ((($l15 !== 4294967295))) { goto B1671; }
namespace\__zero24($l10 + 2656);
F2265::run($l0, $l1, 0, ($l10 + 2656) & 0xFFFFFFFF);
F734::run(($l10 + 256) & 0xFFFFFFFF, ($l10 + 2656) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 1292, 0);
$l11 = (namespace\__loadI64($l10 + 272));
namespace\__storeI64($l10 + 1304, $l11);
namespace\__storeI64($l10 + 1296, (namespace\__loadI64($l10 + 264)));
namespace\__storeI32($l10 + 1288, (namespace\__loadI32($l10 + 256)));
F2266::run(($l10 + 232) & 0xFFFFFFFF, ($l10 + 1288) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l10 + 248));
namespace\__storeI64($l10 + 1280, $l17);
namespace\__storeI64($l10 + 1272, (namespace\__loadI64($l10 + 240)));
namespace\__storeI64($l10 + 1264, (namespace\__loadI64($l10 + 232)));
if ((($l11 < 1))) { goto B1695; }
namespace\f64(($l10 + 1288) & 0xFFFFFFFF);
B1695:
namespace\f65(($l10 + 208) & 0xFFFFFFFF, ($l10 + 1264) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 224));
namespace\__storeI64($l10 + 2648, $l11);
namespace\__storeI64($l10 + 2640, (namespace\__loadI64($l10 + 216)));
namespace\__storeI64($l10 + 2632, (namespace\__loadI64($l10 + 208)));
if ((($l17 < 1))) { goto B1708; }
namespace\f64(($l10 + 1264) & 0xFFFFFFFF);
B1708:
F2267::run(($l10 + 2152) & 0xFFFFFFFF, $l0, $l5, ($l10 + 2632) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, $l27, $l29 + $l37, $l38, $l8);
if ((($l11 < 1))) { goto B1714; }
namespace\f64(($l10 + 2632) & 0xFFFFFFFF);
B1714:
$l1 = (namespace\__loadI328U($l10 + 2152));
namespace\__copy($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, (($l10 + 2152) & 0xFFFFFFFF) | 1, 471);
if ((($l1 === 0))) { goto B1723; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 1688) & 0xFFFFFFFF, ($l10 + 775) & 0xFFFFFFFF, 464);
F2268::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 1688) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B1722;
B1723:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
B1722:
F2269::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, $l27, ($l10 + 2712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 2696)) < 1))) { goto B1669; }
goto B1670;
B1671:
namespace\__storeF64($l10 + 1680, $l27);
namespace\__storeI328($l10 + 1671, 0);
namespace\__storeI328($l10 + 1670, 0);
namespace\__storeF64($l10 + 1672, $l29 + $l37);
F2270::run($l0, $l1, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l38, 0, ($l10 + 1680) & 0xFFFFFFFF, ($l10 + 1672) & 0xFFFFFFFF, ($l10 + 1671) & 0xFFFFFFFF, ($l10 + 1670) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, ($l10 + 2704) & 0xFFFFFFFF, $l8, ($l10 + 2712) & 0xFFFFFFFF);
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
$t494 = namespace\__loadF64($l10 + 2704);
F2269::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, $t494, ($l10 + 2712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 2696)) < 1))) { goto B1669; }
B1670:
namespace\f64(($l10 + 2680) & 0xFFFFFFFF);
B1669:
$t497 = namespace\__loadI32($l10 + 2736);
$t498 = namespace\__loadI64($l10 + 2744);
$t499 = namespace\__loadI64($l10 + 2752);
F1648::run($t497, $t498, $t499);
F1633::run($l0, $l5, $l6, $l3, $l4, $l7, $l8, ($l10 + 2712) & 0xFFFFFFFF, $l9);
if (((((int)(($l26 < (1.0)))) === 0))) { goto B107; }
F2256::run($l9, $l23);
goto B107;
B1064:
$l1 = (int)(((namespace\f21($l22, 1058622, 4)) !== 0));
goto B1062;
B1063:
$l1 = 1;
B1062:
if ((($l17 < 1))) { goto B1769; }
namespace\f64(($l10 + 4896) & 0xFFFFFFFF);
B1769:
F2085::run($l0, ($l10 + 3000) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, $l5, $l6, $l3, $l4, $l1, $l7, $l8, $l9);
if ((((namespace\__loadI64($l10 + 3016)) === 0))) { goto B1061; }
namespace\f80((namespace\__loadI6432U($l10 + 3000)));
B1061:
if ((($l34 === 0))) { goto B1782; }
$l11 = (namespace\__loadI64($l10 + 2984));
$l25 = (namespace\__loadI32($l10 + 2976));
$l17 = 0;
$l18 = (namespace\__loadI64($l10 + 4696));
$t510 = namespace\__loadI64($l10 + 4688);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t510) !== 0))) { goto B1790; }
$l18 = (namespace\__loadI64($l10 + 4720));
$t513 = namespace\__loadI64($l10 + 4712);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t513) !== 0))) { goto B1790; }
$l18 = (namespace\__loadI64($l10 + 4744));
$t516 = namespace\__loadI64($l10 + 4736);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t516) === 0))) { goto B1781; }
B1790:
$l1 = (($l11 === 0)) ? 1299584 : $l25;
$l24 = ($l10 + 4680) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 768, 0);
namespace\__storeI64($l10 + 776, 0);
namespace\__storeI64($l10 + 784, 0);
$l12 = 0;
$l29 = 0.0;
$l37 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B1825; }
$t520 = (namespace\__loadI328U($l1));
if ($t520 === 0) { goto B1830; } elseif ($t520 === 1) { goto B1832; } elseif ($t520 === 2) { goto B1831; } elseif ($t520 === 3) { goto B1829; } else { goto B1830; }
B1832:
$l26 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
if (($l12 & 1)) { goto B1841; }
F1154::run(($l10 + 768) & 0xFFFFFFFF, $l27, $l26, 0.0, 0, 0.0, 0);
$l18 = (namespace\__loadI64($l10 + 776));
$l17 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if (((($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1824; }
$l12 = 1;
$l29 = $l26;
$l37 = $l27;
goto B1822;
B1841:
$l38 = 0.0;
$l4 = $l27 - $l4;
$l3 = $l26 - $l3;
$l12 = (int)(((($l4 * $l4) + ($l3 * $l3)) > (1.0E-12)));
if ((($l12 === 0))) { goto B1856; }
$l38 = (F2035::run($l3, $l4));
$l18 = (namespace\__loadI64($l10 + 776));
if ((($l18 === 0))) { goto B1856; }
$l2 = ((namespace\__loadI32($l10 + 768)) + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__storeI328((($l2 + 4294967289) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l2 + 4294967280) & 0xFFFFFFFF), $l38);
B1856:
F1154::run(($l10 + 768) & 0xFFFFFFFF, $l27, $l26, $l38, $l12, 0.0, 0);
$l12 = 1;
goto B1822;
B1831:
if (((($l12 & 1) === 0))) { goto B1828; }
$l12 = ($l1 + 40) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l12));
$l41 = $l26 - $l4;
$l27 = (namespace\__loadF64($l12));
$l42 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l43 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$t536 = $l27 - $l42;
$l27 = $l27 - $l43;
$l12 = ($l1 + 48) & 0xFFFFFFFF;
$l39 = (namespace\__loadF64($l12));
$l44 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l38 = $l39 - $l44;
$l2 = (int)(((($l38 * $l38) + ($l27 * $l27)) <= (1.0E-12)));
$l27 = ($l2) ? $t536 : $l27;
$l45 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$t540 = $l27;
$t541 = $l27 * $l27;
$l27 = ($l2) ? ($l39 - $l45) : $l38;
$l2 = (int)((($t541 + ($l27 * $l27)) <= (1.0E-12)));
$l39 = ($l2) ? $l41 : $t540;
$l38 = (namespace\__loadF64($l12));
$l46 = $l38 - $l3;
$l40 = ($l2) ? $l46 : $l27;
$l47 = ($l39 * $l39) + ($l40 * $l40);
$t543 = $l43 - $l4;
$l4 = $l42 - $l4;
$l27 = $l45 - $l3;
$l12 = (int)(((($l27 * $l27) + ($l4 * $l4)) <= (1.0E-12)));
$l4 = ($l12) ? $t543 : $l4;
$l3 = ($l12) ? ($l44 - $l3) : $l27;
$l12 = (int)(((($l4 * $l4) + ($l3 * $l3)) <= (1.0E-12)));
$l4 = ($l12) ? $l41 : $l4;
$l3 = ($l12) ? $l46 : $l3;
if (((((int)(((($l4 * $l4) + ($l3 * $l3)) > (1.0E-12)))) === 0))) { goto B1911; }
$l18 = (namespace\__loadI64($l10 + 776));
if ((($l18 === 0))) { goto B1911; }
$l12 = ((namespace\__loadI32($l10 + 768)) + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__storeI328((($l12 + 4294967289) & 0xFFFFFFFF), 1);
$t548 = F2035::run($l3, $l4);
namespace\__storeF64((($l12 + 4294967280) & 0xFFFFFFFF), $t548);
B1911:
$l3 = 0.0;
$l12 = (int)(($l47 > (1.0E-12)));
if ((($l12 === 0))) { goto B1934; }
$l3 = (F2035::run($l40, $l39));
B1934:
F1154::run(($l10 + 768) & 0xFFFFFFFF, $l26, $l38, $l3, $l12, 0.0, 0);
$l12 = 1;
$l3 = $l38;
$l4 = $l26;
goto B1819;
B1830:
$l37 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l29 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
F1154::run(($l10 + 768) & 0xFFFFFFFF, $l37, $l29, 0.0, 0, 0.0, 0);
$l18 = (namespace\__loadI64($l10 + 776));
$l17 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1821; }
namespace\f45(1051863799, 46);
namespace\__trap();
B1829:
if (($l12 & 1)) { goto B1823; }
B1828:
$l12 = 0;
goto B1819;
B1825:
$l11 = 0;
namespace\__zero24($l10 + 5424);
$l17 = (namespace\__loadI64($l10 + 776));
$l18 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l22 = (namespace\__loadI32($l10 + 768));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 !== $l11))) { goto B1978; }
if ((((namespace\__loadI64($l10 + 784)) === 0))) { goto B1981; }
namespace\f80($l22);
B1981:
$l16 = (namespace\__loadI64($l10 + 5440));
$l17 = (namespace\__loadI64($l10 + 5432));
$l15 = ($l10 + 4728) & 0xFFFFFFFF;
$l22 = ($l10 + 4704) & 0xFFFFFFFF;
$l31 = (namespace\__loadI32($l10 + 5424));
$l1 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B1997; }
if ((((namespace\__loadI32($l13)) <= 65535))) { goto B2002; }
if (((((int)(($l16 === 0))) === 0))) { goto B1996; }
goto B1781;
B2002:
$l3 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l4 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64($l1));
$l12 = (namespace\__loadI328U((($l1 + 24) & 0xFFFFFFFF)));
if (($l12)) { goto B2018; }
namespace\__storeI32($l10 + 772, 0);
$l18 = (namespace\__loadI64($l10 + 4696));
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
namespace\__storeI64($l10 + 784, $l11);
$t574 = namespace\__loadI32($l10 + 4680);
$l14 = (int)(($l18 < -6917529027641081856));
namespace\__storeI32($l10 + 768, ($l14) ? $l24 : $t574);
$t575 = namespace\__loadI64($l10 + 4688);
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t575;
namespace\__storeI64($l10 + 776, $l18);
if ((($l2 === 0))) { goto B2017; }
goto B2016;
B2018:
if ((($l12 !== 2))) { goto B2039; }
namespace\__storeI32($l10 + 772, 0);
$l18 = (namespace\__loadI64($l10 + 4744));
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
namespace\__storeI64($l10 + 784, $l11);
$t579 = namespace\__loadI32($l10 + 4728);
$l14 = (int)(($l18 < -6917529027641081856));
namespace\__storeI32($l10 + 768, ($l14) ? $l15 : $t579);
$t580 = namespace\__loadI64($l10 + 4736);
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t580;
namespace\__storeI64($l10 + 776, $l18);
if ((($l2 === 0))) { goto B2017; }
goto B2016;
B2039:
namespace\__storeI32($l10 + 772, 0);
$l18 = (namespace\__loadI64($l10 + 4720));
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
namespace\__storeI64($l10 + 784, $l11);
$t583 = namespace\__loadI32($l10 + 4704);
$l14 = (int)(($l18 < -6917529027641081856));
namespace\__storeI32($l10 + 768, ($l14) ? $l22 : $t583);
$t584 = namespace\__loadI64($l10 + 4712);
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t584;
namespace\__storeI64($l10 + 776, $l18);
if (($l2)) { goto B2016; }
B2017:
namespace\f115(($l10 + 768) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 784));
$l18 = (namespace\__loadI64($l10 + 776));
B2016:
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l18) === 0))) { goto B2080; }
$l18 = (F1639::run($l0, $l5, 3, ($l10 + 768) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B2085; }
namespace\f64(($l10 + 768) & 0xFFFFFFFF);
B2085:
if (((($l18 & 255) !== 1))) { goto B2079; }
F2271::run($l0, (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF), $l26, $l4, $l3, (int)(($l12 === 0)), ($l10 + 4400) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9);
goto B2079;
B2080:
if ((($l11 < 1))) { goto B2079; }
namespace\f64(($l10 + 768) & 0xFFFFFFFF);
B2079:
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
B1997:
if ((($l16 === 0))) { goto B1781; }
B1996:
namespace\f80($l31);
goto B1781;
B1978:
$l1 = ($l22 + $l12) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l1));
$l2 = (namespace\__loadI328U((($l1 + 33) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI328U((($l1 + 32) & 0xFFFFFFFF)));
$l4 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l3 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l15 = (($l11 === 0)) ? 0 : ((($l18 === $l11)) ? 2 : 1);
$t600 = $l15;
if ($t600 === 0) { goto B2126; } elseif ($t600 === 1) { goto B2124; } elseif ($t600 === 2) { goto B2125; } else { goto B2124; }
B2126:
$l3 = ($l2 & 1) ? $l4 : (($l14 & 1) ? $l3 : (0.0));
goto B2123;
B2125:
$l3 = ($l14 & 1) ? $l3 : (($l2 & 1) ? $l4 : (0.0));
goto B2123;
B2124:
$l1 = $l14 & 1;
if ((($l1 === 0))) { goto B2138; }
if (($l2 & 1)) { goto B2137; }
B2138:
$l3 = ($l1) ? $l3 : (($l2 & 1) ? $l4 : (0.0));
goto B2123;
B2137:
$t603 = F211::run($l3);
$t604 = F211::run($l4);
$l29 = $t603 + $t604;
$t605 = F212::run($l3);
$t606 = F212::run($l4);
$l4 = $t605 + $t606;
if (((((int)(((($l29 * $l29) + ($l4 * $l4)) > (1.0E-12)))) === 0))) { goto B2148; }
$l3 = (F2035::run($l4, $l29));
goto B2123;
B2148:
$l3 = $l3 + (1.5707963267948966);
B2123:
$l1 = (F247::run(($l10 + 5424) & 0xFFFFFFFF, 32, 2103727599));
namespace\__storeI328($l1 + 24, $l15);
namespace\__storeF64($l1 + 16, $l3);
namespace\__storeF64($l1 + 8, $l27);
namespace\__storeF64($l1, $l26);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B1824:
namespace\f45(1051863799, 79);
namespace\__trap();
B1823:
$l12 = 1;
$l18 = (namespace\__loadI64($l10 + 776));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1819; }
$l3 = $l29 - $l3;
$l4 = $l37 - $l4;
if (((((int)(((($l3 * $l3) + ($l4 * $l4)) > (1.0E-12)))) === 0))) { goto B1820; }
$l12 = 1;
$l2 = (namespace\__loadI32($l10 + 768));
$l14 = ($l2 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__storeI328((($l14 + 4294967289) & 0xFFFFFFFF), 1);
$l3 = (F2035::run($l3, $l4));
namespace\__storeF64((($l14 + 4294967280) & 0xFFFFFFFF), $l3);
$l2 = ($l2 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t615 = namespace\__loadF64($l2 + 24);
$t616 = namespace\__loadI328U($l2 + 33);
F1154::run(($l10 + 768) & 0xFFFFFFFF, $l37, $l29, $l3, 1, $t615, $t616);
goto B1820;
B1822:
$l3 = $l26;
$l4 = $l27;
goto B1819;
B1821:
$l12 = 1;
B1820:
$l3 = $l29;
$l4 = $l37;
B1819:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B1782:
if ((((namespace\__loadI64($l10 + 2992)) === 0))) { goto B2214; }
namespace\f80((namespace\__loadI6432U($l10 + 2976)));
B2214:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B1781:
if ((((namespace\__loadI64($l10 + 2992)) === 0))) { goto B2224; }
namespace\f80($l25);
B2224:
F1644::run(($l10 + 4400) & 0xFFFFFFFF);
goto B107;
B108:
if (((((int)(($l26 < (1.0)))) === 0))) { goto B107; }
F2256::run($l9, $l16);
B107:
if (((($l20 & 1) === 0))) { goto B2237; }
F1876::run($l9);
B2237:
if ((($l19 === 0))) { goto B43; }
B106:
F1482::run($l9);
B43:
$__bloodpdfEngineG0 = ($l10 + 5696) & 0xFFFFFFFF;
}
}
