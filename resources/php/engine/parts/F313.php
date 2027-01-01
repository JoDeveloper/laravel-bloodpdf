<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F313 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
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
$l8 = ($__bloodpdfEngineG0 - 7312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 3632) & 0xFFFFFFFF, 0, 3680);
$l9 = ($l0 + 1472) & 0xFFFFFFFF;
$l10 = (F314::run($l9));
F311::run(($l8 + 1616) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 3088) & 0xFFFFFFFF, $l9, 280);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 1616) & 0xFFFFFFFF, 280);
F312::run(($l8 + 1616) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 144) & 0xFFFFFFFF, $l0, 1472);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 1616) & 0xFFFFFFFF, 1472);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l3, 96);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 80);
namespace\__storeI64($l3 + 88, 4194304);
namespace\__storeI64($l3 + 80, 32);
$l11 = (namespace\__loadF64($l0 + 2024));
$l12 = (namespace\__loadF64($l0 + 2032));
F315::run(($l8 + 3632) & 0xFFFFFFFF, ($l8 + 3088) & 0xFFFFFFFF, ($l8 + 144) & 0xFFFFFFFF, ($l8 + 1616) & 0xFFFFFFFF, $l11, $l12);
$l13 = (namespace\__loadI64($l0 + 2000));
namespace\__storeI64($l0 + 2000, 0);
$l14 = (namespace\__loadI64($l0 + 2008));
namespace\__storeI64($l0 + 2008, 0);
$l15 = (namespace\__loadI64($l0 + 2016));
namespace\__storeI64($l0 + 2016, 0);
namespace\__storeI64($l8 + 6656, 0);
namespace\__storeI64($l8 + 6664, 0);
namespace\__storeF64($l8 + 6680, (\floor((namespace\__fdiv($l12, (0.75))))) * (0.75));
namespace\__storeF64($l8 + 6672, (\floor((namespace\__fdiv($l11, (0.75))))) * (0.75));
namespace\__storeI64($l8 + 120, $l13);
namespace\__storeI64($l8 + 128, $l14);
namespace\__storeI64($l8 + 136, $l15);
$t6 = namespace\__loadI32($l8 + 6760);
$t7 = namespace\__loadI64($l8 + 6768);
$t8 = namespace\__loadI64($l8 + 6776);
F316::run($t6, $t7, $t8);
namespace\__storeI64($l8 + 6776, (namespace\__loadI64($l8 + 136)));
$l14 = (namespace\__loadI64($l8 + 120));
namespace\__storeI64($l8 + 6760, $l14);
$l13 = (namespace\__loadI64($l8 + 128));
namespace\__storeI64($l8 + 6768, $l13);
$t12 = F317::run((($l13 === 0)) ? 1299072 : (($l14 & 0xFFFFFFFF)), $l13);
$l13 = (namespace\__loadI64($l0 + 2056));
$l14 = (\is_int($v64 = $t12 + $l13) ? $v64 : namespace\__add64($t12, $l13));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B68; }
namespace\__storeI64($l8 + 7168, $l14);
$l16 = ($l0 + 1752) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l16, 128);
namespace\__fill($__bloodpdfEngineM, $l16, 0, 128);
$l17 = ($l8 + 5808) & 0xFFFFFFFF;
F318::run($l17);
namespace\__copy($__bloodpdfEngineM, $l17, ($l8 + 1616) & 0xFFFFFFFF, 128);
F319::run(($l8 + 3528) & 0xFFFFFFFF, ($l8 + 3632) & 0xFFFFFFFF, $l2, $l10, $l11, $l12, 1245360, 0, 0.0);
F320::run(($l8 + 16) & 0xFFFFFFFF, ($l8 + 3632) & 0xFFFFFFFF, $l2, $l10, ($l8 + 3528) & 0xFFFFFFFF);
$l10 = ($l8 + 6688) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6704)) === 0))) { goto B85; }
namespace\f85((namespace\__loadI6432U($l8 + 6688)));
B85:
namespace\__zero24($l10);
$t18 = namespace\__loadI32($l8 + 6736);
$t19 = namespace\__loadI64($l8 + 6744);
$t20 = namespace\__loadI64($l8 + 6752);
F321::run($t18, $t19, $t20);
namespace\__zero24($l8 + 6736);
$t21 = namespace\__loadI32($l8 + 6808);
$t22 = namespace\__loadI64($l8 + 6816);
$t23 = namespace\__loadI64($l8 + 6824);
F322::run($t21, $t22, $t23);
namespace\__zero24($l8 + 6808);
$t24 = namespace\__loadI32($l8 + 6832);
$t25 = namespace\__loadI64($l8 + 6840);
$t26 = namespace\__loadI64($l8 + 6848);
F322::run($t24, $t25, $t26);
namespace\__zero24($l8 + 6832);
$l10 = ($l8 + 6856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6872)) === 0))) { goto B117; }
namespace\f85((namespace\__loadI6432U($l8 + 6856)));
B117:
namespace\__zero24($l10);
$l10 = ($l8 + 6880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6896)) === 0))) { goto B128; }
namespace\f85((namespace\__loadI6432U($l8 + 6880)));
B128:
namespace\__zero24($l10);
$t33 = namespace\__loadI32($l8 + 6904);
$t34 = namespace\__loadI64($l8 + 6912);
$t35 = namespace\__loadI64($l8 + 6920);
F323::run($t33, $t34, $t35);
namespace\__zero24($l8 + 6904);
$t36 = namespace\__loadI32($l8 + 6928);
$t37 = namespace\__loadI64($l8 + 6936);
$t38 = namespace\__loadI64($l8 + 6944);
F324::run($t36, $t37, $t38);
namespace\__zero24($l8 + 6928);
$l10 = ($l8 + 6952) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6968)) === 0))) { goto B153; }
namespace\f85((namespace\__loadI6432U($l8 + 6952)));
B153:
namespace\__zero24($l10);
$t42 = namespace\__loadI32($l8 + 7000);
$t43 = namespace\__loadI64($l8 + 7008);
$t44 = namespace\__loadI64($l8 + 7016);
F325::run($t42, $t43, $t44);
namespace\__zero24($l8 + 7000);
$t45 = namespace\__loadI32($l8 + 7024);
$t46 = namespace\__loadI64($l8 + 7032);
$t47 = namespace\__loadI64($l8 + 7040);
F326::run($t45, $t46, $t47);
namespace\__zero24($l8 + 7024);
$l10 = ($l8 + 7048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 7064)) === 0))) { goto B178; }
namespace\f85((namespace\__loadI6432U($l8 + 7048)));
B178:
$l18 = ($l0 + 2000) & 0xFFFFFFFF;
$l19 = ($l8 + 6760) & 0xFFFFFFFF;
$l13 = 0;
namespace\__zero24($l10);
$t51 = namespace\__loadI32($l8 + 7072);
$t52 = namespace\__loadI64($l8 + 7080);
$t53 = namespace\__loadI64($l8 + 7088);
F327::run($t51, $t52, $t53);
namespace\__zero24($l8 + 7072);
$t54 = namespace\__loadI32($l8 + 7096);
$t55 = namespace\__loadI64($l8 + 7104);
$t56 = namespace\__loadI64($l8 + 7112);
F328::run($t54, $t55, $t56);
namespace\__zero24($l8 + 7096);
$t57 = namespace\__loadI32($l8 + 7120);
$t58 = namespace\__loadI64($l8 + 7128);
$t59 = namespace\__loadI64($l8 + 7136);
F329::run($t57, $t58, $t59);
namespace\__zero24($l8 + 7120);
$t60 = namespace\__loadI32($l8 + 6712);
$l14 = (namespace\__loadI64($l8 + 6720));
F330::run(($l8 + 3528) & 0xFFFFFFFF, (($l14 === 0)) ? 1299072 : $t60, $l14, $l4, $l6, 0);
$l20 = ($l8 + 6784) & 0xFFFFFFFF;
$l21 = ($l8 + 6712) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l8 + 6792));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l13))) { goto B221; }
$t64 = namespace\__loadI64($l8 + 6792);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B67; }
$t66 = namespace\__loadI32($l8 + 6784);
$t67 = namespace\__loadI32($l8 + 6712);
$l14 = (namespace\__loadI64($l8 + 6720));
F330::run(($t66 + $l10) & 0xFFFFFFFF, (($l14 === 0)) ? 1299072 : $t67, $l14, $l4, $l6, 0);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B221:
$l22 = (namespace\__loadI64($l5 + 8));
namespace\f75($l8, 0, 0, 0, 104, 3370248105);
$l13 = (namespace\__loadI64($l8 + 8));
$l10 = (namespace\__loadI32($l8));
namespace\__copy($__bloodpdfEngineM, $l10, ($l8 + 3528) & 0xFFFFFFFF, 104);
$l15 = (namespace\__loadI64($l8 + 6792));
$l6 = (namespace\__loadI32($l8 + 6784));
namespace\__storeI64($l20 + 8, 0);
$l14 = (namespace\__loadI64($l8 + 6800));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l20, 0);
namespace\__store24($l8 + 3504, $l13, 1, $l10);
$l13 = $l15;
$l10 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B262; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 3400) & 0xFFFFFFFF, $l10, 104);
if ((($l14 !== 0))) { goto B268; }
F331::run(($l8 + 3400) & 0xFFFFFFFF);
B268:
$t77 = namespace\f74(($l8 + 3504) & 0xFFFFFFFF, 104, 3370248105);
namespace\__copy($__bloodpdfEngineM, $t77, ($l8 + 3400) & 0xFFFFFFFF, 104);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
B262:
$l13 = (namespace\__loadI64(0 + 1298840));
$l23 = $l13 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)))) | ($l13 & -4294967296));
namespace\f154($l6, ($l6) ? ((($l14 === 0)) ? $l15 : 0) : $l15, $l14);
namespace\__storeI6432(0 + 1298840, $l13);
namespace\__storeI64($l8 + 3368, 0);
namespace\__storeI64($l8 + 3376, 0);
namespace\__storeI64($l8 + 3392, -4616189618054758400);
namespace\__storeI64($l8 + 3384, -4616189618054758400);
$t79 = namespace\__loadI32($l8 + 6760);
$l13 = (namespace\__loadI64($l8 + 6768));
F332::run($l5, ($l8 + 3504) & 0xFFFFFFFF, ($l8 + 3632) & 0xFFFFFFFF, ($l8 + 5632) & 0xFFFFFFFF, ($l8 + 5384) & 0xFFFFFFFF, $l21, $l2, (($l13 === 0)) ? 1299072 : $t79, $l13, ($l8 + 3368) & 0xFFFFFFFF);
$t81 = namespace\__loadI32($l8 + 6712);
$t82 = namespace\__loadI64($l8 + 6720);
$t83 = namespace\__loadI64($l8 + 6728);
F333::run($t81, $t82, $t83);
namespace\__zero24($l21);
$l13 = (namespace\__loadI64($l5 + 8));
$l14 = (\is_int($v64 = $l13 - $l22) ? $v64 : namespace\__sub64($l13, $l22));
$l13 = ((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l10 = namespace\__mul32((($l22 & 0xFFFFFFFF)), 624);
$l4 = ($l8 + 88) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B307; }
$l21 = (namespace\__loadI32($l5));
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 26))) { goto B313; }
$l2 = (namespace\__loadI32((($l6 + 8) & 0xFFFFFFFF)));
$l20 = ($l2 + $l1) & 0xFFFFFFFF;
if ((($l20 < $l2))) { goto B312; }
namespace\__storeI64($l4 + 24, (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 16, (namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 8, (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l4, (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF))));
if ((((namespace\__loadI64($l5 + 16)) !== 0))) { goto B333; }
$l14 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l8 + 1616, 0, $l14, $l21);
F334::run(($l8 + 1616) & 0xFFFFFFFF, $l14, $l14, 3370248105);
$l21 = (namespace\__loadI32($l8 + 1616));
$l14 = (namespace\__loadI64($l8 + 1624));
namespace\__store24($l5, (namespace\__loadI64($l8 + 1632)), $l14, $l21);
B333:
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
F335::run($l6);
namespace\__storeI32((($l6 + 8) & 0xFFFFFFFF), $l20);
namespace\__storeI328($l6, 26);
namespace\__copy($__bloodpdfEngineM, ($l6 + 12) & 0xFFFFFFFF, ($l8 + 84) & 0xFFFFFFFF, 36);
B313:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 624) & 0xFFFFFFFF;
continue 1;
B312:
break;
}
namespace\f45(1685124052, 139);
namespace\__trap();
B307:
$t101 = namespace\__loadI328U($l8 + 7296);
$t102 = namespace\__loadI328U($l8 + 7297);
F336::run($t101, $t102, $l7);
namespace\__storeI64($l8 + 72, (namespace\__loadI64($l8 + 6992)));
namespace\__storeI64($l8 + 64, (namespace\__loadI64($l8 + 6984)));
namespace\__storeI64($l8 + 56, (namespace\__loadI64($l8 + 6976)));
namespace\__storeI64($l8 + 6976, 0);
namespace\__storeI64($l8 + 6984, 0);
namespace\__storeI64($l8 + 6992, 0);
F337::run($l7, ($l8 + 56) & 0xFFFFFFFF);
$l10 = ($l8 + 6320) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l10, 96);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 96);
F338::run($l3);
namespace\__copy($__bloodpdfEngineM, $l3, ($l8 + 1616) & 0xFFFFFFFF, 96);
$l10 = ((($l8 + 3632) & 0xFFFFFFFF) + 1472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l10, 280);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 280);
F339::run($l9);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 1616) & 0xFFFFFFFF, 280);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, ($l8 + 3632) & 0xFFFFFFFF, 1472);
namespace\__fill($__bloodpdfEngineM, ($l8 + 3632) & 0xFFFFFFFF, 0, 1472);
F340::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 1616) & 0xFFFFFFFF, 1472);
$l13 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l14 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l19 + 8, 0);
$l15 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l19 + 16, 0);
namespace\__storeI64($l8 + 32, $l13);
namespace\__storeI64($l8 + 40, $l14);
namespace\__storeI64($l8 + 48, $l15);
$t109 = namespace\__loadI32($l0 + 2000);
$t110 = namespace\__loadI64($l0 + 2008);
$t111 = namespace\__loadI64($l0 + 2016);
F316::run($t109, $t110, $t111);
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l8 + 48)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l8 + 40)));
namespace\__storeI64($l18, (namespace\__loadI64($l8 + 32)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l17, 128);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 128);
F318::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 1616) & 0xFFFFFFFF, 128);
F341::run(($l8 + 3632) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l8 + 7312) & 0xFFFFFFFF;
return;
B68:
namespace\f45(1685124052, 39);
namespace\__trap();
B67:
namespace\f48(1685124052, 88);
namespace\__trap();
}
}
