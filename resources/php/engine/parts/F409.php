<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F409 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F799::run($l0, $l1, $l2, $l3);
$l5 = (namespace\__loadI32($l1 + 92));
if ((($l5 === 4294967295))) { goto B21; }
$t2 = namespace\__loadI64($l0 + 2624);
$l6 = $l5;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B21; }
F800::run($l0, $l1, $l2, $l3);
$t4 = namespace\__loadI64($l0 + 2648);
$l7 = $l2;
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B20; }
$t6 = namespace\__loadI64($l0 + 2624);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B19; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l1 + 864));
$l9 = (namespace\__loadF64($l1 + 816));
$l1 = ((namespace\__loadI32($l0 + 2616)) + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l1 + 536) & 0xFFFFFFFF))) === 0))) { goto B44; }
if ((((namespace\__loadI64($l0 + 3032)) === 0))) { goto B44; }
namespace\__storeI64($l4 + 112, (namespace\__loadI64((($l1 + 544) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 104, (namespace\__loadI64((($l1 + 536) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 96, (namespace\__loadI64((($l1 + 528) & 0xFFFFFFFF))));
F500::run(($l4 + 96) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l4 + 96));
$l10 = (namespace\__loadI64($l4 + 104));
F552::run($l0, (($l10 === 0)) ? 1298688 : $l1, $l10, $l2, 0);
if ((((namespace\__loadI64($l4 + 112)) === 0))) { goto B44; }
namespace\f85($l1);
B44:
$t23 = namespace\__loadI64($l0 + 2624);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B18; }
$l1 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2616)) + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF)));
if ((($l1 === 4294967295))) { goto B73; }
$t28 = namespace\__loadI64($l0 + 3080);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B73; }
$l11 = (namespace\__loadI64($l0 + 2648));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B73; }
$l12 = ((namespace\__loadI32($l0 + 3072)) + ((($l1 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 72, (namespace\__loadI64((($l12 + 104) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 80, (namespace\__loadI64((($l12 + 112) & 0xFFFFFFFF))));
$l10 = (namespace\__loadI64((($l12 + 120) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 88, $l10);
if ((($l10 > 0))) { goto B96; }
if ((($l10 !== -5764607523034234880))) { goto B95; }
B96:
namespace\f73(($l4 + 72) & 0xFFFFFFFF);
B95:
$l12 = (namespace\__loadI32($l0 + 2640));
$l13 = ($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t39 = namespace\__loadI32((($l13 + 688) & 0xFFFFFFFF));
$l10 = (namespace\__loadI64((($l13 + 696) & 0xFFFFFFFF)));
if (((F801::run((($l10 === 0)) ? 1298688 : $t39, $l10, ($l4 + 72) & 0xFFFFFFFF)) & 1)) { goto B104; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B114; }
namespace\__store24($l4 + 120, 0, $l11, $l12);
F559::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
$l12 = (namespace\__loadI32($l4 + 120));
$l11 = (namespace\__loadI64($l4 + 128));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 136)), $l11, $l12);
B114:
F71::run(((($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
B104:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B137; }
namespace\__store24($l4 + 120, 0, $l11, $l12);
F559::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
$l12 = (namespace\__loadI32($l4 + 120));
$l7 = (namespace\__loadI64($l4 + 128));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 136)), $l7, $l12);
B137:
F71::run(((($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B73; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B73:
$l7 = (namespace\__loadI64($l0 + 2624));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = ((1.0) - $l8) * $l9;
$l1 = ((namespace\__loadI32($l0 + 2616)) + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l1 + 304) & 0xFFFFFFFF)));
$t60 = namespace\__loadI64((($l1 + 296) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t60) === 0))) { goto B167; }
$l12 = ($l0 + 2488) & 0xFFFFFFFF;
if (((F802::run($l12, ($l1 + 288) & 0xFFFFFFFF)) & 1)) { goto B167; }
$l13 = (namespace\__loadI32($l0 + 2744));
$l1 = (namespace\f74(($l0 + 2736) & 0xFFFFFFFF, 16, 1492305251));
namespace\__storeI32($l1 + 8, $l2);
namespace\__storeF64($l1, ($l3 * $l8) + $l9);
$t66 = namespace\__loadI64($l0 + 2624);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B15; }
$l1 = ((namespace\__loadI32($l0 + 2616)) + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 48, (namespace\__loadI64((($l1 + 288) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 56, (namespace\__loadI64((($l1 + 296) & 0xFFFFFFFF))));
$l7 = (namespace\__loadI64((($l1 + 304) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 64, $l7);
if ((($l7 > 0))) { goto B198; }
if ((($l7 !== -5764607523034234880))) { goto B197; }
B198:
namespace\f73(($l4 + 48) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 64));
B197:
$t75 = namespace\__loadI32($l4 + 48);
$t76 = namespace\__loadI32($l4 + 52);
$t77 = namespace\__loadI64($l4 + 56);
F381::run($l12, $t75, $t76, $t77, $l7, $l13);
$l7 = (namespace\__loadI64($l0 + 2624));
B167:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B14; }
$l1 = ((namespace\__loadI32($l0 + 2616)) + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1 + 690));
if ((($l5 === 0))) { goto B21; }
$l12 = ($l1 + 376) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l12));
$l13 = ($l1 + 368) & 0xFFFFFFFF;
$t84 = namespace\__loadI64($l13);
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t84) === 0))) { goto B21; }
$l6 = (namespace\__loadI64($l12));
namespace\__storeI64($l4 + 24, $l6);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l13)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64((($l1 + 360) & 0xFFFFFFFF))));
$l3 = ($l3 * $l8) + $l9;
if ((($l6 > 0))) { goto B239; }
if ((($l6 !== -5764607523034234880))) { goto B238; }
B239:
namespace\f73(($l4 + 8) & 0xFFFFFFFF);
B238:
namespace\__storeI328($l4 + 45, $l5);
namespace\__storeI32($l4 + 40, $l2);
namespace\__storeF64($l4 + 32, $l3);
namespace\__storeI328($l4 + 44, (namespace\__loadI328U((($l1 + 689) & 0xFFFFFFFF))));
$t92 = namespace\f74(($l0 + 2760) & 0xFFFFFFFF, 40, 1492305251);
namespace\__copy($__bloodpdfEngineM, $t92, ($l4 + 8) & 0xFFFFFFFF, 40);
B21:
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
B20:
namespace\f48(746152625, 28);
namespace\__trap();
B19:
namespace\f48(746152625, 38);
namespace\__trap();
B18:
namespace\f48(746152625, 62);
namespace\__trap();
B17:
namespace\f48(746152625, 121);
namespace\__trap();
B16:
namespace\f48(746152625, 129);
namespace\__trap();
B15:
namespace\f48(746152625, 165);
namespace\__trap();
B14:
namespace\f48(746152625, 174);
namespace\__trap();
}
}
