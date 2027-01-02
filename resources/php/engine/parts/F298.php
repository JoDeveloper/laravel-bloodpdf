<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F298 {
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
$l8 = ($__bloodpdfEngineG0 - 10720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 5704) & 0xFFFFFFFF, 0, 5016);
$l9 = ($l0 + 2496) & 0xFFFFFFFF;
$l10 = (F506::run($l9));
F293::run(($l8 + 2648) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5144) & 0xFFFFFFFF, $l9, 280);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 2648) & 0xFFFFFFFF, 280);
F294::run(($l8 + 2648) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 152) & 0xFFFFFFFF, $l0, 2496);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 2648) & 0xFFFFFFFF, 2496);
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, $l3, 96);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 80);
namespace\__storeI64($l3 + 88, 4194304);
namespace\__storeI64($l3 + 80, 32);
$l11 = (namespace\__loadF64($l0 + 3048));
$l12 = (namespace\__loadF64($l0 + 3056));
F507::run(($l8 + 5704) & 0xFFFFFFFF, ($l8 + 5144) & 0xFFFFFFFF, ($l8 + 152) & 0xFFFFFFFF, ($l8 + 2648) & 0xFFFFFFFF, $l11, $l12);
$l13 = (namespace\__loadI64($l0 + 3024));
namespace\__storeI64($l0 + 3024, 0);
$l14 = (namespace\__loadI64($l0 + 3032));
namespace\__storeI64($l0 + 3032, 0);
$l15 = (namespace\__loadI64($l0 + 3040));
namespace\__storeI64($l0 + 3040, 0);
namespace\__storeI64($l8 + 10000, 0);
namespace\__storeI64($l8 + 10008, 0);
namespace\__storeF64($l8 + 10024, (\floor((namespace\__fdiv($l12, (0.75))))) * (0.75));
namespace\__storeF64($l8 + 10016, (\floor((namespace\__fdiv($l11, (0.75))))) * (0.75));
namespace\__storeI64($l8 + 128, $l13);
namespace\__storeI64($l8 + 136, $l14);
namespace\__storeI64($l8 + 144, $l15);
$t6 = namespace\__loadI32($l8 + 10104);
$t7 = namespace\__loadI64($l8 + 10112);
$t8 = namespace\__loadI64($l8 + 10120);
F364::run($t6, $t7, $t8);
namespace\__storeI64($l8 + 10120, (namespace\__loadI64($l8 + 144)));
$l14 = (namespace\__loadI64($l8 + 128));
namespace\__storeI64($l8 + 10104, $l14);
$l13 = (namespace\__loadI64($l8 + 136));
namespace\__storeI64($l8 + 10112, $l13);
$t12 = F331::run((($l13 === 0)) ? 1299584 : (($l14 & 0xFFFFFFFF)), $l13);
$l13 = (namespace\__loadI64($l0 + 3080));
$l14 = (\is_int($v64 = $t12 + $l13) ? $v64 : namespace\__add64($t12, $l13));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B68; }
namespace\__storeI64($l8 + 10560, $l14);
$l16 = ($l0 + 2776) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, $l16, 128);
namespace\__fill($__bloodpdfEngineM, $l16, 0, 128);
$l17 = ($l8 + 8928) & 0xFFFFFFFF;
F340::run($l17);
namespace\__copy($__bloodpdfEngineM, $l17, ($l8 + 2648) & 0xFFFFFFFF, 128);
F508::run(($l8 + 5592) & 0xFFFFFFFF, ($l8 + 5704) & 0xFFFFFFFF, $l2, $l10, $l11, $l12, 1245920, 0, 0.0);
F509::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 5704) & 0xFFFFFFFF, $l2, $l10, ($l8 + 5592) & 0xFFFFFFFF);
$l10 = ($l8 + 10032) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10048)) === 0))) { goto B85; }
namespace\f80((namespace\__loadI6432U($l8 + 10032)));
B85:
namespace\__zero24($l10);
$t18 = namespace\__loadI32($l8 + 10080);
$t19 = namespace\__loadI64($l8 + 10088);
$t20 = namespace\__loadI64($l8 + 10096);
F510::run($t18, $t19, $t20);
namespace\__zero24($l8 + 10080);
$t21 = namespace\__loadI32($l8 + 10152);
$t22 = namespace\__loadI64($l8 + 10160);
$t23 = namespace\__loadI64($l8 + 10168);
F511::run($t21, $t22, $t23);
namespace\__zero24($l8 + 10152);
$t24 = namespace\__loadI32($l8 + 10176);
$t25 = namespace\__loadI64($l8 + 10184);
$t26 = namespace\__loadI64($l8 + 10192);
F511::run($t24, $t25, $t26);
namespace\__zero24($l8 + 10176);
$l10 = ($l8 + 10200) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10216)) === 0))) { goto B117; }
namespace\f80((namespace\__loadI6432U($l8 + 10200)));
B117:
namespace\__zero24($l10);
$l10 = ($l8 + 10224) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10240)) === 0))) { goto B128; }
namespace\f80((namespace\__loadI6432U($l8 + 10224)));
B128:
namespace\__zero24($l10);
$t33 = namespace\__loadI32($l8 + 10248);
$t34 = namespace\__loadI64($l8 + 10256);
$t35 = namespace\__loadI64($l8 + 10264);
F512::run($t33, $t34, $t35);
namespace\__zero24($l8 + 10248);
$t36 = namespace\__loadI32($l8 + 10272);
$t37 = namespace\__loadI64($l8 + 10280);
$t38 = namespace\__loadI64($l8 + 10288);
F513::run($t36, $t37, $t38);
namespace\__zero24($l8 + 10272);
$l10 = ($l8 + 10296) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10312)) < 1))) { goto B153; }
namespace\f64($l10);
B153:
namespace\__zero24($l10);
$t41 = namespace\__loadI32($l8 + 10320);
$t42 = namespace\__loadI64($l8 + 10328);
$t43 = namespace\__loadI64($l8 + 10336);
F514::run($t41, $t42, $t43);
namespace\__zero24($l8 + 10320);
$l10 = ($l8 + 10344) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10360)) === 0))) { goto B170; }
namespace\f80((namespace\__loadI6432U($l8 + 10344)));
B170:
$l13 = 0;
namespace\__zero24($l10);
$t47 = namespace\__loadI32($l8 + 10392);
$t48 = namespace\__loadI64($l8 + 10400);
$t49 = namespace\__loadI64($l8 + 10408);
F482::run($t47, $t48, $t49);
namespace\__zero24($l8 + 10392);
$t50 = namespace\__loadI32($l8 + 10416);
$t51 = namespace\__loadI64($l8 + 10424);
$t52 = namespace\__loadI64($l8 + 10432);
F515::run($t50, $t51, $t52);
namespace\__zero24($l8 + 10416);
$l10 = ($l8 + 10440) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 10456)) === 0))) { goto B196; }
namespace\f80((namespace\__loadI6432U($l8 + 10440)));
B196:
$l18 = ($l0 + 3024) & 0xFFFFFFFF;
$l19 = ($l8 + 10104) & 0xFFFFFFFF;
namespace\__zero24($l10);
$t56 = namespace\__loadI32($l8 + 10464);
$t57 = namespace\__loadI64($l8 + 10472);
$t58 = namespace\__loadI64($l8 + 10480);
F433::run($t56, $t57, $t58);
namespace\__zero24($l8 + 10464);
$t59 = namespace\__loadI32($l8 + 10488);
$t60 = namespace\__loadI64($l8 + 10496);
$t61 = namespace\__loadI64($l8 + 10504);
F430::run($t59, $t60, $t61);
namespace\__zero24($l8 + 10488);
$t62 = namespace\__loadI32($l8 + 10512);
$t63 = namespace\__loadI64($l8 + 10520);
$t64 = namespace\__loadI64($l8 + 10528);
F516::run($t62, $t63, $t64);
namespace\__zero24($l8 + 10512);
$t65 = namespace\__loadI32($l8 + 10056);
$l14 = (namespace\__loadI64($l8 + 10064));
F517::run(($l8 + 5592) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $t65, $l14, $l4, $l6, 0);
$l20 = ($l8 + 10128) & 0xFFFFFFFF;
$l21 = ($l8 + 10056) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l8 + 10136));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l13))) { goto B238; }
$t69 = namespace\__loadI64($l8 + 10136);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B67; }
$t71 = namespace\__loadI32($l8 + 10128);
$t72 = namespace\__loadI32($l8 + 10056);
$l14 = (namespace\__loadI64($l8 + 10064));
F517::run(($t71 + $l10) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $t72, $l14, $l4, $l6, 0);
$l10 = ($l10 + 112) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B238:
$l22 = (namespace\__loadI64($l5 + 8));
namespace\f70(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, 3370248105);
$l13 = (namespace\__loadI64($l8 + 16));
$l10 = (namespace\__loadI32($l8 + 8));
namespace\__copy($__bloodpdfEngineM, $l10, ($l8 + 5592) & 0xFFFFFFFF, 112);
$l15 = (namespace\__loadI64($l8 + 10136));
$l6 = (namespace\__loadI32($l8 + 10128));
namespace\__storeI64($l20 + 8, 0);
$l14 = (namespace\__loadI64($l8 + 10144));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l20, 0);
namespace\__store24($l8 + 5568, $l13, 1, $l10);
$l13 = $l15;
$l10 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B279; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5456) & 0xFFFFFFFF, $l10, 112);
if ((($l14 !== 0))) { goto B285; }
F424::run(($l8 + 5456) & 0xFFFFFFFF);
B285:
$t82 = namespace\f69(($l8 + 5568) & 0xFFFFFFFF, 112, 3370248105);
namespace\__copy($__bloodpdfEngineM, $t82, ($l8 + 5456) & 0xFFFFFFFF, 112);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 112) & 0xFFFFFFFF;
continue 1;
}
B279:
$l13 = (namespace\__loadI64(0 + 1299352));
$l23 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)))) | ($l13 & -4294967296));
namespace\f150($l6, ($l6) ? ((($l14 === 0)) ? $l15 : 0) : $l15, $l14);
namespace\__storeI6432(0 + 1299352, $l13);
namespace\__storeI64($l8 + 5424, 0);
namespace\__storeI64($l8 + 5432, 0);
namespace\__storeI64($l8 + 5448, -4616189618054758400);
namespace\__storeI64($l8 + 5440, -4616189618054758400);
$t84 = namespace\__loadI32($l8 + 10104);
$l13 = (namespace\__loadI64($l8 + 10112));
F518::run($l5, ($l8 + 5568) & 0xFFFFFFFF, ($l8 + 6176) & 0xFFFFFFFF, ($l8 + 8728) & 0xFFFFFFFF, ($l8 + 8480) & 0xFFFFFFFF, $l21, $l2, (($l13 === 0)) ? 1299584 : $t84, $l13, ($l8 + 5424) & 0xFFFFFFFF);
$t86 = namespace\__loadI32($l8 + 10056);
$t87 = namespace\__loadI64($l8 + 10064);
$t88 = namespace\__loadI64($l8 + 10072);
F480::run($t86, $t87, $t88);
namespace\__zero24($l21);
$l13 = (namespace\__loadI64($l5 + 8));
$l14 = (\is_int($v64 = $l13 - $l22) ? $v64 : namespace\__sub64($l13, $l22));
$l13 = ((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l10 = namespace\__mul32((($l22 & 0xFFFFFFFF)), 624);
$l4 = ($l8 + 96) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B324; }
$l21 = (namespace\__loadI32($l5));
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 26))) { goto B330; }
$l2 = (namespace\__loadI32((($l6 + 8) & 0xFFFFFFFF)));
$l20 = ($l2 + $l1) & 0xFFFFFFFF;
if ((($l20 < $l2))) { goto B329; }
namespace\__storeI64($l4 + 24, (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 16, (namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 8, (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l4, (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF))));
if ((((namespace\__loadI64($l5 + 16)) !== 0))) { goto B350; }
$l14 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l8 + 2648, 0, $l14, $l21);
F519::run(($l8 + 2648) & 0xFFFFFFFF, $l14, $l14, 3370248105);
$l21 = (namespace\__loadI32($l8 + 2648));
$l14 = (namespace\__loadI64($l8 + 2656));
namespace\__store24($l5, (namespace\__loadI64($l8 + 2664)), $l14, $l21);
B350:
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
F520::run($l6);
namespace\__storeI32((($l6 + 8) & 0xFFFFFFFF), $l20);
namespace\__storeI328($l6, 26);
namespace\__copy($__bloodpdfEngineM, ($l6 + 12) & 0xFFFFFFFF, ($l8 + 92) & 0xFFFFFFFF, 36);
B330:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 624) & 0xFFFFFFFF;
continue 1;
B329:
break;
}
namespace\f45(1685124052, 139);
namespace\__trap();
B324:
$t106 = namespace\__loadI328U($l8 + 10700);
$t107 = namespace\__loadI328U($l8 + 10701);
F521::run($t106, $t107, $l7);
namespace\__storeI64($l8 + 80, (namespace\__loadI64($l8 + 10384)));
namespace\__storeI64($l8 + 72, (namespace\__loadI64($l8 + 10376)));
namespace\__storeI64($l8 + 64, (namespace\__loadI64($l8 + 10368)));
namespace\__storeI64($l8 + 10368, 0);
namespace\__storeI64($l8 + 10376, 0);
namespace\__storeI64($l8 + 10384, 0);
F324::run($l7, ($l8 + 64) & 0xFFFFFFFF);
$l10 = ($l8 + 9568) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, $l10, 96);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 96);
F522::run($l3);
namespace\__copy($__bloodpdfEngineM, $l3, ($l8 + 2648) & 0xFFFFFFFF, 96);
$l10 = ((($l8 + 5704) & 0xFFFFFFFF) + 2496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, $l10, 280);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 280);
F382::run($l9);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 2648) & 0xFFFFFFFF, 280);
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, ($l8 + 5704) & 0xFFFFFFFF, 2496);
namespace\__fill($__bloodpdfEngineM, ($l8 + 5704) & 0xFFFFFFFF, 0, 2496);
F383::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 2648) & 0xFFFFFFFF, 2496);
$l13 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l14 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l19 + 8, 0);
$l15 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l19 + 16, 0);
namespace\__storeI64($l8 + 40, $l13);
namespace\__storeI64($l8 + 48, $l14);
namespace\__storeI64($l8 + 56, $l15);
$t114 = namespace\__loadI32($l0 + 3024);
$t115 = namespace\__loadI64($l0 + 3032);
$t116 = namespace\__loadI64($l0 + 3040);
F364::run($t114, $t115, $t116);
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l8 + 56)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l8 + 48)));
namespace\__storeI64($l18, (namespace\__loadI64($l8 + 40)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 2648) & 0xFFFFFFFF, $l17, 128);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 128);
F340::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 2648) & 0xFFFFFFFF, 128);
F523::run(($l8 + 5704) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l8 + 10720) & 0xFFFFFFFF;
return;
B68:
namespace\f45(1685124052, 39);
namespace\__trap();
B67:
namespace\f48(1685124052, 88);
namespace\__trap();
}
}
