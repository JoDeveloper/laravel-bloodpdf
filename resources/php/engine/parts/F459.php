<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F459 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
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
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l3 = ($__bloodpdfEngineG0 - 76528) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 29864) & 0xFFFFFFFF, 0, 1824);
do {
$t0 = __loadI328U($l0 + 12906);
$l5 = $t0;
$t1 = ($l5 >= 3);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
do {
$t2 = $l5;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } else { break 2; }
} while (false);
$l6 = ($l0 + 10384) & 0xFFFFFFFF;
$l4 = ($l3 + 17864) & 0xFFFFFFFF;
$l7 = ($l3 + 60413) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F460::run(($l3 + 60392) & 0xFFFFFFFF, $l6, 1);
$t3 = __loadI328U($l3 + 60412);
$l8 = $t3;
$t4 = __loadI32($l3 + 60408);
$l9 = $t4;
$t5 = __loadI32($l3 + 60404);
$l10 = $t5;
$t6 = __loadI32($l3 + 60400);
$l11 = $t6;
$t7 = __loadI328U($l3 + 60392);
$l5 = $t7;
__copy($__bloodpdfEngineM, ($l3 + 17861) & 0xFFFFFFFF, $l7, 35);
$t8 = ($l5 !== 1);
if ($t8) { break 2; }
$t9 = __loadI64($l4 + 24);
__storeI64($l3 + 41272, $t9);
$t10 = __loadI64($l4 + 16);
__storeI64($l3 + 41264, $t10);
$t11 = __loadI64($l4 + 8);
__storeI64($l3 + 41256, $t11);
$t12 = __loadI64($l4);
__storeI64($l3 + 41248, $t12);
$t13 = (($l8 & 1) === 0);
if ($t13) { continue 1; }
F461::run($l0, $l11, $l10, $l9, ($l3 + 41248) & 0xFFFFFFFF, $l1, $l2);
continue 1;
}
} while (false);
$t14 = __loadI328U($l0 + 12905);
$t15 = $t14;
if ($t15) { break 3; }
F462::run(($l3 + 40976) & 0xFFFFFFFF, $l6);
F458::run(($l3 + 60392) & 0xFFFFFFFF);
$l4 = ($l0 + 11992) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 40696) & 0xFFFFFFFF, $l4, 280);
__copy($__bloodpdfEngineM, $l4, ($l3 + 60392) & 0xFFFFFFFF, 280);
$t16 = __loadI328U($l0 + 11704);
$l8 = $t16;
$t17 = __loadI328U($l0 + 12904);
$l10 = $t17;
__storeI64($l3 + 76096, 0);
$l5 = 0;
__fill($__bloodpdfEngineM, ($l3 + 70600) & 0xFFFFFFFF, 0, 1824);
__fill($__bloodpdfEngineM, ($l3 + 60392) & 0xFFFFFFFF, 0, 4416);
__fill($__bloodpdfEngineM, ($l3 + 58280) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, 0, 4416);
__fill($__bloodpdfEngineM, ($l3 + 51728) & 0xFFFFFFFF, 0, 176);
__storeI64($l3 + 76200, 0);
__storeI64($l3 + 76192, 0);
__storeI64($l3 + 76184, 0);
$l4 = ($l0 + 11048) & 0xFFFFFFFF;
do {
$t18 = __loadI328U($l3 + 40969);
$t19 = (((200 >> ($t18 & 31)) & 1) === 0);
if ($t19) { break 1; }
__storeI328($l3 + 40968, 1);
} while (false);
F463::run(($l3 + 76104) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 76184) & 0xFFFFFFFF);
$t20 = __loadI64($l3 + 41216);
$l12 = $t20;
__storeI64($l3 + 41216, 0);
$t21 = __loadI64($l3 + 41224);
$l13 = $t21;
__storeI64($l3 + 41224, 0);
$t22 = __loadI64($l3 + 41232);
$l14 = $t22;
__storeI64($l3 + 41232, 0);
__storeI64($l3 + 42312, $l14);
__storeI64($l3 + 42304, $l13);
__storeI64($l3 + 42296, $l12);
F464::run(($l3 + 75456) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, $l4);
$l9 = ($l3 + 75920) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 75336) & 0xFFFFFFFF, $l9, 120);
$t23 = __loadI64($l3 + 76096);
$l14 = $t23;
$t24 = __loadF64($l3 + 76088);
$l15 = $t24;
$t25 = __loadF64($l3 + 76080);
$l16 = $t25;
$t26 = __loadF64($l3 + 76072);
$l17 = $t26;
$t27 = __loadF64($l3 + 76064);
$l18 = $t27;
$t28 = __loadI64($l3 + 76056);
$l12 = $t28;
$t29 = __loadI64($l3 + 76048);
$l13 = $t29;
$t30 = __loadI32($l3 + 76044);
$l6 = $t30;
$t31 = __loadI32($l3 + 76040);
$l11 = $t31;
__fill($__bloodpdfEngineM, $l9, 0, 184);
__copy($__bloodpdfEngineM, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 75336) & 0xFFFFFFFF, 120);
__fill($__bloodpdfEngineM, ($l3 + 75336) & 0xFFFFFFFF, 0, 120);
do {
$t32 = (($l8 & 255) === 0);
if ($t32) { break 1; }
$t33 = __loadI64($l3 + 75272);
$t34 = __loadI328U($l3 + 75918);
$l5 = ((int)(($t33 === 0))) & ($t34 ^ 1);
} while (false);
do {
$t35 = __loadI64($l3 + 40784);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F61::run(($l3 + 40768) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 40772, 0);
__storeI32($l3 + 40768, 309776);
__storeI64($l3 + 40780, 0);
__storeI32($l3 + 40788, 0);
F465::run(($l3 + 40696) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, $l1, $l10, ($l3 + 76184) & 0xFFFFFFFF);
$t37 = __loadI328U($l3 + 76176);
$l8 = $t37;
$l9 = (int)(($l8 !== 0));
F466::run($l1, $l9);
__storeI328($l1 + 96, $l9);
F467::run($l1, 236 >> ($l8 & 31));
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 75456) & 0xFFFFFFFF, 464);
__fill($__bloodpdfEngineM, ($l3 + 75456) & 0xFFFFFFFF, 0, 464);
F468::run(($l3 + 72424) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, $l18, $l17, ($l3 + 42296) & 0xFFFFFFFF);
F469::run(($l3 + 72424) & 0xFFFFFFFF, ($l3 + 40976) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 72424) & 0xFFFFFFFF, 2792);
F470::run(($l3 + 70600) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 69240) & 0xFFFFFFFF, ($l3 + 70600) & 0xFFFFFFFF, 1360);
__fill($__bloodpdfEngineM, ($l3 + 70600) & 0xFFFFFFFF, 0, 1360);
$l8 = ((($l3 + 70600) & 0xFFFFFFFF) + 1360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 68776) & 0xFFFFFFFF, $l8, 464);
__fill($__bloodpdfEngineM, $l8, 0, 464);
$t38 = __loadI32($l3 + 75216);
$t39 = __loadI64($l3 + 75224);
$t40 = __loadI64($l3 + 75232);
F471::run($t38, $t39, $t40);
__storeI64($l3 + 75232, 0);
__storeI64($l3 + 75224, 0);
__storeI64($l3 + 75216, 0);
do {
do {
$t41 = ($l5 === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 49832) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, 120);
F472::run(($l3 + 49832) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l3 + 75336) & 0xFFFFFFFF, 0, 120);
__copy($__bloodpdfEngineM, ($l3 + 49367) & 0xFFFFFFFF, ($l3 + 68776) & 0xFFFFFFFF, 464);
do {
$t42 = __loadI328U($l4);
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
F473::run($l4);
} while (false);
__storeI328($l0 + 11048, 1);
__copy($__bloodpdfEngineM, ($l0 + 11049) & 0xFFFFFFFF, ($l3 + 49360) & 0xFFFFFFFF, 471);
__copy($__bloodpdfEngineM, ($l0 + 11520) & 0xFFFFFFFF, ($l3 + 49832) & 0xFFFFFFFF, 120);
__storeI64($l0 + 11696, $l14);
__storeF64($l0 + 11688, $l15);
__storeF64($l0 + 11680, $l16);
__storeF64($l0 + 11672, $l17);
__storeF64($l0 + 11664, $l18);
__storeI64($l0 + 11656, $l12);
__storeI64($l0 + 11648, $l13);
__storeI32($l0 + 11644, $l6);
__storeI32($l0 + 11640, $l11);
break 2;
} while (false);
F474::run(($l3 + 68776) & 0xFFFFFFFF);
F69::run($l11, $l13, $l12);
} while (false);
F475::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 40976) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 144);
__storeI64($l3 + 68584, 0);
__storeI64($l3 + 68592, 0);
__storeI64($l3 + 68600, 0);
__storeI64($l3 + 68612, 0);
__storeI32($l3 + 68608, 309776);
__storeI64($l3 + 68620, 0);
__storeI32($l3 + 68628, 0);
do {
$t44 = __loadI328U($l3 + 40968);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
F476::run(($l3 + 42296) & 0xFFFFFFFF);
F477::run(($l3 + 68584) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 68584) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 48);
$t46 = __loadI32($l3 + 70576);
$t47 = __loadI64($l3 + 70584);
$l12 = $t47;
F478::run(($l3 + 68584) & 0xFFFFFFFF, ($l3 + 40976) & 0xFFFFFFFF, 0, ($l3 + 69240) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t46, $l12);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 68456) & 0xFFFFFFFF, 0, 128);
$t48 = __loadI32($l3 + 69496);
$t49 = __loadI64($l3 + 69504);
$t50 = F479::run($t48, $t49);
$l11 = $t50;
__storeI328($l3 + 66808, 0);
__storeI328($l3 + 68176, 0);
__storeI328($l3 + 66696, 0);
__storeI328($l3 + 66568, 0);
do {
$t51 = (($l11 & 1) === 0);
if ($t51) { break 1; }
$l4 = ((($l3 + 47344) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = ((($l3 + 47472) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ((($l3 + 47584) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l3 + 48952) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 66296) & 0xFFFFFFFF, ($l3 + 40976) & 0xFFFFFFFF, 272);
F480::run(($l3 + 66296) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 64936) & 0xFFFFFFFF, ($l3 + 69240) & 0xFFFFFFFF, 1360);
F481::run(($l3 + 64936) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 64832) & 0xFFFFFFFF, $l1, 104);
F482::run(($l3 + 64832) & 0xFFFFFFFF);
__storeI64($l3 + 64824, 0);
__storeI64($l3 + 64816, 0);
__storeI64($l3 + 64808, 0);
__fill($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, 0, 128);
F483::run(($l3 + 60392) & 0xFFFFFFFF, ($l3 + 66296) & 0xFFFFFFFF, ($l3 + 64936) & 0xFFFFFFFF, ($l3 + 64832) & 0xFFFFFFFF, $l2, $l16, $l15, $l18, $l17, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF);
$t52 = __loadI32($l3 + 64736);
$t53 = __loadI64($l3 + 64744);
$t54 = __loadI64($l3 + 64752);
F69::run($t52, $t53, $t54);
__storeI64($l3 + 64752, 0);
__storeI64($l3 + 64744, 0);
__storeI64($l3 + 64736, 0);
do {
$t55 = __loadI328U($l3 + 60392);
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
F343::run(($l3 + 60392) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 60392) & 0xFFFFFFFF, 0, 1888);
F484::run(($l3 + 51088) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF);
F485::run(($l3 + 58456) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 51088) & 0xFFFFFFFF, ($l3 + 64832) & 0xFFFFFFFF, $l2, ($l3 + 64808) & 0xFFFFFFFF);
F486::run(($l3 + 51088) & 0xFFFFFFFF);
$t57 = __loadI32($l3 + 64808);
$t58 = __loadI64($l3 + 64816);
$t59 = __loadI64($l3 + 64824);
F69::run($t57, $t58, $t59);
$l6 = ($l3 + 64560) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 41880) & 0xFFFFFFFF, $l6, 104);
__fill($__bloodpdfEngineM, $l6, 0, 104);
$t60 = __loadI32($l3 + 64664);
$l6 = $t60;
$t61 = __loadI64($l3 + 64672);
$l12 = $t61;
$l7 = ($l3 + 63824) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, $l7, 312);
__fill($__bloodpdfEngineM, $l7, 0, 312);
$l7 = ($l3 + 64384) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 49952) & 0xFFFFFFFF, $l7, 176);
__fill($__bloodpdfEngineM, $l7, 0, 176);
$l7 = ($l3 + 64136) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 50520) & 0xFFFFFFFF, $l7, 248);
__fill($__bloodpdfEngineM, $l7, 0, 248);
$t62 = __loadI64($l3 + 64688);
$l13 = $t62;
__storeI64($l3 + 64688, 0);
$t63 = __loadI64($l3 + 64696);
$l14 = $t63;
__storeI64($l3 + 64696, 0);
$t64 = __loadI64($l3 + 64704);
$l19 = $t64;
__storeI64($l3 + 64704, 0);
__storeI64($l3 + 41472, $l19);
__storeI64($l3 + 41464, $l14);
__storeI64($l3 + 41456, $l13);
$t65 = __loadI32($l3 + 64712);
$l7 = $t65;
$t66 = __loadI64($l3 + 64720);
$l13 = $t66;
$l20 = ($l3 + 63192) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 51904) & 0xFFFFFFFF, $l20, 632);
__fill($__bloodpdfEngineM, $l20, 0, 632);
$t67 = __loadI64($l3 + 64760);
$l14 = $t67;
__storeI64($l3 + 64760, 0);
$t68 = __loadI64($l3 + 64768);
$l19 = $t68;
__storeI64($l3 + 64768, 0);
$t69 = __loadI64($l3 + 64776);
$l21 = $t69;
__storeI64($l3 + 64776, 0);
__storeI64($l3 + 41720, $l21);
__storeI64($l3 + 41712, $l19);
__storeI64($l3 + 41704, $l14);
$t70 = __loadI64($l3 + 64784);
$l14 = $t70;
__storeI64($l3 + 64784, 0);
$t71 = __loadI64($l3 + 64792);
$l19 = $t71;
__storeI64($l3 + 64792, 0);
$t72 = __loadI64($l3 + 64800);
$l21 = $t72;
__storeI64($l3 + 64800, 0);
__storeI64($l3 + 41296, $l21);
__storeI64($l3 + 41288, $l19);
__storeI64($l3 + 41280, $l14);
$l20 = ((($l3 + 60392) & 0xFFFFFFFF) + 1888) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, $l20, 912);
__fill($__bloodpdfEngineM, $l20, 0, 912);
F368::run(($l3 + 58280) & 0xFFFFFFFF, ($l3 + 41880) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l6, $l12, ($l3 + 46712) & 0xFFFFFFFF, ($l3 + 49952) & 0xFFFFFFFF, ($l3 + 50520) & 0xFFFFFFFF, ($l3 + 41456) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 64832) & 0xFFFFFFFF, (($l13 === 0)) ? 437376 : $l7, $l13, ($l3 + 58456) & 0xFFFFFFFF, ($l3 + 51904) & 0xFFFFFFFF, ($l3 + 41704) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF);
F487::run(($l3 + 58456) & 0xFFFFFFFF);
$t73 = __loadI64($l3 + 64680);
F142::run($l6, $l12, $t73);
__storeI64($l3 + 64680, 0);
__storeI64($l3 + 64672, 0);
__storeI64($l3 + 64664, 0);
$t74 = __loadI64($l3 + 64728);
F439::run($l7, $l13, $t74);
__storeI64($l3 + 64728, 0);
__storeI64($l3 + 64720, 0);
__storeI64($l3 + 64712, 0);
F488::run(($l3 + 64832) & 0xFFFFFFFF);
$t75 = __loadI32($l3 + 58408);
$t76 = __loadI64($l3 + 58416);
$t77 = __loadI64($l3 + 58424);
F489::run($t75, $t76, $t77);
__storeI64($l3 + 58424, 0);
__storeI64($l3 + 58416, 0);
__storeI64($l3 + 58408, 0);
$t78 = __loadI32($l3 + 58432);
$t79 = __loadI64($l3 + 58440);
$t80 = __loadI64($l3 + 58448);
F490::run($t78, $t79, $t80);
__storeI64($l3 + 58448, 0);
__storeI64($l3 + 58440, 0);
__storeI64($l3 + 58432, 0);
__copy($__bloodpdfEngineM, ($l3 + 49232) & 0xFFFFFFFF, ($l3 + 58280) & 0xFFFFFFFF, 128);
__fill($__bloodpdfEngineM, ($l3 + 58280) & 0xFFFFFFFF, 0, 128);
F440::run(($l3 + 68456) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 68456) & 0xFFFFFFFF, ($l3 + 49232) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, $l9, ($l3 + 40976) & 0xFFFFFFFF, 272);
F480::run($l9);
__storeI328($l3 + 48952, 1);
__copy($__bloodpdfEngineM, ($l3 + 68176) & 0xFFFFFFFF, ($l3 + 48952) & 0xFFFFFFFF, 280);
__copy($__bloodpdfEngineM, $l8, ($l3 + 69240) & 0xFFFFFFFF, 1360);
F481::run($l8);
__storeI328($l3 + 47584, 1);
__copy($__bloodpdfEngineM, ($l3 + 66808) & 0xFFFFFFFF, ($l3 + 47584) & 0xFFFFFFFF, 1368);
__copy($__bloodpdfEngineM, $l5, $l1, 104);
F482::run($l5);
__storeI328($l3 + 47472, 1);
__copy($__bloodpdfEngineM, ($l3 + 66696) & 0xFFFFFFFF, ($l3 + 47472) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, $l4, ($l3 + 75216) & 0xFFFFFFFF, 120);
F472::run($l4);
__storeI328($l3 + 47344, 1);
__copy($__bloodpdfEngineM, ($l3 + 66568) & 0xFFFFFFFF, ($l3 + 47344) & 0xFFFFFFFF, 128);
} while (false);
$t81 = __loadI64($l3 + 76192);
$l19 = $t81;
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 40976) & 0xFFFFFFFF, 272);
__copy($__bloodpdfEngineM, ($l3 + 51904) & 0xFFFFFFFF, ($l3 + 68456) & 0xFFFFFFFF, 128);
F441::run(($l3 + 51904) & 0xFFFFFFFF);
F483::run(($l3 + 53864) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 69240) & 0xFFFFFFFF, $l1, $l2, $l16, $l15, $l18, $l17, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 51904) & 0xFFFFFFFF);
$t82 = __loadI32($l3 + 58208);
$l8 = $t82;
__storeI64($l3 + 58208, 0);
$t83 = __loadI64($l3 + 58216);
$l14 = $t83;
__storeI64($l3 + 58216, 0);
$t84 = __loadI64($l3 + 58224);
$l21 = $t84;
__storeI64($l3 + 58224, 0);
$l9 = __mul32((($l19 & 0xFFFFFFFF)), 24);
$l6 = ($l3 + 58208) & 0xFFFFFFFF;
$l4 = 0;
$t85 = __loadI64($l3 + 76200);
$l22 = $t85;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l19, $l12);
$t86 = ($l14 === $l12);
if ($t86) { break 2; }
$l5 = ($l8 + $l4) & 0xFFFFFFFF;
$t87 = __loadI64($l5 + 16);
__storeI64($l3 + 53856, $t87);
$t88 = __loadI64($l5 + 8);
__storeI64($l3 + 53848, $t88);
$t89 = __loadI64($l5);
__storeI64($l3 + 53840, $t89);
do {
$t90 = ($l21 !== 0);
if ($t90) { break 1; }
do {
$t91 = __loadI64($l3 + 53856);
$l23 = $t91;
$t92 = ($l23 > 0);
if ($t92) { break 1; }
$t93 = ($l23 !== -5764607523034234880);
if ($t93) { break 2; }
} while (false);
F179::run(($l3 + 53840) & 0xFFFFFFFF);
} while (false);
$t94 = __loadI32($l3 + 76184);
$l5 = $t94;
do {
$t95 = __ltu64($l13, $l22);
if ($t95) { break 1; }
F68::run(($l3 + 224) & 0xFFFFFFFF, $l5, $l13, $l22, 24, 847980841);
__storeI64($l3 + 76184, 0);
$t96 = __loadI32($l3 + 224);
$l5 = $t96;
__storeI32($l3 + 76184, $l5);
$t97 = __loadI64($l3 + 232);
$l22 = $t97;
} while (false);
$l5 = ((($l5 + $l9) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t98 = __loadI64($l3 + 53856);
__storeI64($l5 + 16, $t98);
$t99 = __loadI64($l3 + 53848);
__storeI64($l5 + 8, $t99);
$t100 = __loadI64($l3 + 53840);
__storeI64($l5, $t100);
$l12 = __add64($l12, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t101 = __loadI64(0 + 437080);
$l12 = $t101;
$l23 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l23 === 4294967295)) ? 4294967295 : (__add64($l23, 1))) | ($l12 & -4294967296));
__storeI64($l3 + 76200, $l22);
__storeI64($l3 + 76192, $l13);
F69::run($l8, ($l8) ? ((($l21 === 0)) ? $l14 : 0) : $l14, $l21);
__storeI6432(0 + 437080, $l12);
$l8 = ($l3 + 58184) & 0xFFFFFFFF;
F491::run(($l3 + 75216) & 0xFFFFFFFF, $l8, $l2, ($l3 + 76184) & 0xFFFFFFFF);
F484::run(($l3 + 50520) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF);
F485::run(($l3 + 51904) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 50520) & 0xFFFFFFFF, $l1, $l2, ($l3 + 76184) & 0xFFFFFFFF);
F486::run(($l3 + 50520) & 0xFFFFFFFF);
$t102 = __loadI328U($l3 + 40973);
$l7 = $t102;
$l20 = ($l3 + 58032) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 41704) & 0xFFFFFFFF, $l20, 104);
__fill($__bloodpdfEngineM, $l20, 0, 104);
$t103 = __loadI32($l3 + 58136);
$l4 = $t103;
$t104 = __loadI64($l3 + 58144);
$l12 = $t104;
$l24 = ($l3 + 57296) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 49952) & 0xFFFFFFFF, $l24, 312);
__fill($__bloodpdfEngineM, $l24, 0, 312);
$l25 = ($l3 + 57856) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 41456) & 0xFFFFFFFF, $l25, 176);
__fill($__bloodpdfEngineM, $l25, 0, 176);
$l26 = ($l3 + 57608) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 41880) & 0xFFFFFFFF, $l26, 248);
__fill($__bloodpdfEngineM, $l26, 0, 248);
$t105 = __loadI64($l3 + 58160);
$l13 = $t105;
__storeI64($l3 + 58160, 0);
$t106 = __loadI64($l3 + 58168);
$l14 = $t106;
__storeI64($l3 + 58168, 0);
$t107 = __loadI64($l3 + 58176);
$l21 = $t107;
__storeI64($l3 + 58176, 0);
__storeI64($l3 + 41296, $l21);
__storeI64($l3 + 41288, $l14);
__storeI64($l3 + 41280, $l13);
$t108 = __loadI32($l3 + 58184);
$l5 = $t108;
$t109 = __loadI64($l3 + 58192);
$l13 = $t109;
$l27 = ($l3 + 56664) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, $l27, 632);
__fill($__bloodpdfEngineM, $l27, 0, 632);
$t110 = __loadI64($l3 + 58232);
$l14 = $t110;
__storeI64($l3 + 58232, 0);
$t111 = __loadI64($l3 + 58240);
$l21 = $t111;
__storeI64($l3 + 58240, 0);
$t112 = __loadI64($l3 + 58248);
$l22 = $t112;
__storeI64($l3 + 58248, 0);
__storeI64($l3 + 42208, $l22);
__storeI64($l3 + 42200, $l21);
__storeI64($l3 + 42192, $l14);
$t113 = __loadI64($l3 + 58256);
$l14 = $t113;
__storeI64($l3 + 58256, 0);
$t114 = __loadI64($l3 + 58264);
$l21 = $t114;
__storeI64($l3 + 58264, 0);
$t115 = __loadI64($l3 + 58272);
$l22 = $t115;
__storeI64($l3 + 58272, 0);
__storeI64($l3 + 76496, $l22);
__storeI64($l3 + 76488, $l21);
__storeI64($l3 + 76480, $l14);
$l28 = ($l3 + 55752) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, $l28, 912);
__fill($__bloodpdfEngineM, $l28, 0, 912);
F368::run(($l3 + 51728) & 0xFFFFFFFF, ($l3 + 41704) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l4, $l12, ($l3 + 49952) & 0xFFFFFFFF, ($l3 + 41456) & 0xFFFFFFFF, ($l3 + 41880) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, $l1, (($l13 === 0)) ? 437376 : $l5, $l13, ($l3 + 51904) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF, ($l3 + 42192) & 0xFFFFFFFF, ($l3 + 76480) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF);
$l9 = ($l3 + 58136) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t116 = (($l11 & 1) === 0);
if ($t116) { break 1; }
$t117 = __loadI64($l3 + 68464);
$t118 = __loadI64($l3 + 51736);
$t119 = ($t117 !== $t118);
if ($t119) { break 2; }
F402::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 68456) & 0xFFFFFFFF);
$l12 = -1;
$t120 = __loadI64($l3 + 42304);
$l14 = $t120;
$t121 = __loadI32($l3 + 42296);
$l11 = $t121;
$l4 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l12, 1);
$t122 = ($l14 === $l12);
if ($t122) { break 5; }
do {
$t123 = F492::run(($l3 + 51728) & 0xFFFFFFFF, $l4);
$l13 = $t123;
$t124 = (($l13 & 255) !== 1);
if ($t124) { break 1; }
$l5 = ($l4 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t125 = __loadI32($l5);
$t126 = ($t125 === (((__shru64($l13, 32)) & 0xFFFFFFFF)));
if ($t126) { continue 2; }
} while (false);
break;
}
$t127 = __loadI64($l3 + 42312);
F404::run($l11, $l14, $t127);
F440::run(($l3 + 68456) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t128 = __loadI328U($l3 + 66568);
$t129 = ($t128 !== 1);
if ($t129) { break 1; }
F444::run(($l3 + 66568) & 0xFFFFFFFF);
} while (false);
do {
$t130 = __loadI328U($l3 + 66696);
$t131 = ($t130 !== 1);
if ($t131) { break 1; }
F493::run(($l3 + 66696) & 0xFFFFFFFF);
} while (false);
do {
$t132 = __loadI328U($l3 + 66808);
$t133 = ($t132 !== 1);
if ($t133) { break 1; }
F494::run(($l3 + 66808) & 0xFFFFFFFF);
} while (false);
do {
$t134 = __loadI328U($l3 + 68176);
$t135 = ($t134 !== 1);
if ($t135) { break 1; }
F495::run(($l3 + 68176) & 0xFFFFFFFF);
} while (false);
F440::run(($l3 + 68456) & 0xFFFFFFFF);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 9;
} while (false);
F440::run(($l3 + 68456) & 0xFFFFFFFF);
} while (false);
$t136 = __loadI328U($l3 + 68176);
$t137 = ($t136 === 0);
if ($t137) { break 2; }
$l5 = ((($l3 + 68176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t138 = __loadI328U($l3 + 66808);
$t139 = ($t138 === 0);
if ($t139) { break 3; }
$l11 = ((($l3 + 66808) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t140 = __loadI328U($l3 + 66696);
$t141 = ($t140 === 0);
if ($t141) { break 4; }
$l4 = ((($l3 + 66696) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t142 = __loadI328U($l3 + 66568);
$t143 = ($t142 === 0);
if ($t143) { break 5; }
$l29 = ($l3 + 58256) & 0xFFFFFFFF;
$l30 = ($l3 + 58232) & 0xFFFFFFFF;
$l31 = ($l3 + 58160) & 0xFFFFFFFF;
F488::run($l1);
__copy($__bloodpdfEngineM, $l1, $l4, 104);
F394::run(($l3 + 75216) & 0xFFFFFFFF);
$l32 = ((($l3 + 66568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 75216) & 0xFFFFFFFF, $l32, 120);
F346::run(($l3 + 76184) & 0xFFFFFFFF, $l19);
__copy($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, ($l3 + 51728) & 0xFFFFFFFF, 128);
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 51728) & 0xFFFFFFFF, 0, 128);
F483::run(($l3 + 42296) & 0xFFFFFFFF, $l5, $l11, $l1, $l2, $l16, $l15, $l18, $l17, $l32, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF);
F497::run(($l3 + 53864) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 4416);
$t144 = __loadI64($l3 + 58216);
$l14 = $t144;
$t145 = __loadI32($l3 + 58208);
$l11 = $t145;
__storeI64($l6 + 8, 0);
$t146 = __loadI64($l3 + 58224);
$l19 = $t146;
__storeI64($l6 + 16, 0);
__storeI64($l6, 0);
$t147 = __loadI64($l3 + 76192);
$l22 = $t147;
$l6 = __mul32((($l22 & 0xFFFFFFFF)), 24);
$t148 = __loadI64($l3 + 76200);
$l21 = $t148;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l22, $l12);
$t149 = ($l14 === $l12);
if ($t149) { break 7; }
$l5 = ($l11 + $l4) & 0xFFFFFFFF;
$t150 = __loadI64($l5 + 16);
__storeI64($l3 + 51720, $t150);
$t151 = __loadI64($l5 + 8);
__storeI64($l3 + 51712, $t151);
$t152 = __loadI64($l5);
__storeI64($l3 + 51704, $t152);
do {
$t153 = ($l19 !== 0);
if ($t153) { break 1; }
do {
$t154 = __loadI64($l3 + 51720);
$l23 = $t154;
$t155 = ($l23 > 0);
if ($t155) { break 1; }
$t156 = ($l23 !== -5764607523034234880);
if ($t156) { break 2; }
} while (false);
F179::run(($l3 + 51704) & 0xFFFFFFFF);
} while (false);
$t157 = __loadI32($l3 + 76184);
$l5 = $t157;
do {
$t158 = __ltu64($l13, $l21);
if ($t158) { break 1; }
F68::run(($l3 + 208) & 0xFFFFFFFF, $l5, $l13, $l21, 24, 847980841);
__storeI64($l3 + 76184, 0);
$t159 = __loadI32($l3 + 208);
$l5 = $t159;
__storeI32($l3 + 76184, $l5);
$t160 = __loadI64($l3 + 216);
$l21 = $t160;
} while (false);
$l5 = ((($l5 + $l6) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t161 = __loadI64($l3 + 51720);
__storeI64($l5 + 16, $t161);
$t162 = __loadI64($l3 + 51712);
__storeI64($l5 + 8, $t162);
$t163 = __loadI64($l3 + 51704);
__storeI64($l5, $t163);
$l12 = __add64($l12, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t164 = __loadI64($l3 + 42312);
F404::run($l11, $l14, $t164);
F440::run(($l3 + 68456) & 0xFFFFFFFF);
do {
$t165 = __loadI328U($l3 + 66568);
$t166 = ($t165 !== 1);
if ($t166) { break 1; }
F444::run(($l3 + 66568) & 0xFFFFFFFF);
} while (false);
do {
$t167 = __loadI328U($l3 + 66696);
$t168 = ($t167 !== 1);
if ($t168) { break 1; }
F493::run(($l3 + 66696) & 0xFFFFFFFF);
} while (false);
do {
$t169 = __loadI328U($l3 + 66808);
$t170 = ($t169 !== 1);
if ($t170) { break 1; }
F494::run(($l3 + 66808) & 0xFFFFFFFF);
} while (false);
do {
$t171 = __loadI328U($l3 + 68176);
$t172 = ($t171 !== 1);
if ($t172) { break 1; }
F495::run(($l3 + 68176) & 0xFFFFFFFF);
} while (false);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t173 = __loadI328U($l3 + 66568);
$t174 = ($t173 !== 1);
if ($t174) { break 1; }
F444::run(($l3 + 66568) & 0xFFFFFFFF);
} while (false);
do {
$t175 = __loadI328U($l3 + 66696);
$t176 = ($t175 !== 1);
if ($t176) { break 1; }
F493::run(($l3 + 66696) & 0xFFFFFFFF);
} while (false);
do {
$t177 = __loadI328U($l3 + 66808);
$t178 = ($t177 !== 1);
if ($t178) { break 1; }
F494::run(($l3 + 66808) & 0xFFFFFFFF);
} while (false);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 5;
} while (false);
F450::run($l5);
do {
$t179 = __loadI328U($l3 + 66568);
$t180 = ($t179 !== 1);
if ($t180) { break 1; }
F444::run(($l3 + 66568) & 0xFFFFFFFF);
} while (false);
do {
$t181 = __loadI328U($l3 + 66696);
$t182 = ($t181 !== 1);
if ($t182) { break 1; }
F493::run(($l3 + 66696) & 0xFFFFFFFF);
} while (false);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 4;
} while (false);
F498::run($l11);
F450::run($l5);
do {
$t183 = __loadI328U($l3 + 66568);
$t184 = ($t183 !== 1);
if ($t184) { break 1; }
F444::run(($l3 + 66568) & 0xFFFFFFFF);
} while (false);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 3;
} while (false);
F488::run($l4);
F498::run($l11);
F450::run($l5);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
break 2;
} while (false);
$t185 = __loadI64(0 + 437080);
$l12 = $t185;
$l22 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l22 === 4294967295)) ? 4294967295 : (__add64($l22, 1))) | ($l12 & -4294967296));
__storeI64($l3 + 76200, $l21);
__storeI64($l3 + 76192, $l13);
F69::run($l11, ($l11) ? ((($l19 === 0)) ? $l14 : 0) : $l14, $l19);
__storeI6432(0 + 437080, $l12);
F491::run(($l3 + 75216) & 0xFFFFFFFF, $l8, $l2, ($l3 + 76184) & 0xFFFFFFFF);
F484::run(($l3 + 49952) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF);
F485::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 49952) & 0xFFFFFFFF, $l1, $l2, ($l3 + 76184) & 0xFFFFFFFF);
F486::run(($l3 + 49952) & 0xFFFFFFFF);
F487::run(($l3 + 51904) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 51904) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 1936);
__copy($__bloodpdfEngineM, ($l3 + 42192) & 0xFFFFFFFF, $l20, 104);
__fill($__bloodpdfEngineM, $l20, 0, 104);
$t186 = __loadI32($l3 + 58136);
$l4 = $t186;
$t187 = __loadI64($l3 + 58144);
$l12 = $t187;
__copy($__bloodpdfEngineM, ($l3 + 41880) & 0xFFFFFFFF, $l24, 312);
__fill($__bloodpdfEngineM, $l24, 0, 312);
__copy($__bloodpdfEngineM, ($l3 + 41704) & 0xFFFFFFFF, $l25, 176);
__fill($__bloodpdfEngineM, $l25, 0, 176);
__copy($__bloodpdfEngineM, ($l3 + 41456) & 0xFFFFFFFF, $l26, 248);
__fill($__bloodpdfEngineM, $l26, 0, 248);
$t188 = __loadI64($l31);
$l13 = $t188;
__storeI64($l31, 0);
$t189 = __loadI64($l31 + 8);
$l14 = $t189;
__storeI64($l31 + 8, 0);
$t190 = __loadI64($l31 + 16);
$l19 = $t190;
__storeI64($l31 + 16, 0);
__storeI64($l3 + 76496, $l19);
__storeI64($l3 + 76488, $l14);
__storeI64($l3 + 76480, $l13);
$t191 = __loadI32($l3 + 58184);
$l5 = $t191;
$t192 = __loadI64($l3 + 58192);
$l13 = $t192;
__copy($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, $l27, 632);
__fill($__bloodpdfEngineM, $l27, 0, 632);
$t193 = __loadI64($l30);
$l14 = $t193;
__storeI64($l30, 0);
$t194 = __loadI64($l30 + 8);
$l19 = $t194;
__storeI64($l30 + 8, 0);
$t195 = __loadI64($l30 + 16);
$l21 = $t195;
__storeI64($l30 + 16, 0);
__storeI64($l3 + 76472, $l21);
__storeI64($l3 + 76464, $l19);
__storeI64($l3 + 76456, $l14);
$t196 = __loadI64($l29);
$l14 = $t196;
__storeI64($l29, 0);
$t197 = __loadI64($l29 + 8);
$l19 = $t197;
__storeI64($l29 + 8, 0);
$t198 = __loadI64($l29 + 16);
$l21 = $t198;
__storeI64($l29 + 16, 0);
__storeI64($l3 + 76448, $l21);
__storeI64($l3 + 76440, $l19);
__storeI64($l3 + 76432, $l14);
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, $l28, 912);
__fill($__bloodpdfEngineM, $l28, 0, 912);
F368::run(($l3 + 41280) & 0xFFFFFFFF, ($l3 + 42192) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l4, $l12, ($l3 + 41880) & 0xFFFFFFFF, ($l3 + 41704) & 0xFFFFFFFF, ($l3 + 41456) & 0xFFFFFFFF, ($l3 + 76480) & 0xFFFFFFFF, ($l3 + 75216) & 0xFFFFFFFF, ($l3 + 40696) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, $l1, (($l13 === 0)) ? 437376 : $l5, $l13, ($l3 + 51904) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76456) & 0xFFFFFFFF, ($l3 + 76432) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF);
F496::run(($l3 + 40696) & 0xFFFFFFFF);
F499::run(($l3 + 51728) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 51728) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF, 176);
} while (false);
F500::run(($l3 + 51904) & 0xFFFFFFFF, $l8);
F487::run(($l3 + 51904) & 0xFFFFFFFF);
$t199 = __loadI32($l3 + 58136);
$t200 = __loadI64($l3 + 58144);
$t201 = __loadI64($l3 + 58152);
F142::run($t199, $t200, $t201);
F142::run(0, 0, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
do {
$t202 = __loadI328U($l3 + 53864);
$t203 = ($t202 !== 1);
if ($t203) { break 1; }
F343::run(($l3 + 53864) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, 0, 1888);
$t204 = __loadI32($l3 + 75240);
$t205 = __loadI64($l3 + 75248);
$t206 = __loadI64($l3 + 75256);
F501::run($t204, $t205, $t206);
__storeI64($l3 + 75256, 0);
__storeI64($l3 + 75248, 0);
__storeI64($l3 + 75240, 0);
F394::run(($l3 + 75216) & 0xFFFFFFFF);
$t207 = __loadI64($l3 + 51864);
$l19 = $t207;
$t208 = __loadI328U($l3 + 76176);
$l4 = $t208;
F502::run(($l3 + 51680) & 0xFFFFFFFF, $l1, (int)(($l4 === 0)));
F503::run($l1, $l4, ($l3 + 76184) & 0xFFFFFFFF);
F504::run(($l3 + 68584) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, ($l3 + 76104) & 0xFFFFFFFF, ($l3 + 76184) & 0xFFFFFFFF);
F505::run($l1, ($l3 + 76184) & 0xFFFFFFFF);
$l4 = ($l3 + 51856) & 0xFFFFFFFF;
do {
$t209 = (($l10 & 1) === 0);
if ($t209) { break 1; }
F506::run(($l3 + 42296) & 0xFFFFFFFF);
F488::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l3 + 42296) & 0xFFFFFFFF, 104);
} while (false);
$t210 = __loadI32($l3 + 51856);
$l6 = $t210;
__storeI64($l4, 0);
__storeI64($l4 + 8, 0);
$t211 = __loadI64($l3 + 51872);
$l21 = $t211;
__storeI64($l4 + 16, 0);
$t212 = __loadI64($l3 + 58192);
$l12 = $t212;
$t213 = __loadI32($l3 + 58184);
$l4 = $t213;
__storeI64($l8 + 8, 0);
$t214 = __loadI64($l3 + 58200);
$l13 = $t214;
__storeI64($l8 + 16, 0);
__storeI64($l8, 0);
$t215 = __loadI64($l3 + 51888);
$l23 = $t215;
__storeI64($l3 + 51888, 0);
$t216 = __loadI64($l3 + 51896);
$l33 = $t216;
__storeI64($l3 + 51896, 0);
$t217 = __loadI32($l3 + 51880);
$l24 = $t217;
__storeI64($l3 + 51880, 0);
$t218 = __loadI328U($l3 + 76176);
$l11 = $t218;
$l1 = 0;
__fill($__bloodpdfEngineM, ($l3 + 41704) & 0xFFFFFFFF, 0, 96);
$t219 = ($l19 === 0);
if ($t219) { break 4; }
F507::run(($l3 + 46712) & 0xFFFFFFFF, $l7);
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF, 504);
F508::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 68584) & 0xFFFFFFFF);
$l5 = ($l3 + 42408) & 0xFFFFFFFF;
F509::run($l5);
__copy($__bloodpdfEngineM, $l5, ($l3 + 76104) & 0xFFFFFFFF, 80);
$t220 = __loadI32($l3 + 51680);
$l9 = $t220;
$t221 = __loadI64($l3 + 51688);
$l34 = $t221;
F510::run(($l3 + 41704) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, (($l34 === 0)) ? 437376 : $l9, $l34, (($l12 === 0)) ? 437376 : $l4, $l12);
$t222 = __loadI32($l3 + 41704);
$l31 = $t222;
__storeI64($l3 + 41704, 0);
$t223 = __loadI64($l3 + 41712);
$l35 = $t223;
__storeI64($l3 + 41712, 0);
$t224 = __loadI64($l3 + 41720);
$l36 = $t224;
__storeI64($l3 + 41720, 0);
$t225 = __loadI32($l3 + 41728);
$l32 = $t225;
__storeI64($l3 + 41728, 0);
$t226 = __loadI64($l3 + 41736);
$l37 = $t226;
__storeI64($l3 + 41736, 0);
$t227 = __loadI64($l3 + 41744);
$l38 = $t227;
__storeI64($l3 + 41744, 0);
$t228 = __loadI64($l3 + 41768);
$l39 = $t228;
__storeI64($l3 + 41768, 0);
$t229 = __loadI64($l3 + 41760);
$l40 = $t229;
__storeI64($l3 + 41760, 0);
$t230 = __loadI32($l3 + 41752);
$l41 = $t230;
__storeI64($l3 + 41752, 0);
$t231 = __loadI32($l3 + 41776);
$l42 = $t231;
__storeI64($l3 + 41776, 0);
$t232 = __loadI64($l3 + 41784);
$l43 = $t232;
$t233 = __loadI64($l3 + 41792);
$l44 = $t233;
__storeI64($l3 + 41792, 0);
__storeI64($l3 + 41784, 0);
F439::run($l4, $l12, $l13);
F439::run(0, 0, 0);
$l4 = ($l6 + 156) & 0xFFFFFFFF;
$l12 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t234 = ($l12 === 0);
if ($t234) { break 2; }
$t235 = F511::run(($l3 + 42296) & 0xFFFFFFFF);
$l8 = $t235;
$t236 = __loadI32($l3 + 42664);
$l5 = $t236;
do {
$t237 = __loadI64($l3 + 42672);
$l13 = $t237;
$t238 = __loadI64($l3 + 42680);
$l14 = $t238;
$t239 = __ltu64($l13, $l14);
if ($t239) { break 1; }
F68::run(($l3 + 192) & 0xFFFFFFFF, $l5, $l13, $l14, 4, 3733375287);
__storeI64($l3 + 42664, 0);
$t240 = __loadI32($l3 + 192);
$l5 = $t240;
__storeI32($l3 + 42664, $l5);
$t241 = __loadI64($l3 + 200);
__storeI64($l3 + 42680, $t241);
} while (false);
__storeI32((($l5 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
__storeI64($l3 + 42672, __add64($l13, 1));
$t242 = __loadF64((($l4 + 4294967268) & 0xFFFFFFFF));
$l17 = $t242;
$t243 = __loadI32($l3 + 42688);
$l5 = $t243;
do {
$t244 = __loadI64($l3 + 42696);
$l13 = $t244;
$t245 = __loadI64($l3 + 42704);
$l14 = $t245;
$t246 = __ltu64($l13, $l14);
if ($t246) { break 1; }
F68::run(($l3 + 176) & 0xFFFFFFFF, $l5, $l13, $l14, 8, 3733375287);
__storeI64($l3 + 42688, 0);
$t247 = __loadI32($l3 + 176);
$l5 = $t247;
__storeI32($l3 + 42688, $l5);
$t248 = __loadI64($l3 + 184);
__storeI64($l3 + 42704, $t248);
} while (false);
__storeF64((($l5 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l17);
__storeI64($l3 + 42696, __add64($l13, 1));
$l12 = __add64($l12, -1);
$t249 = __loadI328U($l4);
$l1 = ($t249 ^ 1) | $l1;
$l4 = ($l4 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t250 = $l1 & 1;
if ($t250) { break 1; }
$t251 = __loadI64($l3 + 51696);
F512::run($l9, $l34, $t251);
$l34 = 0;
__storeI64($l3 + 51696, 0);
__storeI64($l3 + 51688, 0);
__storeI64($l3 + 51680, 0);
F513::run(($l3 + 42296) & 0xFFFFFFFF);
$l9 = 0;
__fill($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, 0, 48);
__storeI64($l3 + 42344, 1);
} while (false);
$l29 = (($l34 === 0)) ? 437376 : $l9;
$l25 = (($l43 === 0)) ? 437376 : $l42;
$l26 = (($l40 === 0)) ? 437376 : $l41;
$l27 = (($l37 === 0)) ? 437376 : $l32;
$l28 = (($l35 === 0)) ? 437376 : $l31;
$l20 = ($l3 + 42616) & 0xFFFFFFFF;
$l8 = ($l3 + 41952) & 0xFFFFFFFF;
$l9 = ($l3 + 41928) & 0xFFFFFFFF;
$l10 = ($l3 + 41904) & 0xFFFFFFFF;
$l5 = ($l3 + 41976) & 0xFFFFFFFF;
$l30 = (int)((((($l11 + 4294967295) & 0xFFFFFFFF) & 255) > 5));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t252 = ($l14 === $l19);
if ($t252) { break 1; }
$l4 = ($l14 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 41880) & 0xFFFFFFFF, ($l6 + (__mul32($l4, 160))) & 0xFFFFFFFF, 160);
do {
$t253 = ($l21 !== 0);
if ($t253) { break 1; }
F514::run(($l3 + 41880) & 0xFFFFFFFF);
} while (false);
$t254 = __loadI64($l3 + 42672);
$l13 = $t254;
$t255 = __ltu64($l14, $l13);
if ($t255) { break 2; }
F41::run(1866687643, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t256 = ($l44 === 0);
if ($t256) { break 1; }
F70::run($l42);
} while (false);
do {
$t257 = ($l39 === 0);
if ($t257) { break 1; }
F70::run($l41);
} while (false);
do {
$t258 = ($l38 === 0);
if ($t258) { break 1; }
F70::run($l32);
} while (false);
do {
$t259 = ($l36 === 0);
if ($t259) { break 1; }
F70::run($l31);
} while (false);
$t260 = __loadI64(0 + 437080);
$l12 = $t260;
$l13 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l12 & -4294967296));
F489::run($l6, ($l6) ? ((($l21 === 0)) ? $l19 : 0) : $l19, $l21);
__storeI6432(0 + 437080, $l12);
$t261 = __loadI32($l3 + 51680);
$t262 = __loadI64($l3 + 51688);
$t263 = __loadI64($l3 + 51696);
F512::run($t261, $t262, $t263);
__storeI64($l3 + 51696, 0);
__storeI64($l3 + 51688, 0);
__storeI64($l3 + 51680, 0);
F512::run(0, 0, 0);
F513::run(($l3 + 42296) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, 0, 48);
__storeI64($l3 + 42344, 1);
F515::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 68632) & 0xFFFFFFFF, 437376, 0, 437376, 0, (($l23 === 0)) ? 437376 : $l24, $l23);
F439::run(0, 0, 0);
F512::run(0, 0, 0);
F490::run($l24, $l23, $l33);
__copy($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 504);
$l4 = ($l3 + 46904) & 0xFFFFFFFF;
F477::run($l4);
__fill($__bloodpdfEngineM, $l4, 0, 48);
$l4 = ($l3 + 46984) & 0xFFFFFFFF;
do {
$t264 = __loadI64($l3 + 47000);
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F61::run($l4);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47008) & 0xFFFFFFFF;
do {
$t266 = __loadI64($l3 + 47024);
$t267 = ($t266 === 0);
if ($t267) { break 1; }
$t268 = __loadI6432U($l3 + 47008);
F70::run($t268);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47032) & 0xFFFFFFFF;
do {
$t269 = __loadI64($l3 + 47048);
$t270 = ($t269 === 0);
if ($t270) { break 1; }
$t271 = __loadI6432U($l3 + 47032);
F70::run($t271);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47056) & 0xFFFFFFFF;
do {
$t272 = __loadI64($l3 + 47072);
$t273 = ($t272 === 0);
if ($t273) { break 1; }
$t274 = __loadI6432U($l3 + 47056);
F70::run($t274);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47080) & 0xFFFFFFFF;
do {
$t275 = __loadI64($l3 + 47096);
$t276 = ($t275 === 0);
if ($t276) { break 1; }
$t277 = __loadI6432U($l3 + 47080);
F70::run($t277);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47104) & 0xFFFFFFFF;
do {
$t278 = __loadI64($l3 + 47120);
$t279 = ($t278 === 0);
if ($t279) { break 1; }
$t280 = __loadI6432U($l3 + 47104);
F70::run($t280);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47128) & 0xFFFFFFFF;
do {
$t281 = __loadI64($l3 + 47144);
$t282 = ($t281 === 0);
if ($t282) { break 1; }
$t283 = __loadI6432U($l3 + 47128);
F70::run($t283);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l3 + 47152) & 0xFFFFFFFF;
do {
$t284 = __loadI64($l3 + 47168);
$t285 = ($t284 === 0);
if ($t285) { break 1; }
$t286 = __loadI6432U($l3 + 47152);
F70::run($t286);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t287 = __loadI32($l3 + 46952);
$l1 = $t287;
__storeI64($l3 + 46952, 0);
$t288 = __loadI64($l3 + 46960);
$l13 = $t288;
__storeI64($l3 + 46960, 0);
$t289 = __loadI64($l3 + 46968);
$l12 = $t289;
__storeI64($l3 + 46968, 0);
$t290 = __loadI64($l3 + 46976);
$l14 = $t290;
__storeI64($l3 + 46976, 0);
$l13 = ($l1) ? ((__ltu64($l14, $l13)) ? $l14 : $l13) : $l13;
F516::run(($l3 + 46712) & 0xFFFFFFFF);
F517::run(($l3 + 68632) & 0xFFFFFFFF);
$t291 = __loadI64($l3 + 76200);
$l14 = $t291;
$t292 = __loadI64($l3 + 76192);
$l21 = $t292;
$t293 = __loadI32($l3 + 76184);
$l5 = $t293;
break 7;
} while (false);
$l14 = __add64($l14, 1);
$t294 = __loadI32($l3 + 42488);
$t295 = __loadI64($l3 + 42496);
$t296 = __loadI32($l3 + 42664);
$l1 = $t296;
$t297 = __loadI32((($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t297;
$t298 = __loadI32($l3 + 41976);
$l4 = $t298;
$t299 = __loadI64($l3 + 41984);
$l12 = $t299;
$t300 = __loadF64($l3 + 42008);
$l17 = $t300;
$t301 = __loadI32($l3 + 42688);
$t302 = __loadI64($l3 + 42696);
$l22 = $t302;
F518::run(($l3 + 76264) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, $t294, $t295, $l11, (($l12 === 0)) ? 437376 : $l4, $l12, $l17, $l1, $l13, (($l22 === 0)) ? 437376 : $t301, $l22);
$t303 = __loadI64($l3 + 41992);
F427::run($l4, $l12, $t303);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
F519::run(($l3 + 42296) & 0xFFFFFFFF);
do {
do {
do {
$t304 = __loadI328U($l3 + 42036);
$t305 = $t304;
if ($t305) { break 1; }
do {
$t306 = __loadI64($l3 + 41896);
$t307 = ($t306 === 0);
if ($t307) { break 1; }
$t308 = __loadI6432U($l3 + 41880);
F70::run($t308);
} while (false);
__storeI64($l3 + 41896, 0);
__storeI64($l3 + 41888, 0);
__storeI64($l3 + 41880, 0);
do {
$t309 = __loadI64($l3 + 41920);
$t310 = ($t309 === 0);
if ($t310) { break 1; }
$t311 = __loadI6432U($l3 + 41904);
F70::run($t311);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
do {
$t312 = __loadI64($l3 + 41944);
$t313 = ($t312 === 0);
if ($t313) { break 1; }
$t314 = __loadI6432U($l3 + 41928);
F70::run($t314);
} while (false);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
__fill($__bloodpdfEngineM, ($l3 + 41456) & 0xFFFFFFFF, 0, 151);
__storeI32($l3 + 41600, $l11);
$t315 = __loadI328U($l3 + 42792);
__storeI328($l3 + 41604, $t315);
$t316 = __loadI64($l3 + 41960);
$l12 = $t316;
F520::run(($l3 + 46712) & 0xFFFFFFFF, __add64((__mul64($l12, 48)), 256));
$t317 = __loadI64($l3 + 46736);
__storeI64($l3 + 41304, $t317);
$t318 = __loadI64($l3 + 46728);
__storeI64($l3 + 41296, $t318);
$t319 = __loadI64($l3 + 46720);
__storeI64($l3 + 41288, $t319);
$t320 = __loadI64($l3 + 46712);
__storeI64($l3 + 41280, $t320);
$t321 = __loadI32($l3 + 41952);
$l4 = $t321;
$l1 = (($l12 === 0)) ? 437376 : $l4;
$t322 = __loadF64($l3 + 42000);
$l18 = $t322;
do {
do {
$t323 = ($l12 !== 0);
if ($t323) { break 1; }
__fill($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, 0, 67);
F521::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 41456) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF, $l1, 0, 0, 0, $l18, $l17, $l29, $l34, $l28, $l35, $l27, $l37, $l26, $l40, $l25, $l43, $l7, 0, 0);
break 2;
} while (false);
__storeI64($l3 + 42208, 0);
__storeI64($l3 + 42200, 32);
__storeI32($l3 + 42196, 0);
__storeI32($l3 + 42192, 306528);
F89::run(($l3 + 41280) & 0xFFFFFFFF, ($l3 + 42192) & 0xFFFFFFFF);
F522::run(($l3 + 41280) & 0xFFFFFFFF, $l17 * (4.166666667249075E-8));
__storeI64($l3 + 76496, 0);
__storeI64($l3 + 76488, 4);
__storeI32($l3 + 76484, 0);
__storeI32($l3 + 76480, 306783);
F89::run(($l3 + 41280) & 0xFFFFFFFF, ($l3 + 76480) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l3 + 46712) & 0xFFFFFFFF, 0, 67);
F521::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 41456) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF, ($l3 + 46712) & 0xFFFFFFFF, $l1, $l12, 0, $l12, $l18, $l17, $l29, $l34, $l28, $l35, $l27, $l37, $l26, $l40, $l25, $l43, $l7, 0, 0);
} while (false);
F99::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 41280) & 0xFFFFFFFF);
F118::run(($l3 + 46712) & 0xFFFFFFFF);
$t324 = __loadI64($l3 + 41968);
F420::run($l4, $l12, $t324);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
$t325 = __loadI64($l3 + 41296);
$l13 = $t325;
$t326 = __loadI32($l3 + 41280);
$l4 = $t326;
$t327 = __loadI64($l3 + 41304);
$l22 = $t327;
$t328 = __loadI64($l3 + 41288);
$l12 = $t328;
$l12 = ($l4) ? ((__ltu64($l22, $l12)) ? $l22 : $l12) : $l12;
$t329 = F523::run(($l3 + 42296) & 0xFFFFFFFF, 437376, 0, (($l12 === 0)) ? 437376 : $l4, $l12, $l7);
$l1 = $t329;
$t330 = (((int)(($l13 === 0))) === 0);
if ($t330) { break 2; }
break 3;
} while (false);
$t331 = __loadI32($l3 + 41952);
$t332 = __loadI64($l3 + 41960);
$t333 = __loadI64($l3 + 41968);
F420::run($t331, $t332, $t333);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
$t334 = __loadI64($l3 + 41880);
$l12 = $t334;
__storeI64($l3 + 41880, 0);
__storeI64($l3 + 76232, $l12);
$t335 = __loadI64($l3 + 41888);
$l12 = $t335;
__storeI64($l3 + 41888, 0);
__storeI64($l3 + 76240, $l12);
$t336 = __loadI64($l3 + 41896);
$l12 = $t336;
__storeI64($l3 + 41896, 0);
__storeI64($l3 + 76248, $l12);
do {
$t337 = __loadI64($l3 + 42632);
$t338 = ($t337 === 0);
if ($t338) { break 1; }
$t339 = __loadI6432U($l3 + 42616);
F70::run($t339);
} while (false);
$t340 = __loadI64($l3 + 76248);
__storeI64($l20 + 16, $t340);
$t341 = __loadI64($l3 + 76240);
__storeI64($l20 + 8, $t341);
$t342 = __loadI64($l3 + 76232);
__storeI64($l20, $t342);
__storeI3216($l3 + 76262, 0);
$t343 = __loadI328U($l3 + 42037);
__storeI328($l3 + 76261, $t343);
$t344 = __loadF64($l3 + 42000);
$t345 = __loadI32($l3 + 41904);
$l4 = $t345;
$t346 = __loadI64($l3 + 41912);
$l12 = $t346;
$t347 = __loadI32($l3 + 41928);
$l1 = $t347;
$t348 = __loadI64($l3 + 41936);
$l13 = $t348;
$t349 = __loadI32($l3 + 76264);
$l2 = $t349;
$t350 = __loadI64($l3 + 76272);
$l22 = $t350;
$t351 = F524::run(($l3 + 42296) & 0xFFFFFFFF, $l11, 0, $t344, $l17, (($l12 === 0)) ? 437376 : $l4, $l12, (($l13 === 0)) ? 437376 : $l1, $l13, ($l3 + 76261) & 0xFFFFFFFF, (($l22 === 0)) ? 437376 : $l2, $l22);
do {
$t352 = __loadI64($l3 + 76280);
$t353 = ($t352 === 0);
if ($t353) { break 1; }
F70::run($l2);
} while (false);
do {
$t354 = __loadI64($l3 + 41920);
$t355 = ($t354 === 0);
if ($t355) { break 1; }
F70::run($l4);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
do {
$t356 = __loadI64($l3 + 41944);
$t357 = ($t356 === 0);
if ($t357) { break 1; }
F70::run($l1);
} while (false);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
continue 3;
} while (false);
F70::run($l4);
} while (false);
$t358 = __loadI32($l3 + 76264);
$l2 = $t358;
$t359 = __loadI64($l3 + 76272);
$l13 = $t359;
$t360 = __loadI6432U($l3 + 42772);
$l12 = $t360;
F520::run(($l3 + 46712) & 0xFFFFFFFF, 512);
__storeI64($l3 + 42208, 0);
__storeI64($l3 + 42200, 23);
__storeI32($l3 + 42196, 0);
__storeI32($l3 + 42192, 304340);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 42192) & 0xFFFFFFFF);
F93::run(($l3 + 46712) & 0xFFFFFFFF, $l12);
__storeI64($l3 + 76496, 0);
__storeI64($l3 + 76488, 20);
__storeI32($l3 + 76484, 0);
__storeI32($l3 + 76480, 306566);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76480) & 0xFFFFFFFF);
F94::run(($l3 + 46712) & 0xFFFFFFFF, $l18);
F88::run(($l3 + 46712) & 0xFFFFFFFF, 32);
F94::run(($l3 + 46712) & 0xFFFFFFFF, $l17);
__storeI64($l3 + 76472, 0);
__storeI64($l3 + 76464, 12);
__storeI32($l3 + 76460, 0);
__storeI32($l3 + 76456, 304476);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76456) & 0xFFFFFFFF);
F93::run(($l3 + 46712) & 0xFFFFFFFF, $l1);
__storeI64($l3 + 76448, 0);
__storeI64($l3 + 76440, 16);
__storeI32($l3 + 76436, 0);
__storeI32($l3 + 76432, 304622);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76432) & 0xFFFFFFFF);
F525::run(($l3 + 46712) & 0xFFFFFFFF, $l28, $l35, $l27, $l37, $l26, $l40, $l25, $l43, ($l3 + 41456) & 0xFFFFFFFF);
$l4 = (int)(($l13 === 0));
do {
$t361 = $l30;
if ($t361) { break 1; }
__storeI64($l3 + 76424, 0);
__storeI64($l3 + 76416, 58);
__storeI32($l3 + 76412, 0);
__storeI32($l3 + 76408, 278361);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76408) & 0xFFFFFFFF);
} while (false);
do {
$t362 = $l4;
if ($t362) { break 1; }
$l4 = ($l4) ? 437376 : $l2;
$l12 = 0;
__storeI64($l3 + 76400, 0);
__storeI64($l3 + 76392, 10);
__storeI32($l3 + 76388, 0);
__storeI32($l3 + 76384, 272889);
$l1 = ($l3 + 76384) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F89::run(($l3 + 46712) & 0xFFFFFFFF, $l1);
$t363 = ($l13 === $l12);
if ($t363) { break 2; }
do {
$t364 = ($l12 === 0);
if ($t364) { break 1; }
F88::run(($l3 + 46712) & 0xFFFFFFFF, 32);
} while (false);
$t365 = __loadI6432U($l4);
F93::run(($l3 + 46712) & 0xFFFFFFFF, $t365);
__storeI64($l3 + 76376, 0);
__storeI64($l3 + 76368, 4);
__storeI32($l3 + 76364, 0);
__storeI32($l3 + 76360, 273414);
$l12 = __add64($l12, 1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l1 = ($l3 + 76360) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F88::run(($l3 + 46712) & 0xFFFFFFFF, 93);
} while (false);
do {
$t366 = __loadI328U($l3 + 41604);
$t367 = ($t366 !== 1);
if ($t367) { break 1; }
__storeI64($l3 + 76352, 0);
__storeI64($l3 + 76344, 25);
__storeI32($l3 + 76340, 0);
__storeI32($l3 + 76336, 304489);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76336) & 0xFFFFFFFF);
$t368 = __loadI64($l3 + 42360);
F93::run(($l3 + 46712) & 0xFFFFFFFF, $t368);
} while (false);
__storeI64($l3 + 76328, 0);
__storeI64($l3 + 76320, 3);
__storeI32($l3 + 76316, 0);
__storeI32($l3 + 76312, 278521);
F89::run(($l3 + 46712) & 0xFFFFFFFF, ($l3 + 76312) & 0xFFFFFFFF);
$t369 = __loadI64($l3 + 46736);
$l13 = $t369;
$t370 = __loadI64($l3 + 46720);
$l12 = $t370;
$t371 = __loadI32($l3 + 46712);
$l4 = $t371;
$t372 = __loadI64($l3 + 46728);
__storeI64($l3 + 76304, $t372);
__storeI32($l3 + 76288, $l4);
__storeI64($l3 + 76296, ($l4) ? ((__ltu64($l13, $l12)) ? $l13 : $l12) : $l12);
F526::run(($l3 + 42296) & 0xFFFFFFFF, $l11, ($l3 + 76288) & 0xFFFFFFFF);
do {
$t373 = __loadI64($l3 + 76280);
$t374 = ($t373 === 0);
if ($t374) { break 1; }
F70::run($l2);
} while (false);
do {
do {
$t375 = __loadI328U($l3 + 42792);
$t376 = ($t375 === 0);
if ($t376) { break 1; }
$t377 = __loadI64($l3 + 41472);
__storeI64($l3 + 76224, $t377);
$t378 = __loadI64($l3 + 41464);
__storeI64($l3 + 76216, $t378);
$t379 = __loadI64($l3 + 41456);
__storeI64($l3 + 76208, $t379);
__storeI64($l3 + 41456, 0);
__storeI64($l3 + 41464, 0);
__storeI64($l3 + 41472, 0);
F527::run(($l3 + 41456) & 0xFFFFFFFF);
$t380 = __loadI32($l3 + 42352);
$l4 = $t380;
do {
$t381 = __loadI64($l3 + 42360);
$l12 = $t381;
$t382 = __loadI64($l3 + 42368);
$l13 = $t382;
$t383 = __ltu64($l12, $l13);
if ($t383) { break 1; }
F68::run(($l3 + 160) & 0xFFFFFFFF, $l4, $l12, $l13, 40, 3733375287);
__storeI64($l3 + 42352, 0);
$t384 = __loadI32($l3 + 160);
$l4 = $t384;
__storeI32($l3 + 42352, $l4);
$t385 = __loadI64($l3 + 168);
__storeI64($l3 + 42368, $t385);
} while (false);
$l4 = ($l4 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t386 = __loadI64($l3 + 76224);
__storeI64($l4 + 16, $t386);
$t387 = __loadI64($l3 + 76216);
__storeI64($l4 + 8, $t387);
$t388 = __loadI64($l3 + 76208);
__storeI64($l4, $t388);
__storeI328($l4 + 32, 0);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l11);
__storeI64($l3 + 42360, __add64($l12, 1));
break 2;
} while (false);
F527::run(($l3 + 41456) & 0xFFFFFFFF);
} while (false);
F519::run(($l3 + 42296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l4 = ($l0 + 12816) & 0xFFFFFFFF;
F463::run(($l3 + 23608) & 0xFFFFFFFF, ($l0 + 11992) & 0xFFFFFFFF, $l4);
$t389 = __loadI328U($l3 + 23680);
$l5 = $t389;
F502::run(($l3 + 23584) & 0xFFFFFFFF, $l1, (int)(($l5 === 0)));
F503::run($l1, $l5, $l4);
$l5 = ($l0 + 12712) & 0xFFFFFFFF;
$l26 = ($l0 + 12464) & 0xFFFFFFFF;
F504::run($l5, $l26, ($l3 + 23608) & 0xFFFFFFFF, $l4);
F505::run($l1, $l4);
do {
$t390 = __loadI328U($l0 + 12904);
$t391 = ($t390 !== 1);
if ($t391) { break 1; }
F506::run(($l3 + 60392) & 0xFFFFFFFF);
F488::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l3 + 60392) & 0xFFFFFFFF, 104);
} while (false);
$t392 = __loadI328U($l0);
$l4 = $t392;
__storeI328($l0, 0);
do {
do {
$t393 = $l4;
if ($t393) { break 1; }
$t394 = __loadI32($l3 + 23584);
$t395 = __loadI64($l3 + 23592);
$t396 = __loadI64($l3 + 23600);
F512::run($t394, $t395, $t396);
F509::run(($l3 + 23608) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 17944) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 5640);
__copy($__bloodpdfEngineM, ($l3 + 17896) & 0xFFFFFFFF, $l5, 48);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
__storeI64($l0 + 12740, 0);
__storeI32($l0 + 12736, 309776);
__storeI64($l0 + 12748, 0);
__storeI32($l0 + 12756, 0);
$t397 = __loadI328U($l3 + 20464);
$l4 = $t397;
__storeI328($l3 + 20464, 0);
$t398 = __loadI64($l3 + 23592);
$l37 = $t398;
$t399 = __loadI32($l3 + 23584);
$l24 = $t399;
do {
do {
do {
do {
do {
do {
$t400 = ($l4 === 0);
if ($t400) { break 1; }
$t401 = __loadI32($l0 + 12792);
$t402 = __loadI64($l0 + 12800);
$l40 = $t402;
$l27 = (($l40 === 0)) ? 437376 : $t401;
$l28 = (($l37 === 0)) ? 437376 : $l24;
$l29 = ($l3 + 20465) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, ($l0 + 2536) & 0xFFFFFFFF, 504);
F508::run(($l3 + 53864) & 0xFFFFFFFF, ($l3 + 17896) & 0xFFFFFFFF);
$l4 = ($l3 + 53976) & 0xFFFFFFFF;
F509::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l3 + 23608) & 0xFFFFFFFF, 80);
$l20 = ((($l3 + 42296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ($l3 + 54104) & 0xFFFFFFFF;
$l7 = ($l3 + 54208) & 0xFFFFFFFF;
$l9 = ($l3 + 22424) & 0xFFFFFFFF;
$l2 = ($l3 + 22816) & 0xFFFFFFFF;
$l25 = ($l3 + 22960) & 0xFFFFFFFF;
$t403 = __loadI32($l3 + 22960);
$l6 = $t403;
$t404 = __loadI64($l3 + 22968);
$l35 = $t404;
$t405 = __loadI64($l3 + 22824);
$l14 = $t405;
$l22 = $l14;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t406 = ($l12 === $l35);
if ($t406) { break 2; }
$l33 = __add64($l12, 1);
$l4 = ($l6 + (((($l12 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t407 = __loadI32($l4 + 12);
$l11 = $t407;
$t408 = __loadI32($l4 + 8);
$l5 = $t408;
$t409 = __loadF64($l4);
$l17 = $t409;
$l23 = 0;
$l10 = 0;
$l21 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t410 = __loadI32($l3 + 22768);
$t411 = __loadI64($l3 + 22776);
$l19 = $t411;
$l8 = (($l19 === 0)) ? 437376 : $t410;
$l13 = (__ltu64($l12, $l22)) ? $l22 : $l12;
$t412 = __loadI32($l3 + 22816);
$l4 = ($t412 + (((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t413 = ($l14 === $l12);
if ($t413) { break 2; }
$t414 = ($l13 === $l12);
if ($t414) { break 7; }
$l12 = __add64($l12, 1);
do {
do {
$t415 = __loadI32((($l4 + 60) & 0xFFFFFFFF));
$t416 = ($t415 !== $l5);
if ($t416) { break 1; }
F400::run(($l3 + 42296) & 0xFFFFFFFF, $l4, $l9, $l8, $l19);
$t417 = __loadI328U($l3 + 42296);
$t418 = $t417;
if ($t418) { break 2; }
} while (false);
$l4 = ($l4 + 64) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, ($l3 + 72424) & 0xFFFFFFFF, $l20, 72);
do {
$t419 = __ltu64($l21, $l23);
if ($t419) { break 1; }
F68::run($l3, $l10, $l21, $l23, 72, 2148137149);
$t420 = __loadI32($l3);
$l10 = $t420;
$t421 = __loadI64($l3 + 8);
$l23 = $t421;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (__mul32((($l21 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF, ($l3 + 72424) & 0xFFFFFFFF, 72);
$l21 = __add64($l21, 1);
$t422 = __loadI64($l3 + 22824);
$l22 = $t422;
continue 2;
} while (false);
break;
}
$t423 = __loadI64($l3 + 54240);
$l12 = $t423;
$t424 = !__ltu64($l5, $l12);
if ($t424) { break 5; }
$t425 = __loadI32($l3 + 54056);
$t426 = __loadI64($l3 + 54064);
$t427 = __loadI32($l3 + 54232);
$l4 = $t427;
$t428 = __loadI32((($l4 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t429 = __loadI32($l3 + 54256);
$t430 = __loadI64($l3 + 54264);
$l13 = $t430;
F518::run(($l3 + 58456) & 0xFFFFFFFF, ($l3 + 53864) & 0xFFFFFFFF, $t425, $t426, $t428, (($l21 === 0)) ? 437376 : $l10, $l21, $l17, $l4, $l12, (($l13 === 0)) ? 437376 : $t429, $l13);
F519::run(($l3 + 53864) & 0xFFFFFFFF);
$l12 = $l11;
F528::run($l7, $l12);
$t431 = __loadI64($l3 + 54328);
$l13 = $t431;
$t432 = __loadI64($l3 + 54128);
$l19 = __add64($l13, $t432);
$t433 = __ltu64($l19, $l13);
if ($t433) { break 6; }
$t434 = __loadI64($l3 + 54216);
$l13 = $t434;
$t435 = !__ltu64($l12, $l13);
if ($t435) { break 7; }
$t436 = __loadI32($l3 + 54208);
$l4 = $t436;
do {
$t437 = __loadI64($l3 + 54224);
$t438 = ($t437 !== 0);
if ($t438) { break 1; }
__storeI64($l3 + 60392, 0);
__storeI64($l3 + 60408, 0);
__storeI64($l3 + 60400, $l13);
__storeI32($l3 + 60392, $l4);
F529::run(($l3 + 60392) & 0xFFFFFFFF, $l13, $l13, 2225404589);
$t439 = __loadI64($l3 + 60408);
__storeI64($l3 + 54224, $t439);
$t440 = __loadI64($l3 + 60400);
__storeI64($l3 + 54216, $t440);
$t441 = __loadI32($l3 + 60392);
$l4 = $t441;
__storeI32($l3 + 54208, $l4);
} while (false);
__storeI64((($l4 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
F93::run($l1, $l12);
$l12 = 0;
__storeI64($l3 + 51920, 0);
__storeI64($l3 + 51912, 8);
__storeI32($l3 + 51908, 0);
__storeI32($l3 + 51904, 273338);
F89::run($l1, ($l3 + 51904) & 0xFFFFFFFF);
$t442 = __loadI64($l3 + 58464);
$l13 = $t442;
$t443 = __loadI32($l3 + 58456);
$l5 = $t443;
$l4 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t444 = ($l13 === $l12);
if ($t444) { break 2; }
do {
$t445 = ($l12 === 0);
if ($t445) { break 1; }
F88::run($l1, 32);
} while (false);
$t446 = __loadI6432U($l4);
F93::run($l1, $t446);
__storeI64($l3 + 70616, 0);
__storeI64($l3 + 70608, 4);
__storeI32($l3 + 70604, 0);
__storeI32($l3 + 70600, 273414);
F89::run($l1, ($l3 + 70600) & 0xFFFFFFFF);
$l12 = __add64($l12, 1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t447 = __loadI64($l3 + 58472);
$t448 = ($t447 === 0);
if ($t448) { break 1; }
F70::run($l5);
} while (false);
__storeI64($l3 + 47600, 0);
__storeI64($l3 + 47592, 9);
__storeI32($l3 + 47588, 0);
__storeI32($l3 + 47584, 306832);
F89::run($l1, ($l3 + 47584) & 0xFFFFFFFF);
F427::run($l10, $l21, $l23);
$l12 = $l33;
continue 1;
}
} while (false);
do {
$t449 = __loadI64($l3 + 22976);
$t450 = ($t449 === 0);
if ($t450) { break 1; }
$t451 = __loadI6432U($l3 + 22960);
F70::run($t451);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
$t452 = __loadI32($l3 + 22816);
$t453 = __loadI64($l3 + 22832);
F401::run($t452, $l22, $t453);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$t454 = __loadI32($l3 + 22792);
$t455 = __loadI64($l3 + 22800);
$l12 = $t455;
F515::run(($l3 + 53864) & 0xFFFFFFFF, $l26, $l28, $l37, $l27, $l40, (($l12 === 0)) ? 437376 : $t454, $l12);
__copy($__bloodpdfEngineM, ($l3 + 60399) & 0xFFFFFFFF, ($l3 + 53864) & 0xFFFFFFFF, 504);
__storeI328($l3 + 20464, 1);
__copy($__bloodpdfEngineM, $l29, ($l3 + 60392) & 0xFFFFFFFF, 511);
break 6;
} while (false);
F509::run(($l3 + 23608) & 0xFFFFFFFF);
F477::run(($l3 + 17896) & 0xFFFFFFFF);
break 5;
} while (false);
F41::run(1074068574, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1112702294, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1112702294, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1112702294, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 1) & 0xFFFFFFFF;
$t456 = __loadI64($l3 + 23600);
F512::run($l24, $l37, $t456);
__copy($__bloodpdfEngineM, ($l3 + 266) & 0xFFFFFFFF, ($l3 + 17944) & 0xFFFFFFFF, 5640);
do {
$t457 = __loadI328U($l0);
$t458 = ($t457 !== 1);
if ($t458) { break 1; }
F530::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l4, ($l3 + 259) & 0xFFFFFFFF, 5647);
} while (false);
$t459 = __loadI32($l0 + 12792);
$t460 = __loadI64($l0 + 12800);
$t461 = __loadI64($l0 + 12808);
F439::run($t459, $t460, $t461);
__storeI64($l0 + 12808, 0);
__storeI64($l0 + 12800, 0);
__storeI64($l0 + 12792, 0);
__storeI328($l0 + 12906, 3);
$l4 = 0;
break 5;
} while (false);
$t462 = __loadI328U($l0);
$l4 = $t462;
$l5 = 0;
__storeI328($l0, 0);
do {
$t463 = ($l4 === 0);
if ($t463) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 23688) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 5640);
$t464 = __loadI32($l0 + 12792);
$t465 = __loadI64($l0 + 12800);
$l19 = $t465;
$l6 = (($l19 === 0)) ? 437376 : $t464;
$t466 = F413::run($l6, $l19);
$l7 = $t466;
do {
do {
do {
do {
do {
do {
$t467 = __loadI64($l3 + 29296);
$l14 = $t467;
$t468 = __loadI64($l3 + 28688);
$l21 = $t468;
$t469 = !__ltu64($l14, $l21);
if ($t469) { break 1; }
$t470 = __loadI328U($l3 + 26208);
$l4 = $t470;
__storeI328($l3 + 26208, 0);
do {
$t471 = ($l4 === 0);
if ($t471) { break 1; }
$l29 = ($l0 + 8448) & 0xFFFFFFFF;
$l28 = ($l0 + 12464) & 0xFFFFFFFF;
$t472 = __loadI32($l3 + 26592);
$l20 = ($l4) ? $t472 : 0;
$l41 = ($l3 + 26208) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, ($l0 + 2536) & 0xFFFFFFFF, 504);
$l12 = __add64($l14, 64);
$l12 = (__ltu64($l12, $l21)) ? $l12 : $l21;
$l23 = (__ltu64($l12, $l14)) ? $l14 : $l12;
$l32 = ($l3 + 27056) & 0xFFFFFFFF;
$l30 = ($l3 + 27112) & 0xFFFFFFFF;
$l24 = ($l3 + 26720) & 0xFFFFFFFF;
$l31 = ($l3 + 28560) & 0xFFFFFFFF;
$l10 = ($l3 + 29160) & 0xFFFFFFFF;
$l11 = ($l3 + 28584) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t473 = ($l14 === $l23);
if ($t473) { break 2; }
$t474 = __loadI64($l3 + 28688);
$t475 = !__ltu64($l14, $t474);
if ($t475) { break 5; }
$t476 = __loadI32($l3 + 28680);
$l4 = $t476;
F429::run($l11, 0);
do {
do {
$l9 = ($l4 + (__mul32((($l14 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
$t477 = __loadI64((($l9 + 56) & 0xFFFFFFFF));
$l12 = $t477;
$t478 = ($l12 !== 0);
if ($t478) { break 1; }
__storeI64($l3 + 51920, 0);
__storeI64($l3 + 51912, 0);
__storeI64($l3 + 51904, 0);
break 2;
} while (false);
$t479 = __loadI32($l3 + 29160);
$t480 = __loadI64($l3 + 29168);
$l13 = $t480;
$t481 = __loadI32($l9 + 48);
F433::run(($l3 + 51904) & 0xFFFFFFFF, (($l13 === 0)) ? 437376 : $t479, $l13, $t481, $l12);
} while (false);
$t482 = __loadI64($l3 + 28640);
$t483 = __loadI3216U($l9 + 128);
$l4 = $t483;
$t484 = !__ltu64($l4, $t482);
if ($t484) { break 6; }
$t485 = __loadI64($l3 + 51912);
$l12 = $t485;
$l5 = (int)(($l12 === 0));
$t486 = __loadI32((($l5) ? $l10 : (($l3 + 51904) & 0xFFFFFFFF)));
$l8 = $t486;
$t487 = __loadI32($l9 + 124);
$l2 = $t487;
$t488 = __loadF64($l9 + 112);
$l17 = $t488;
$t489 = __loadF64($l9 + 104);
$l18 = $t489;
$t490 = __loadF64($l9 + 96);
$l15 = $t490;
$t491 = __loadF64($l9 + 88);
$l16 = $t491;
$t492 = __loadI32($l9);
$l25 = $t492;
$t493 = __loadI64($l9 + 8);
$l13 = $t493;
$t494 = __loadI32($l9 + 24);
$l26 = $t494;
$t495 = __loadI64($l9 + 32);
$l22 = $t495;
$t496 = __loadI32($l3 + 28632);
$l27 = $t496;
$t497 = __loadI64($l3 + 29168);
$l33 = $t497;
__fill($__bloodpdfEngineM, ($l3 + 60392) & 0xFFFFFFFF, 0, 308);
__fill($__bloodpdfEngineM, ($l3 + 72424) & 0xFFFFFFFF, 0, 176);
F410::run(($l3 + 42296) & 0xFFFFFFFF);
__storeI64($l3 + 58472, 0);
__storeI64($l3 + 58464, 0);
__storeI64($l3 + 58456, 0);
$l33 = ($l5) ? $l33 : $l12;
F454::run($l11, ($l27 + (__mul32($l4, 568))) & 0xFFFFFFFF, $l16, $l15, $l18, $l17, $l2, $l20, $l28, (($l33 === 0)) ? 437376 : $l8, $l33, (($l13 === 0)) ? 437376 : $l25, $l13, (($l22 === 0)) ? 437376 : $l26, $l22, $l1, $l6, $l19, 437376, 0, 437376, 0, 437376, 0, 437376, 0, ($l3 + 60392) & 0xFFFFFFFF, ($l3 + 72424) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, ($l3 + 58456) & 0xFFFFFFFF);
$t498 = __loadI32($l3 + 58456);
$t499 = __loadI64($l3 + 58464);
$t500 = __loadI64($l3 + 58472);
F412::run($t498, $t499, $t500);
F411::run(($l3 + 42296) & 0xFFFFFFFF);
F409::run(($l3 + 72424) & 0xFFFFFFFF);
F407::run(($l3 + 60392) & 0xFFFFFFFF);
F404::run(0, 0, 0);
F373::run(0, 0, 0);
$t501 = __loadI32($l3 + 51904);
$t502 = __loadI64($l3 + 51920);
F417::run($t501, $l12, $t502);
$t503 = __loadI64($l3 + 28640);
$t504 = __loadI3216U($l9 + 128);
$l4 = $t504;
$t505 = !__ltu64($l4, $t503);
if ($t505) { break 7; }
$t506 = __loadI32($l3 + 28632);
$t507 = __loadI32($l9 + 124);
F455::run($l29, ($t506 + (__mul32($l4, 568))) & 0xFFFFFFFF, $t507, $l20, $l7, $l1, $l11, $l31);
$t508 = __loadF64($l9 + 80);
$l17 = $t508;
$t509 = __loadF64($l9 + 72);
$l18 = $t509;
$t510 = __loadI328U($l3 + 28898);
$l4 = $t510;
F531::run($l24, $l1);
do {
$t511 = __loadI64($l3 + 28592);
$t512 = ($t511 === 0);
if ($t512) { break 1; }
F532::run($l24, $l18, $l17, $l11, $l4, 1);
} while (false);
F120::run(($l3 + 240) & 0xFFFFFFFF, $l30);
$t513 = __loadI64($l3 + 248);
$l12 = $t513;
$t514 = __loadI32($l3 + 240);
$l5 = $t514;
do {
do {
$t515 = (($l4 & 1) === 0);
if ($t515) { break 1; }
F533::run(($l3 + 70600) & 0xFFFFFFFF, $l5, $l12, $l32);
break 2;
} while (false);
F534::run(($l3 + 70600) & 0xFFFFFFFF, $l5, $l12);
} while (false);
$t516 = __loadI32($l9 + 120);
$t517 = __loadI32($l3 + 70600);
$l4 = $t517;
$t518 = __loadI64($l3 + 70608);
$l12 = $t518;
$t519 = __loadI328U($l3 + 28898);
F535::run(($l3 + 53864) & 0xFFFFFFFF, $t516, (($l12 === 0)) ? 437376 : $l4, $l12, $t519);
do {
$t520 = __loadI64($l3 + 70616);
$t521 = ($t520 === 0);
if ($t521) { break 1; }
F70::run($l4);
} while (false);
$t522 = __loadI64($l9 + 32);
$l13 = $t522;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t523 = ($l13 === 0);
if ($t523) { break 2; }
$t524 = __loadI32($l9 + 24);
$l8 = $t524;
$l5 = ($l8 + $l4) & 0xFFFFFFFF;
$t525 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l3 + 47584, $t525);
$t526 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l3 + 47592, $t526);
$t527 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l12 = $t527;
__storeI64($l3 + 47600, $l12);
do {
do {
$t528 = ($l12 > 0);
if ($t528) { break 1; }
$t529 = ($l12 !== -5764607523034234880);
if ($t529) { break 2; }
} while (false);
F179::run(($l3 + 47584) & 0xFFFFFFFF);
$t530 = __loadI32($l9 + 24);
$l8 = $t530;
$t531 = __loadI64($l3 + 47600);
$l12 = $t531;
} while (false);
$t532 = __loadI32($l3 + 47584);
$t533 = __loadI32($l3 + 47588);
$t534 = __loadI64($l3 + 47592);
F457::run($l10, ($l8 + $l4) & 0xFFFFFFFF, $t532, $t533, $t534, $l12);
$l13 = __add64($l13, -1);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = __add64($l14, 1);
__storeI64($l3 + 29296, $l14);
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 60399) & 0xFFFFFFFF, ($l3 + 53864) & 0xFFFFFFFF, 504);
do {
$t535 = __loadI328U($l3 + 26208);
$t536 = ($t535 !== 1);
if ($t536) { break 1; }
F396::run($l41);
$t537 = __loadI64($l3 + 29296);
$l14 = $t537;
} while (false);
__storeI328($l3 + 26208, 1);
__copy($__bloodpdfEngineM, ($l3 + 26209) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, 511);
} while (false);
$l5 = 1;
$t538 = __ltu64($l14, $l21);
if ($t538) { break 1; }
$t539 = __loadI32($l3 + 28680);
$t540 = __loadI64($l3 + 28688);
$t541 = __loadI64($l3 + 28696);
F399::run($t539, $t540, $t541);
$l4 = ($l3 + 28680) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t542 = __loadI32($l3 + 28632);
$t543 = __loadI64($l3 + 28640);
$t544 = __loadI64($l3 + 28648);
F397::run($t542, $t543, $t544);
__storeI64($l3 + 28648, 0);
__storeI64($l3 + 28640, 0);
__storeI64($l3 + 28632, 0);
$t545 = __loadI32($l3 + 28656);
$t546 = __loadI64($l3 + 28664);
$t547 = __loadI64($l3 + 28672);
F398::run($t545, $t546, $t547);
__storeI64($l3 + 28672, 0);
__storeI64($l3 + 28664, 0);
__storeI64($l3 + 28656, 0);
$l5 = 0;
} while (false);
$l1 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 5913) & 0xFFFFFFFF, ($l3 + 23688) & 0xFFFFFFFF, 5640);
$l4 = 1;
$t548 = __loadI328U($l0);
$t549 = ($t548 === 1);
if ($t549) { break 4; }
break 5;
} while (false);
F41::run(1253515730, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1253515730, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1253515730, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F530::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l1, ($l3 + 5906) & 0xFFFFFFFF, 5647);
$t550 = $l5;
if ($t550) { break 5; }
} while (false);
F500::run(($l0 + 8448) & 0xFFFFFFFF, ($l0 + 12792) & 0xFFFFFFFF);
__storeI328($l0 + 12906, 2);
$l4 = 1;
break 4;
} while (false);
F462::run(($l3 + 40400) & 0xFFFFFFFF, $l6);
$t551 = __loadI328U($l0 + 5648);
$l4 = $t551;
__storeI328($l0 + 5648, 0);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t552 = ($l4 === 0);
if ($t552) { break 1; }
$t553 = __loadI64($l0 + 12760);
$l12 = $t553;
$t554 = __loadI32($l0 + 11032);
$l5 = $t554;
__copy($__bloodpdfEngineM, ($l3 + 37608) & 0xFFFFFFFF, ($l0 + 5656) & 0xFFFFFFFF, 2792);
$t555 = __loadI328U($l0);
$l4 = $t555;
__storeI328($l0, 0);
$t556 = ($l4 === 0);
if ($t556) { break 3; }
$l14 = $l12 & 4294967295;
$l9 = ($l12 & 0xFFFFFFFF);
$l45 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 31968) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 5640);
$t557 = __loadI64($l3 + 40552);
$l13 = $t557;
$t558 = __loadI32($l0 + 12896);
F536::run(($l3 + 60392) & 0xFFFFFFFF, ($l3 + 37608) & 0xFFFFFFFF, ($l3 + 40400) & 0xFFFFFFFF, $t558, $l5);
__storeI64($l3 + 53864, 0);
$l46 = ($l3 + 35432) & 0xFFFFFFFF;
$l11 = 0;
$l19 = 0;
$l21 = 0;
$l12 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t559 = __loadI32($l3 + 40544);
$l10 = $t559;
$l5 = ($l12 & 0xFFFFFFFF);
$l4 = ((($l10 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t560 = !__ltu64($l14, $l12);
if ($t560) { break 2; }
$l12 = __add64($l12, -1);
$t561 = !__ltu64($l12, $l13);
if ($t561) { break 5; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t562 = __loadI32($l4);
$l8 = $t562;
$l4 = ($l4 + 4294967268) & 0xFFFFFFFF;
$t563 = ($l8 >= $l9);
if ($t563) { continue 1; }
break;
}
$t564 = __loadI64($l3 + 40552);
$t565 = F537::run(($l3 + 37608) & 0xFFFFFFFF, $l10, $t564, $l8);
$l10 = $t565;
do {
$t566 = __ltu64($l19, $l21);
if ($t566) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l11, $l19, $l21, 16, 3861285433);
__storeI64($l3 + 53864, 0);
$t567 = __loadI32($l3 + 16);
$l11 = $t567;
__storeI32($l3 + 53864, $l11);
$t568 = __loadI64($l3 + 24);
$l21 = $t568;
} while (false);
$l4 = ($l11 + (((($l19 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l4 + 12, $l10);
__storeI32($l4 + 8, 4);
__storeI32($l4 + 4, $l8);
__storeI32($l4, $l5);
$l19 = __add64($l19, 1);
continue 2;
} while (false);
break;
}
__storeI64($l3 + 53872, $l19);
__storeI64($l3 + 53880, $l21);
F538::run(($l3 + 37608) & 0xFFFFFFFF, ($l3 + 40400) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, $l46, ($l3 + 53864) & 0xFFFFFFFF);
do {
$t569 = __loadI64($l3 + 53880);
$t570 = ($t569 === 0);
if ($t570) { break 1; }
$t571 = __loadI6432U($l3 + 53864);
F70::run($t571);
} while (false);
F539::run(($l3 + 60392) & 0xFFFFFFFF);
$t572 = __loadI32($l3 + 39864);
$t573 = __loadI64($l3 + 39872);
F540::run(($l3 + 31968) & 0xFFFFFFFF, ($l0 + 12712) & 0xFFFFFFFF, ($l3 + 40400) & 0xFFFFFFFF, $l9, $t572, $t573);
$t574 = __loadI64($l3 + 39880);
__storeI64($l3 + 31960, $t574);
$t575 = __loadI64($l3 + 39872);
__storeI64($l3 + 31952, $t575);
$t576 = __loadI64($l3 + 39864);
__storeI64($l3 + 31944, $t576);
__storeI64($l3 + 39864, 0);
__storeI64($l3 + 39872, 0);
__storeI64($l3 + 39880, 0);
$l4 = ($l3 + 38840) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 31816) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
$l4 = ((($l3 + 37608) & 0xFFFFFFFF) + 1360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 31688) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
$t577 = __loadI328U($l0 + 12272);
$l4 = $t577;
__storeI328($l0 + 12272, 0);
$t578 = ($l4 === 0);
if ($t578) { break 4; }
__copy($__bloodpdfEngineM, ($l3 + 17200) & 0xFFFFFFFF, ($l0 + 12280) & 0xFFFFFFFF, 184);
__copy($__bloodpdfEngineM, ($l3 + 60392) & 0xFFFFFFFF, ($l3 + 37608) & 0xFFFFFFFF, 2792);
F470::run(($l3 + 29864) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF);
$l4 = ((($l3 + 29864) & 0xFFFFFFFF) + 1360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 29400) & 0xFFFFFFFF, $l4, 464);
__fill($__bloodpdfEngineM, $l4, 0, 464);
__copy($__bloodpdfEngineM, ($l3 + 17397) & 0xFFFFFFFF, ($l3 + 29400) & 0xFFFFFFFF, 464);
do {
$t579 = __loadI328U($l0 + 11048);
$t580 = ($t579 !== 1);
if ($t580) { break 1; }
F473::run(($l0 + 11048) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 11048, 1);
__copy($__bloodpdfEngineM, ($l0 + 11049) & 0xFFFFFFFF, ($l3 + 17390) & 0xFFFFFFFF, 471);
__copy($__bloodpdfEngineM, ($l0 + 11520) & 0xFFFFFFFF, ($l3 + 17200) & 0xFFFFFFFF, 184);
break 5;
} while (false);
F450::run(($l3 + 40400) & 0xFFFFFFFF);
break 5;
} while (false);
F41::run(1930642716, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F541::run(($l3 + 37608) & 0xFFFFFFFF);
F450::run(($l3 + 40400) & 0xFFFFFFFF);
break 3;
} while (false);
F541::run(($l3 + 37608) & 0xFFFFFFFF);
} while (false);
$t581 = __loadI64($l0 + 12840);
$l12 = $t581;
$l35 = 0;
__storeI64($l0 + 12840, 0);
$t582 = __loadI64($l0 + 12848);
$l13 = $t582;
__storeI64($l0 + 12848, 0);
$t583 = __loadI64($l0 + 12856);
$l14 = $t583;
__storeI64($l0 + 12856, 0);
__storeI64($l3 + 29352, 0);
__storeI64($l3 + 29360, 0);
__storeI64($l3 + 29368, 0);
__storeI64($l3 + 29392, $l14);
__storeI64($l3 + 29384, $l13);
__storeI64($l3 + 29376, $l12);
__copy($__bloodpdfEngineM, ($l3 + 60392) & 0xFFFFFFFF, ($l3 + 40400) & 0xFFFFFFFF, 272);
$t584 = __loadI32($l0 + 12896);
F542::run(($l3 + 29328) & 0xFFFFFFFF, ($l3 + 31968) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, ($l3 + 31944) & 0xFFFFFFFF, ($l3 + 31816) & 0xFFFFFFFF, ($l3 + 31688) & 0xFFFFFFFF, $t584, ($l3 + 29376) & 0xFFFFFFFF, ($l3 + 29352) & 0xFFFFFFFF, 1);
do {
$t585 = __loadI64($l3 + 29344);
$t586 = ($t585 === 0);
if ($t586) { break 1; }
$t587 = __loadI6432U($l3 + 29328);
F70::run($t587);
} while (false);
F543::run(($l3 + 31968) & 0xFFFFFFFF, $l2);
$t588 = __loadI328U($l3 + 31968);
$l4 = $t588;
$l29 = 0;
__storeI328($l3 + 31968, 0);
$l47 = ($l0 + 12792) & 0xFFFFFFFF;
$l14 = 0;
$l8 = 0;
$l22 = 0;
$l19 = 0;
do {
$t589 = ($l4 === 0);
if ($t589) { break 1; }
$t590 = __loadF64($l0 + 12888);
$l48 = $t590;
$t591 = __loadI32($l0 + 12896);
$l5 = $t591;
$l4 = ($l3 + 31976) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, $l4, 1880);
$t592 = __loadF64($l3 + 37472);
$l49 = $t592;
$t593 = __loadI64($l3 + 37568);
$l36 = $t593;
$l35 = 0;
__storeI64($l3 + 75456, 0);
__storeI64($l3 + 75464, 0);
__storeI64($l3 + 75472, 0);
do {
do {
$t594 = __loadI64($l3 + 44080);
$t595 = __ltu64($l36, $t594);
if ($t595) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 60399) & 0xFFFFFFFF, $l4, 1880);
$l29 = 0;
$l14 = 0;
$l8 = 0;
$l22 = 0;
$l19 = 0;
break 2;
} while (false);
$l50 = 0;
$l51 = ($l3 + 36272) & 0xFFFFFFFF;
$l52 = ($l3 + 36024) & 0xFFFFFFFF;
$l53 = ($l3 + 36696) & 0xFFFFFFFF;
F338::run(($l3 + 60392) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, $l46, $l51, $l52, $l53, $l47, 0);
do {
do {
$t596 = __loadI64($l3 + 44080);
$t597 = !__ltu64($l36, $t596);
if ($t597) { break 1; }
$t598 = __loadI32($l3 + 44072);
$l54 = ($l36 & 0xFFFFFFFF);
$l24 = ($t598 + (__mul32($l54, 288))) & 0xFFFFFFFF;
$t599 = __loadI64($l24 + 56);
$l43 = $t599;
$l7 = ($l3 + 61752) & 0xFFFFFFFF;
F544::run(($l3 + 112) & 0xFFFFFFFF, $l7, $l5);
$l40 = 0;
do {
$t600 = __loadI64($l3 + 112);
$l12 = $t600;
$t601 = (((int)((($l12 & 255) === 0))) === 0);
if ($t601) { break 1; }
$l55 = 0;
$l34 = 0;
$l35 = 0;
$l14 = 0;
$l29 = 0;
break 3;
} while (false);
$l55 = 0;
$l34 = 0;
$l35 = 0;
$l14 = 0;
$l29 = 0;
$l38 = __shru64($l12, 32);
$t602 = ($l38 === 4294967295);
if ($t602) { break 2; }
$l4 = 4294967295;
do {
$t603 = __loadI64($l3 + 61904);
$l12 = $t603;
$t604 = !__ltu64($l5, $l12);
if ($t604) { break 1; }
$t605 = __loadI32($l3 + 61896);
$t606 = __loadI32((($t605 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 8);
$l4 = $t606;
} while (false);
$l56 = ($l38 & 0xFFFFFFFF);
$l30 = ($l24 + 144) & 0xFFFFFFFF;
$l31 = ($l24 + 216) & 0xFFFFFFFF;
$l32 = ($l24 + 200) & 0xFFFFFFFF;
$l41 = ($l24 + 184) & 0xFFFFFFFF;
$l42 = ($l24 + 168) & 0xFFFFFFFF;
$l57 = ($l3 + 51931) & 0xFFFFFFFF;
$l50 = 0;
$l55 = 0;
$l40 = 0;
$l34 = 0;
$l35 = 0;
$l14 = 0;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l10 = $l4;
$t607 = ($l10 === 4294967295);
if ($t607) { break 1; }
$l22 = $l10;
$t608 = ($l10 < $l9);
if ($t608) { break 10; }
$t609 = !__ltu64($l22, $l12);
if ($t609) { break 2; }
$t610 = __loadI32($l3 + 61896);
$l4 = ($t610 + (__mul32($l10, 28))) & 0xFFFFFFFF;
$t611 = __loadI328U($l4 + 26);
$t612 = ($t611 !== 1);
if ($t612) { break 10; }
$l26 = 0;
do {
$t613 = __loadI64($l3 + 61736);
$t614 = !__ltu64($l22, $t613);
if ($t614) { break 1; }
$t615 = __loadI32($l3 + 61728);
$t616 = __loadI32((($t615 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t616;
} while (false);
$t617 = __loadI64($l3 + 60656);
$t618 = !__ltu64($l26, $t617);
if ($t618) { break 3; }
$t619 = __loadI32($l3 + 60648);
$t620 = __loadI328U((($t619 + (__mul32($l26, 2936))) & 0xFFFFFFFF) + 2851);
$l5 = $t620;
$t621 = ($l5 === 20);
if ($t621) { break 10; }
__storeI64($l3 + 46728, 0);
__storeI64($l3 + 46720, 5);
__storeI32($l3 + 46716, 0);
__storeI32($l3 + 46712, 263840);
do {
$t622 = F545::run($l7, $l10, ($l3 + 46712) & 0xFFFFFFFF);
$t623 = $t622 & 1;
if ($t623) { break 1; }
$t624 = ($l5 === 12);
if ($t624) { break 1; }
__storeI64($l3 + 51104, 0);
__storeI64($l3 + 51096, 5);
__storeI32($l3 + 51092, 0);
__storeI32($l3 + 51088, 263055);
$t625 = F545::run($l7, $l10, ($l3 + 51088) & 0xFFFFFFFF);
$t626 = $t625 & 1;
if ($t626) { break 1; }
$t627 = ($l5 !== 10);
if ($t627) { break 11; }
} while (false);
$t628 = __loadI32($l4 + 4);
$l4 = $t628;
$l13 = 0;
$l25 = 0;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t629 = ($l4 === 4294967295);
if ($t629) { break 2; }
$l19 = $l4;
$t630 = !__ltu64($l19, $l12);
if ($t630) { break 6; }
do {
$t631 = __loadI32($l3 + 61896);
$l5 = __mul32($l4, 28);
$t632 = __loadI328U((($t631 + $l5) & 0xFFFFFFFF) + 26);
$t633 = ($t632 !== 1);
if ($t633) { break 1; }
__storeI64($l3 + 50536, 0);
__storeI64($l3 + 50528, 2);
__storeI32($l3 + 50524, 0);
__storeI32($l3 + 50520, 266018);
$t634 = F545::run($l7, $l4, ($l3 + 50520) & 0xFFFFFFFF);
$t635 = (($t634 & 1) === 0);
if ($t635) { break 1; }
do {
$t636 = __ltu64($l13, $l23);
if ($t636) { break 1; }
$t637 = ($l13 === -1);
if ($t637) { break 9; }
F68::run(($l3 + 96) & 0xFFFFFFFF, $l25, $l13, $l23, 4, 2174321669);
$t638 = __loadI32($l3 + 96);
$l25 = $t638;
$t639 = __loadI64($l3 + 104);
$l23 = $t639;
} while (false);
__storeI32((($l25 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$l13 = __add64($l13, 1);
$t640 = __loadI64($l3 + 61904);
$l12 = $t640;
} while (false);
$l4 = 4294967295;
$t641 = !__ltu64($l19, $l12);
if ($t641) { continue 1; }
$t642 = __loadI32($l3 + 61896);
$t643 = __loadI32((($t642 + $l5) & 0xFFFFFFFF) + 8);
$l4 = $t643;
continue 1;
}
} while (false);
__storeI64($l3 + 49360, $l43);
$l12 = 0;
__storeI64($l3 + 53864, 0);
__storeI64($l3 + 53872, 0);
__storeI64($l3 + 53880, 0);
$l27 = 0;
$l37 = 0;
do {
$l4 = (int)(($l13 === 0));
$t644 = $l4;
if ($t644) { break 1; }
F414::run(($l3 + 80) & 0xFFFFFFFF, 32, $l13, 2546488223);
$t645 = __loadI32($l3 + 80);
$l27 = $t645;
$t646 = __loadI64($l3 + 88);
$l37 = $t646;
} while (false);
$l28 = ($l4) ? 437376 : $l25;
__storeI64($l3 + 70616, 0);
__storeI64($l3 + 70608, 0);
__storeI64($l3 + 70600, 0);
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l28 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t647 = __loadI32($l3 + 60656);
$l11 = $t647;
$t648 = __loadI32($l3 + 60648);
$l6 = $t648;
$t649 = __loadI32($l3 + 61728);
$l20 = $t649;
$t650 = __loadI64($l3 + 61736);
$l21 = $t650;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l19 = $l12;
$t651 = ($l13 === $l19);
if ($t651) { break 1; }
$l4 = 0;
do {
$t652 = __loadI32($l5);
$l8 = $t652;
$t653 = !__ltu64($l8, $l21);
if ($t653) { break 1; }
$t654 = __loadI32((($l20 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t654;
} while (false);
$t655 = ($l4 < $l11);
if ($t655) { break 2; }
F41::run(1273244111, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t656 = __loadI64($l3 + 70616);
$t657 = ($t656 === 0);
if ($t657) { break 1; }
$t658 = __loadI6432U($l3 + 70600);
F70::run($t658);
} while (false);
do {
$t659 = __loadI64($l3 + 53880);
$t660 = ($t659 === 0);
if ($t660) { break 1; }
$t661 = __loadI6432U($l3 + 53864);
F70::run($t661);
} while (false);
do {
$t662 = ($l23 === 0);
if ($t662) { break 1; }
F70::run($l25);
} while (false);
do {
$t663 = ($l33 === 0);
if ($t663) { break 1; }
$t664 = ($l40 !== 0);
if ($t664) { break 1; }
$l40 = 0;
$t665 = __loadI328U($l24 + 284);
$t666 = ($t665 !== 1);
if ($t666) { break 1; }
$t667 = __loadI32($l3 + 61728);
$t668 = __loadI64($l3 + 61736);
$l12 = $t668;
$t669 = __loadI32($l3 + 60648);
$t670 = __loadI64($l3 + 60656);
F546::run(($l3 + 53864) & 0xFFFFFFFF, $l27, $l33, 0, $l43, (($l12 === 0)) ? 437376 : $t667, $l12, $t669, $t670, 0);
do {
$t671 = ($l34 === 0);
if ($t671) { break 1; }
F70::run($l50);
} while (false);
$t672 = __loadI64($l3 + 53880);
$l34 = $t672;
$t673 = __loadI64($l3 + 53872);
$l40 = $t673;
$t674 = __loadI32($l3 + 53868);
$l55 = $t674;
$t675 = __loadI32($l3 + 53864);
$l50 = $t675;
} while (false);
__storeI328($l57, 0);
__storeI3216($l3 + 51929, 0);
__storeI32($l3 + 51936, $l26);
__storeI32($l3 + 51932, $l10);
__storeI328($l3 + 51928, 1);
__storeI3216($l3 + 51940, 9);
__storeI64($l3 + 51920, $l37);
__storeI64($l3 + 51912, $l33);
__storeI32($l3 + 51908, 0);
__storeI32($l3 + 51904, $l27);
$t676 = __loadF64($l24 + 240);
$l17 = $t676;
$t677 = __loadF64($l24 + 248);
$l18 = $t677;
$t678 = __loadF64($l24 + 256);
$l15 = $t678;
$t679 = __loadF64($l24 + 264);
$l16 = $t679;
$t680 = __loadI328U($l24 + 285);
$l4 = $t680;
$t681 = __loadI328U($l24 + 284);
$l5 = $t681;
$t682 = __loadI32($l24 + 24);
$l8 = $t682;
$t683 = __loadI64($l24 + 32);
$l13 = $t683;
$t684 = __loadI32($l24 + 48);
$l11 = $t684;
$t685 = __loadI64($l24 + 56);
$l12 = $t685;
$t686 = __loadI32($l24 + 72);
$l6 = $t686;
$t687 = __loadI64($l24 + 80);
$l19 = $t687;
$t688 = __loadI32($l24 + 96);
$l20 = $t688;
$t689 = __loadI64($l24 + 104);
$l21 = $t689;
__storeI328($l3 + 58456, 0);
$t690 = (($l13 === 0)) ? 437376 : $l8;
$l8 = (($l12 === 0)) ? 437376 : $l11;
F547::run(($l3 + 72424) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, $l1, ($l3 + 51904) & 0xFFFFFFFF, $t690, $l13, $l8, $l12, $l8, $l12, 437376, 0, (($l19 === 0)) ? 437376 : $l6, $l19, 437376, 0, 437376, 0, 0, $l17, $l18, $l5, $l4, 0, 1, 0, (($l21 === 0)) ? 437376 : $l20, $l21, 437376, 0, $l42, $l41, $l32, $l31, $l15, $l16, $l30, ($l3 + 58456) & 0xFFFFFFFF, 0, 0);
do {
$t691 = __ltu64($l35, $l14);
if ($t691) { break 1; }
$t692 = ($l35 === -1);
if ($t692) { break 11; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l29, $l35, $l14, 104, 2174321669);
$t693 = __loadI32($l3 + 48);
$l29 = $t693;
$t694 = __loadI64($l3 + 56);
$l14 = $t694;
} while (false);
__copy($__bloodpdfEngineM, ($l29 + (__mul32((($l35 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l3 + 72424) & 0xFFFFFFFF, 104);
$l35 = __add64($l35, 1);
$t695 = __loadI64($l3 + 61904);
$l12 = $t695;
break 13;
} while (false);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l12 = __add64($l19, 1);
$l4 = ($l6 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t696 = __loadI328U($l4 + 2851);
$t697 = ($t696 === 20);
if ($t697) { continue 1; }
break;
}
F203::run(($l3 + 47584) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, $l8);
$t698 = __loadI32($l3 + 47584);
$l5 = $t698;
$t699 = __loadI64($l3 + 47592);
$l21 = $t699;
F548::run(($l3 + 76504) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, (($l21 === 0)) ? 437376 : $l5, $l21, $l33, __sub64($l13, $l19), ($l3 + 70600) & 0xFFFFFFFF, ($l3 + 49360) & 0xFFFFFFFF, ($l3 + 53864) & 0xFFFFFFFF);
do {
$t700 = __loadI64($l3 + 47600);
$t701 = ($t700 === 0);
if ($t701) { break 1; }
F70::run($l5);
} while (false);
$t702 = __loadI328U($l4 + 2857);
$l5 = $t702;
do {
$t703 = __ltu64($l33, $l37);
if ($t703) { break 1; }
$t704 = ($l33 === -1);
if ($t704) { break 8; }
F180::run(($l3 + 64) & 0xFFFFFFFF, $l27, $l33, $l37, 32, 2546488223);
$t705 = __loadI32($l3 + 64);
$l27 = $t705;
$t706 = __loadI64($l3 + 72);
$l37 = $t706;
} while (false);
$l4 = ($l27 + (((($l33 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t707 = __loadI64($l3 + 76520);
__storeI64($l4 + 16, $t707);
$t708 = __loadI64($l3 + 76512);
__storeI64($l4 + 8, $t708);
$t709 = __loadI64($l3 + 76504);
__storeI64($l4, $t709);
__storeI328($l4 + 28, (int)(($l5 === 2)));
__storeI32($l4 + 24, $l8);
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
$l5 = 4294967295;
do {
$t710 = !__ltu64($l38, $l12);
if ($t710) { break 1; }
$t711 = __loadI32($l3 + 61896);
$t712 = __loadI32((($t711 + (__mul32($l56, 28))) & 0xFFFFFFFF) + 8);
$l5 = $t712;
} while (false);
$l8 = (($l3 + 49952) & 0xFFFFFFFF) | 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l5;
$t713 = ($l4 === 4294967295);
if ($t713) { break 13; }
$l13 = $l4;
do {
$t714 = ($l4 < $l9);
if ($t714) { break 1; }
$t715 = !__ltu64($l13, $l12);
if ($t715) { break 9; }
$t716 = __loadI32($l3 + 61896);
$t717 = __loadI328U((($t716 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 26);
$t718 = ($t717 !== 1);
if ($t718) { break 1; }
$l5 = 0;
do {
$t719 = __loadI64($l3 + 61736);
$t720 = !__ltu64($l13, $t719);
if ($t720) { break 1; }
$t721 = __loadI32($l3 + 61728);
$t722 = __loadI32((($t721 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t722;
} while (false);
$t723 = __loadI64($l3 + 60656);
$t724 = !__ltu64($l5, $t723);
if ($t724) { break 10; }
$t725 = __loadI32($l3 + 60648);
$t726 = __loadI328U((($t725 + (__mul32($l5, 2936))) & 0xFFFFFFFF) + 2851);
$t727 = ($t726 === 20);
if ($t727) { break 1; }
__storeI64($l8, 0);
__storeI64($l8 + 8, 0);
__storeI32($l8 + 16, 0);
__storeI32($l3 + 49952, 309776);
__storeI64($l3 + 70600, 0);
__storeI64($l3 + 70608, 0);
__storeI64($l3 + 53880, 0);
__storeI64($l3 + 53872, 0);
__storeI64($l3 + 53864, 0);
F139::run(($l3 + 60392) & 0xFFFFFFFF, $l1, $l4, $l49, $l48, ($l3 + 49952) & 0xFFFFFFFF, 0, 0.0, ($l3 + 70600) & 0xFFFFFFFF, ($l3 + 53864) & 0xFFFFFFFF, ($l3 + 75456) & 0xFFFFFFFF);
$t728 = __loadI64($l3 + 49968);
$t729 = ($t728 < 1);
if ($t729) { break 1; }
F61::run(($l3 + 49952) & 0xFFFFFFFF);
} while (false);
$l5 = 4294967295;
$t730 = __loadI64($l3 + 61904);
$l12 = $t730;
$t731 = !__ltu64($l13, $l12);
if ($t731) { continue 1; }
$t732 = __loadI32($l3 + 61896);
$t733 = __loadI32((($t732 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8);
$l5 = $t733;
continue 1;
}
} while (false);
F41::run(1087160834, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1087160834, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1087160834, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1087160834, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1273244111, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1087160834, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1087160834, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1087160834, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 4294967295;
$t734 = !__ltu64($l22, $l12);
if ($t734) { continue 1; }
$t735 = __loadI32($l3 + 61896);
$t736 = __loadI32((($t735 + (__mul32($l10, 28))) & 0xFFFFFFFF) + 8);
$l4 = $t736;
continue 1;
}
} while (false);
F41::run(1087160834, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, ($l3 + 60392) & 0xFFFFFFFF, 3304);
F342::run(($l3 + 53864) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, $l46, $l51, $l52, $l53, $l47);
do {
do {
do {
do {
$t737 = ($l40 === 0);
if ($t737) { break 1; }
$t738 = __loadI64($l3 + 44080);
$l12 = $t738;
$t739 = !__ltu64($l36, $l12);
if ($t739) { break 3; }
$t740 = __loadI32($l3 + 44072);
$l4 = $t740;
do {
$t741 = __loadI64($l3 + 44088);
$t742 = ($t741 !== 0);
if ($t742) { break 1; }
__storeI64($l3 + 64936, 0);
__storeI64($l3 + 64952, 0);
__storeI64($l3 + 64944, $l12);
__storeI32($l3 + 64936, $l4);
F340::run(($l3 + 64936) & 0xFFFFFFFF, $l12, $l12, 2174321669);
$t743 = __loadI64($l3 + 64952);
__storeI64($l3 + 44088, $t743);
$t744 = __loadI64($l3 + 64944);
__storeI64($l3 + 44080, $t744);
$t745 = __loadI32($l3 + 64936);
$l4 = $t745;
__storeI32($l3 + 44072, $l4);
} while (false);
$l4 = ($l4 + (__mul32($l54, 288))) & 0xFFFFFFFF;
__storeI328($l4 + 287, 1);
do {
$t746 = __loadI64($l4 + 136);
$t747 = ($t746 === 0);
if ($t747) { break 1; }
$t748 = __loadI6432U($l4 + 120);
F70::run($t748);
} while (false);
__storeI64($l4 + 136, $l34);
__storeI64($l4 + 128, $l40);
__storeI32($l4 + 124, $l55);
__storeI32($l4 + 120, $l50);
break 2;
} while (false);
$t749 = ($l34 === 0);
if ($t749) { break 1; }
F70::run($l50);
} while (false);
$t750 = __loadI64($l3 + 75472);
$l19 = $t750;
$t751 = __loadI64($l3 + 75464);
$l22 = $t751;
$t752 = __loadI32($l3 + 75456);
$l8 = $t752;
$t753 = __loadI328U($l3 + 31968);
$l4 = $t753;
__copy($__bloodpdfEngineM, ($l3 + 60399) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 1880);
$t754 = ($l4 === 1);
if ($t754) { break 2; }
break 3;
} while (false);
F41::run(1087160834, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F343::run(($l3 + 31968) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 31968, 1);
__copy($__bloodpdfEngineM, (($l3 + 31968) & 0xFFFFFFFF) | 1, ($l3 + 60392) & 0xFFFFFFFF, 1887);
} while (false);
$t755 = __loadI64($l3 + 36704);
__storeI64($l3 + 37536, $t755);
$t756 = __loadI64($l3 + 36176);
__storeI64($l3 + 37336, $t756);
$t757 = __loadI64($l3 + 36152);
__storeI64($l3 + 37328, $t757);
$t758 = __loadI64($l3 + 36128);
__storeI64($l3 + 37320, $t758);
$t759 = __loadI64($l3 + 36104);
__storeI64($l3 + 37312, $t759);
$t760 = __loadI64($l3 + 36256);
__storeI64($l3 + 37304, $t760);
$t761 = __loadI64($l3 + 36248);
__storeI64($l3 + 37296, $t761);
$t762 = __loadI64($l3 + 36240);
__storeI64($l3 + 37288, $t762);
F348::run(($l3 + 31968) & 0xFFFFFFFF, $l1, $l47);
F543::run(($l3 + 31968) & 0xFFFFFFFF, $l2);
$l4 = ($l0 + 12816) & 0xFFFFFFFF;
do {
$t763 = __loadI328U($l3 + 31968);
$t764 = ($t763 === 0);
if ($t764) { break 1; }
$t765 = __loadI328U($l3 + 33848);
$t766 = __loadI328U($l3 + 33849);
F549::run($t765, $t766, $l4);
} while (false);
$l11 = ($l3 + 36024) & 0xFFFFFFFF;
F347::run(($l3 + 31968) & 0xFFFFFFFF, $l4);
$l9 = ($l3 + 37392) & 0xFFFFFFFF;
$l12 = $l35;
$l4 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t767 = ($l12 === 0);
if ($t767) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 42296) & 0xFFFFFFFF, $l4, 104);
do {
$t768 = ($l14 !== 0);
if ($t768) { break 1; }
F140::run(($l3 + 42296) & 0xFFFFFFFF);
} while (false);
$t769 = __loadF64($l3 + 37504);
$t770 = __loadF64($l3 + 42320);
__storeF64($l3 + 37504, $t769 + $t770);
$t771 = __loadI32($l3 + 37392);
$l5 = $t771;
do {
$t772 = __loadI64($l3 + 37400);
$l13 = $t772;
$t773 = __loadI64($l3 + 37408);
$l21 = $t773;
$t774 = __ltu64($l13, $l21);
if ($t774) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l5, $l13, $l21, 104, 3704791605);
__storeI64($l3 + 37392, 0);
$t775 = __loadI32($l3 + 32);
$l5 = $t775;
__storeI32($l3 + 37392, $l5);
$t776 = __loadI64($l3 + 40);
__storeI64($l3 + 37408, $t776);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l3 + 42296) & 0xFFFFFFFF, 104);
__storeI64($l3 + 37400, __add64($l13, 1));
$l12 = __add64($l12, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t777 = __loadI64(0 + 437080);
$l12 = $t777;
$l13 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l12 & -4294967296));
F142::run($l29, ($l29) ? ((($l14 === 0)) ? $l35 : 0) : $l35, $l14);
__storeI6432(0 + 437080, $l12);
do {
$t778 = __loadI64($l3 + 37400);
$t779 = ($t778 === 0);
if ($t779) { break 1; }
$t780 = F350::run(($l3 + 31968) & 0xFFFFFFFF);
$l17 = $t780;
do {
$t781 = __loadF64($l3 + 37504);
$t782 = (((int)(($t781 > ($l17 + (0.5))))) === 0);
if ($t782) { break 1; }
$t783 = __loadI328U($l3 + 37173);
$t784 = $t783 & 1;
if ($t784) { break 1; }
$t785 = __loadI64($l0 + 12800);
$t786 = F356::run(($l3 + 31968) & 0xFFFFFFFF, 0, 0, 0, $l1, $t785);
} while (false);
$t787 = __loadI32($l3 + 37392);
$t788 = __loadI64($l3 + 37400);
$l12 = $t788;
$t789 = __loadF64($l3 + 37480);
$t790 = __loadF64($l3 + 37488);
F550::run(($l3 + 31968) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t787, $l12, $t789, $t790, 1);
} while (false);
$t791 = __loadI64($l3 + 35696);
$t792 = __loadI32($l3 + 37268);
$l4 = $t792;
$t793 = !__ltu64($l4, $t791);
if ($t793) { break 2; }
do {
do {
$t794 = __loadI32($l3 + 35688);
$t795 = __loadI328U((($t794 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + 2899);
$t796 = $t795;
if ($t796) { break 1; }
$t797 = __loadF64($l3 + 37528);
$l17 = $t797;
break 2;
} while (false);
$t798 = __loadF64($l3 + 37096);
$t799 = __loadF64($l3 + 37528);
$l17 = $t799;
__storeF64($l3 + 37096, $t798 - $l17);
} while (false);
$t800 = __loadF64($l3 + 37080);
$l17 = $l17 + $t800;
__storeF64($l3 + 37080, $l17);
do {
$t801 = __loadI328U($l3 + 37601);
$t802 = ($t801 !== 1);
if ($t802) { break 1; }
$t803 = __loadF64($l3 + 37480);
$t804 = __loadI32($l3 + 37584);
$t805 = __loadF64($l3 + 37544);
$t806 = __loadI64($l3 + 37552);
$t807 = __loadI328U($l3 + 37603);
F551::run(($l3 + 31968) & 0xFFFFFFFF, ($l3 + 37184) & 0xFFFFFFFF, $t803, $t804, $t805, $l17, $t806, $t807, 1);
} while (false);
$t808 = __loadI64($l3 + 37432);
__storeI64($l3 + 58472, $t808);
$t809 = __loadI64($l3 + 37424);
__storeI64($l3 + 58464, $t809);
$t810 = __loadI64($l3 + 37416);
__storeI64($l3 + 58456, $t810);
__storeI64($l3 + 37416, 0);
__storeI64($l3 + 37424, 0);
__storeI64($l3 + 37432, 0);
$t811 = __loadF64($l3 + 37480);
F552::run(($l3 + 31968) & 0xFFFFFFFF, ($l3 + 58456) & 0xFFFFFFFF, $t811, 1);
do {
$t812 = __loadI328U($l3 + 37605);
$l4 = $t812;
$t813 = F387::run($l4);
$t814 = (($t813 & 1) === 0);
if ($t814) { break 1; }
F553::run(($l3 + 31968) & 0xFFFFFFFF, $l4);
} while (false);
do {
$t815 = __loadI328U($l3 + 31968);
$t816 = ($t815 !== 1);
if ($t816) { break 1; }
F343::run(($l3 + 31968) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 31968, 0);
$t817 = __loadI32($l0 + 12792);
$t818 = __loadI64($l0 + 12800);
$l13 = $t818;
$l5 = (($l13 === 0)) ? 437376 : $t817;
$l10 = ($l3 + 37344) & 0xFFFFFFFF;
$l12 = $l22;
$l4 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t819 = ($l12 === 0);
if ($t819) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 72424) & 0xFFFFFFFF, $l4, 104);
do {
$t820 = ($l19 !== 0);
if ($t820) { break 1; }
F140::run(($l3 + 72424) & 0xFFFFFFFF);
} while (false);
$t821 = __loadF64($l3 + 37464);
$t822 = __loadI32($l3 + 37344);
$t823 = __loadI64($l3 + 37352);
$l14 = $t823;
F383::run(($l3 + 31968) & 0xFFFFFFFF, ($l3 + 72424) & 0xFFFFFFFF, $t821, (($l14 === 0)) ? 437376 : $t822, $l14, $l1, $l5, $l13);
$t824 = __loadI32($l3 + 37344);
$t825 = __loadI64($l3 + 37352);
$l14 = $t825;
$t826 = __loadI6432U($l3 + 37136);
F390::run(($l3 + 31968) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t824, $l14, $l1, $l13, $t826);
$l12 = __add64($l12, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t827 = __loadI64(0 + 437080);
$l12 = $t827;
$l14 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l12 & -4294967296));
F142::run($l8, ($l8) ? ((($l19 === 0)) ? $l22 : 0) : $l22, $l19);
__storeI6432(0 + 437080, $l12);
$t828 = __loadI64($l3 + 36728);
$l12 = $t828;
$l14 = __add64($l12, -1);
$t829 = __ltu64($l12, $l14);
if ($t829) { break 3; }
$l4 = ($l3 + 36720) & 0xFFFFFFFF;
do {
$t830 = __ltu64($l12, 2);
if ($t830) { break 1; }
$t831 = __loadI64($l3 + 37120);
$t832 = __ltu64($l14, $t831);
if ($t832) { break 1; }
$t833 = __loadI32($l3 + 36720);
$l5 = ($t833 + (__mul32((($l14 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF;
$t834 = __loadI64((($l5 + 600) & 0xFFFFFFFF));
$t835 = ($t834 !== 0);
if ($t835) { break 1; }
$t836 = !__ltu64($l14, $l12);
if ($t836) { break 5; }
$t837 = __loadI328U($l5 + 892);
$t838 = $t837;
if ($t838) { break 1; }
F391::run(($l3 + 60392) & 0xFFFFFFFF, $l4);
do {
do {
$t839 = __loadI328U($l3 + 60392);
$t840 = $t839;
if ($t840) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 53864) & 0xFFFFFFFF, ($l3 + 60400) & 0xFFFFFFFF, 896);
break 2;
} while (false);
F392::run(($l3 + 53864) & 0xFFFFFFFF, ($l3 + 36576) & 0xFFFFFFFF, ($l3 + 35744) & 0xFFFFFFFF);
} while (false);
F393::run(($l3 + 53864) & 0xFFFFFFFF);
$t841 = __loadI64($l3 + 36728);
$l12 = $t841;
} while (false);
__storeI32($l3 + 37160, 0);
$t842 = __loadI32($l3 + 37344);
$t843 = __loadI64($l3 + 37352);
$l14 = $t843;
F390::run(($l3 + 31968) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t842, $l14, $l1, $l13, $l12);
F406::run(($l3 + 60392) & 0xFFFFFFFF);
F407::run($l46);
__copy($__bloodpdfEngineM, $l46, ($l3 + 60392) & 0xFFFFFFFF, 312);
F408::run(($l3 + 60392) & 0xFFFFFFFF);
$l1 = ($l3 + 36272) & 0xFFFFFFFF;
F409::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l3 + 60392) & 0xFFFFFFFF, 176);
F410::run(($l3 + 60392) & 0xFFFFFFFF);
F411::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 60392) & 0xFFFFFFFF, 248);
$t844 = __loadI32($l3 + 36696);
$t845 = __loadI64($l3 + 36704);
$t846 = __loadI64($l3 + 36712);
F412::run($t844, $t845, $t846);
__storeI64($l3 + 36712, 0);
__storeI64($l3 + 36704, 0);
__storeI64($l3 + 36696, 0);
$t847 = __loadI32($l3 + 36720);
$t848 = __loadI64($l3 + 36728);
$t849 = __loadI64($l3 + 36736);
F422::run($t847, $t848, $t849);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t850 = __loadI32($l3 + 37368);
$t851 = __loadI64($l3 + 37376);
$t852 = __loadI64($l3 + 37384);
F142::run($t850, $t851, $t852);
__storeI64($l3 + 37384, 0);
__storeI64($l3 + 37376, 0);
__storeI64($l3 + 37368, 0);
$t853 = __loadI32($l3 + 37392);
$t854 = __loadI64($l3 + 37400);
$t855 = __loadI64($l3 + 37408);
F142::run($t853, $t854, $t855);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
$t856 = __loadI32($l3 + 37344);
$t857 = __loadI64($l3 + 37352);
$t858 = __loadI64($l3 + 37360);
F142::run($t856, $t857, $t858);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
__copy($__bloodpdfEngineM, ($l3 + 11560) & 0xFFFFFFFF, ($l3 + 31968) & 0xFFFFFFFF, 5640);
do {
$t859 = __loadI328U($l0);
$t860 = ($t859 !== 1);
if ($t860) { break 1; }
F530::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l45, ($l3 + 11553) & 0xFFFFFFFF, 5647);
} while (false);
$l4 = ($l0 + 12840) & 0xFFFFFFFF;
do {
$t861 = __loadI64($l0 + 12856);
$t862 = ($t861 === 0);
if ($t862) { break 1; }
$t863 = __loadI6432U($l4);
F70::run($t863);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = 1;
__storeI328($l0 + 12906, 1);
F554::run(($l3 + 29864) & 0xFFFFFFFF);
break 6;
} while (false);
F41::run(1852395802, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1852395802, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1852395802, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F490::run($l24, $l23, $l33);
F439::run($l4, $l12, $l13);
$t864 = __loadI32($l3 + 51680);
$t865 = __loadI64($l3 + 51688);
$t866 = __loadI64($l3 + 51696);
F512::run($t864, $t865, $t866);
F489::run($l6, 0, $l21);
F509::run(($l3 + 76104) & 0xFFFFFFFF);
F477::run(($l3 + 68584) & 0xFFFFFFFF);
F517::run(($l3 + 68632) & 0xFFFFFFFF);
__storeI64($l3 + 42312, 0);
__storeI64($l3 + 42304, 32);
$l1 = 0;
__storeI32($l3 + 42300, 0);
__storeI32($l3 + 42296, 265832);
__storeI64($l3 + 51672, 0);
__storeI64($l3 + 51664, 17);
__storeI32($l3 + 51660, 0);
__storeI32($l3 + 51656, 306255);
F300::run(($l3 + 42296) & 0xFFFFFFFF, ($l3 + 51656) & 0xFFFFFFFF);
$t867 = __loadI32($l3 + 76184);
$l5 = $t867;
do {
$t868 = __loadI64($l3 + 76192);
$l12 = $t868;
$t869 = __loadI64($l3 + 76200);
$l14 = $t869;
$t870 = __ltu64($l12, $l14);
if ($t870) { break 1; }
F68::run(($l3 + 144) & 0xFFFFFFFF, $l5, $l12, $l14, 24, 847980841);
__storeI64($l3 + 76184, 0);
$t871 = __loadI32($l3 + 144);
$l5 = $t871;
__storeI32($l3 + 76184, $l5);
$t872 = __loadI64($l3 + 152);
$l14 = $t872;
__storeI64($l3 + 76200, $l14);
} while (false);
$l4 = ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t873 = __loadI64($l3 + 51672);
__storeI64($l4 + 16, $t873);
$t874 = __loadI64($l3 + 51664);
__storeI64($l4 + 8, $t874);
$t875 = __loadI64($l3 + 51656);
__storeI64($l4, $t875);
$l21 = __add64($l12, 1);
$l13 = 0;
$l12 = 0;
} while (false);
F499::run(($l3 + 51728) & 0xFFFFFFFF);
$l4 = ($l19 & 0xFFFFFFFF);
do {
$t876 = __loadI64($l0 + 12880);
$t877 = ($t876 === 0);
if ($t877) { break 1; }
$t878 = __loadI6432U($l0 + 12864);
F70::run($t878);
} while (false);
__storeI32($l0 + 12900, $l4);
__storeI64($l0 + 12880, $l12);
__storeI64($l0 + 12872, $l13);
__storeI32($l0 + 12868, 0);
__storeI32($l0 + 12864, $l1);
$l12 = $l21;
$l4 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t879 = ($l12 === 0);
if ($t879) { break 2; }
$t880 = __loadI64($l4 + 16);
__storeI64($l3 + 40688, $t880);
$t881 = __loadI64($l4 + 8);
__storeI64($l3 + 40680, $t881);
$t882 = __loadI64($l4);
__storeI64($l3 + 40672, $t882);
do {
$t883 = ($l14 !== 0);
if ($t883) { break 1; }
do {
$t884 = __loadI64($l3 + 40688);
$l13 = $t884;
$t885 = ($l13 > 0);
if ($t885) { break 1; }
$t886 = ($l13 !== -5764607523034234880);
if ($t886) { break 2; }
} while (false);
F179::run(($l3 + 40672) & 0xFFFFFFFF);
} while (false);
$t887 = __loadI32($l0 + 12816);
$l1 = $t887;
do {
$t888 = __loadI64($l0 + 12824);
$l13 = $t888;
$t889 = __loadI64($l0 + 12832);
$l19 = $t889;
$t890 = __ltu64($l13, $l19);
if ($t890) { break 1; }
F68::run(($l3 + 128) & 0xFFFFFFFF, $l1, $l13, $l19, 24, 192388959);
$t891 = __loadI32($l3 + 128);
$l1 = $t891;
$t892 = __loadI64($l3 + 136);
$l19 = $t892;
__storeI64($l0 + 12816, 0);
__storeI64($l0 + 12832, $l19);
__storeI32($l0 + 12816, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t893 = __loadI64($l3 + 40688);
__storeI64($l1 + 16, $t893);
$t894 = __loadI64($l3 + 40680);
__storeI64($l1 + 8, $t894);
$t895 = __loadI64($l3 + 40672);
__storeI64($l1, $t895);
__storeI64($l0 + 12824, __add64($l13, 1));
$l12 = __add64($l12, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = 0;
$t896 = __loadI64(0 + 437080);
$l12 = $t896;
$l13 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l12 & -4294967296));
F69::run($l5, ($l5) ? ((($l14 === 0)) ? $l21 : 0) : $l21, $l14);
__storeI328($l0 + 12906, 3);
__storeI6432(0 + 437080, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 76528) & 0xFFFFFFFF;
return $l4;
}
}
