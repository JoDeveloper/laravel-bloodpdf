<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F987 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 21552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
namespace\__zero24($l15 + 3864);
namespace\__storeI64($l15 + 3856, 0);
$l16 = (namespace\__loadI64($l2 + 8));
if ((($l16 !== 0))) { goto B42; }
$l13 = 0;
goto B41;
B42:
$l17 = ((($l15 + 21152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l18 = ((($l15 + 21128) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l19 = ($l15 + 7224) & 0xFFFFFFFF;
$l20 = ($l15 + 3832) & 0xFFFFFFFF;
$l21 = namespace\__divu64($l16, 3);
$l22 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B59; }
$l23 = (namespace\__loadI64($l2 + 16));
$l24 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B56; }
$l25 = (\is_int($v64 = 0 - $l22) ? $v64 : namespace\__sub64(0, $l22));
$l26 = ($l22 & 0xFFFFFFFF);
$l27 = namespace\__mul32($l26, 4294967216);
$l28 = (($l26 * 80) & 0xFFFFFFFF);
$l29 = namespace\__sub64(0, (((($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l16));
$l30 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l26 = ($l30 & 0xFFFFFFFF);
$l31 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l32 = namespace\__sub64(0, (((($l30 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l30));
$l33 = (namespace\__loadI32($l2));
$l34 = (($l26 * 80) & 0xFFFFFFFF);
$l35 = ($l33 + $l34) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = $l34;
$l30 = $l21;
if (((((\is_int($v64 = $l29 + $l30) ? $v64 : namespace\__add64($l29, $l30))) === -1))) { goto B90; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l25 + $l30) ? $v64 : namespace\__add64($l25, $l30))), 1)), $l24))) { goto B89; }
if (((((\is_int($v64 = $l32 + $l30) ? $v64 : namespace\__add64($l32, $l30))) === -1))) { goto B88; }
$l34 = ($l26 + 80) & 0xFFFFFFFF;
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l36 = (F2394::run(($l35 + $l27) & 0xFFFFFFFF, $l35));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
if (((($l36 & 1) === 0))) { continue 1; }
break;
}
if ((($l23 !== 0))) { goto B111; }
namespace\__store24($l15 + 624, 0, $l24, $l33);
F2395::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$l33 = (namespace\__loadI32($l15 + 624));
$l24 = (namespace\__loadI64($l15 + 632));
$l23 = (namespace\__loadI64($l15 + 640));
namespace\__store24($l2, $l23, $l24, $l33);
B111:
$l30 = (\is_int($v64 = $l30 + 2) ? $v64 : namespace\__add64($l30, 2));
$l35 = ($l33 + ((($l31 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l15 + 21256) & 0xFFFFFFFF, $l35, 80);
namespace\__storeI64($l35 + 4, 0);
namespace\__storeI32($l35, 1097744);
namespace\__storeI64($l35 + 12, 0);
namespace\__storeI32($l35 + 20, 0);
namespace\__storeI32($l35 + 24, 1097744);
namespace\__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B141; }
$l34 = (namespace\__loadI32($l2));
goto B85;
B141:
if ((!namespace\__ltu64(((\is_int($v64 = $l25 + $l21) ? $v64 : namespace\__add64($l25, $l21))), $l24))) { goto B87; }
$l34 = (namespace\__loadI32($l2));
if (((((F2394::run(((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF, ($l15 + 21256) & 0xFFFFFFFF)) & 1) === 0))) { goto B85; }
if ((($l23 !== 0))) { goto B155; }
namespace\__store24($l15 + 624, 0, $l24, $l34);
F2395::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$l34 = (namespace\__loadI32($l15 + 624));
$l24 = (namespace\__loadI64($l15 + 632));
$l23 = (namespace\__loadI64($l15 + 640));
namespace\__store24($l2, $l23, $l24, $l34);
B155:
$l35 = ((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l15 + 21176) & 0xFFFFFFFF, $l35, 80);
namespace\__storeI64((($l35 + 4) & 0xFFFFFFFF), 0);
namespace\__storeI32($l35, 1097744);
namespace\__storeI64((($l35 + 12) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l35 + 20) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l35 + 24) & 0xFFFFFFFF), 1097744);
namespace\__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
if ((!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B86; }
if ((($l23 !== 0))) { goto B184; }
namespace\__store24($l15 + 624, 0, $l24, $l34);
F2395::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$l34 = (namespace\__loadI32($l15 + 624));
$l24 = (namespace\__loadI64($l15 + 632));
$l23 = (namespace\__loadI64($l15 + 640));
namespace\__store24($l2, $l23, $l24, $l34);
B184:
$l21 = (\is_int($v64 = $l21 - $l22) ? $v64 : namespace\__sub64($l21, $l22));
$l35 = ($l34 + $l26) & 0xFFFFFFFF;
F993::run($l35);
namespace\__copy($__bloodpdfEngineM, $l35, ($l15 + 21176) & 0xFFFFFFFF, 80);
$l26 = ($l26 - $l28) & 0xFFFFFFFF;
continue 1;
}
B90:
$l22 = namespace\__divu64($l22, 3);
continue 2;
B89:
namespace\f48(438312298, 44);
namespace\__trap();
B88:
namespace\f48(438312298, 43);
namespace\__trap();
B87:
namespace\f48(438312298, 79);
namespace\__trap();
B86:
namespace\f48(438312298, 103);
namespace\__trap();
B85:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B226; }
if ((($l23 !== 0))) { goto B229; }
namespace\__store24($l15 + 624, 0, $l24, $l34);
F2395::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$l34 = (namespace\__loadI32($l15 + 624));
$l24 = (namespace\__loadI64($l15 + 632));
$l23 = (namespace\__loadI64($l15 + 640));
namespace\__store24($l2, $l23, $l24, $l34);
B229:
$l26 = ($l34 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
F993::run($l26);
namespace\__copy($__bloodpdfEngineM, $l26, ($l15 + 21256) & 0xFFFFFFFF, 80);
continue 1;
B226:
break;
}
break;
}
namespace\f48(438312298, 117);
namespace\__trap();
B59:
$l22 = namespace\__add64(((\is_int($v64 = $l22 * 3) ? $v64 : namespace\__mul64($l22, 3))), 1);
continue 1;
}
B56:
$l24 = (namespace\__loadI64($l3 + 152));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B265; }
$l34 = (namespace\__loadI32($l2));
$l25 = (namespace\__loadI64($l2 + 8));
$l31 = (namespace\__loadI32($l3 + 144));
$l28 = ($l31 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l28 + 27) & 0xFFFFFFFF))) !== 1))) { goto B264; }
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B264; }
namespace\__store24($l15 + 7192, 0, 118, 1085804);
$l35 = (namespace\f63(($l15 + 7192) & 0xFFFFFFFF, $l26));
if (((($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) <= namespace\__s32(4294967295)))) { goto B294; }
if ((($l35 >= 32))) { goto B293; }
$l35 = (1 << ($l35 & 31)) & 0xFFFFFFFF;
goto B291;
B294:
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t47 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t47;
if ((($l30 === 4))) { goto B292; }
if ((($l30 !== 12))) { goto B290; }
$t50 = namespace\__loadI32($l26);
if (((namespace\f21(($l35) ? $l26 : $t50, 1051352, 12)))) { goto B290; }
$l35 = 192;
goto B291;
B293:
F47::run(438312298, 154);
namespace\__trap();
B292:
$t53 = namespace\__loadI32($l26);
if ((((namespace\__loadI32((($l35) ? $l26 : $t53))) !== 1953394534))) { goto B290; }
$l35 = 249;
B291:
$l36 = ($l26 + 24) & 0xFFFFFFFF;
if (((F300::run($l36, 1235880)) & 1)) { goto B331; }
if (((((F300::run($l36, 1235952)) & 1) === 0))) { goto B330; }
B331:
$l35 = (namespace\__loadI328U($l0 + 3124)) & ($l35 ^ 4294967295);
goto B329;
B330:
$l35 = (namespace\__loadI328U($l0 + 3124)) | $l35;
B329:
namespace\__storeI328($l0 + 3124, $l35);
B290:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
B265:
namespace\f48(438312298, 132);
namespace\__trap();
B264:
namespace\__zero24($l15 + 21152);
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B362; }
if (((((namespace\f66($l26, 1241032)) & 1) === 0))) { goto B367; }
$l30 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l15 + 3952, $l30);
namespace\__storeI64($l15 + 3944, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l15 + 3936, (namespace\__loadI64($l26)));
if ((($l30 > 0))) { goto B379; }
if ((($l30 !== -5764607523034234880))) { goto B378; }
B379:
namespace\f73(($l15 + 3936) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l15 + 3952));
B378:
F1826::run(($l15 + 528) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, $l26, ($l26 + 24) & 0xFFFFFFFF);
$t71 = namespace\__loadI32($l15 + 3936);
$t72 = namespace\__loadI32($l15 + 3940);
$t73 = namespace\__loadI64($l15 + 3944);
$t74 = namespace\__loadI32($l15 + 528);
$t75 = namespace\__loadI32($l15 + 532);
$t76 = namespace\__loadI64($l15 + 536);
$t77 = namespace\__loadI64($l15 + 544);
F1653::run(($l15 + 21152) & 0xFFFFFFFF, $t71, $t72, $t73, $l30, $t74, $t75, $t76, $t77);
B367:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
B362:
$l35 = (namespace\__loadI32($l15 + 21152));
$l22 = (namespace\__loadI64($l15 + 21160));
$l37 = (int)(($l22 === 0));
if ((($l37 === 0))) { goto B407; }
$l21 = 0;
$l18 = $l17;
goto B406;
B407:
F1000::run($l5, $l4, $l35, $l22);
namespace\__zero24($l15 + 21128);
$l33 = ((($l15 + 20784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l15 + 21000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l15 + 20872) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l30 | 1;
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B433; }
$l26 = ($l35 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l15 + 3928, $l21);
namespace\__storeI64($l15 + 3920, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l15 + 3912, (namespace\__loadI64($l26)));
if ((($l21 > 0))) { goto B446; }
if ((($l21 !== -5764607523034234880))) { goto B445; }
B446:
namespace\f73(($l15 + 3912) & 0xFFFFFFFF);
B445:
$l21 = (namespace\__loadI64($l15 + 3928));
namespace\__storeI64($l15 + 21120, $l21);
$l32 = (namespace\__loadI64($l15 + 3920));
namespace\__storeI64($l15 + 21112, $l32);
$l23 = (namespace\__loadI64($l15 + 3912));
namespace\__storeI64($l15 + 21104, $l23);
namespace\__storeI64($l15 + 3888, $l23);
namespace\__storeI64($l15 + 3896, $l32);
namespace\__storeI64($l15 + 3904, $l21);
if ((($l21 > 0))) { goto B467; }
if ((($l21 !== -5764607523034234880))) { goto B466; }
B467:
namespace\f73(($l15 + 3888) & 0xFFFFFFFF);
B466:
namespace\f75(($l15 + 224) & 0xFFFFFFFF, 0, 0, 0, 24, 876624597);
$l21 = (namespace\__loadI64($l15 + 232));
$l26 = (namespace\__loadI32($l15 + 224));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l15 + 3896)));
namespace\__storeI64($l26, (namespace\__loadI64($l15 + 3888)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l15 + 3904)));
namespace\__storeI64($l15 + 21088, 1);
namespace\__storeI32($l15 + 21084, 0);
namespace\__storeI328($l15 + 21048, 0);
namespace\__storeI64($l15 + 21096, $l21);
namespace\__storeI32($l15 + 21080, $l26);
namespace\__storeI328($l15 + 21044, 0);
namespace\__storeI32($l15 + 21040, 0);
namespace\__storeI64($l15 + 21032, 0);
$l27 = ($l35 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
F1824::run(($l15 + 21000) & 0xFFFFFFFF, $l27, 1299072, 0, $l31, $l24, $l4, $l5, ($l15 + 21080) & 0xFFFFFFFF, ($l15 + 21048) & 0xFFFFFFFF, ($l15 + 21032) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l15 + 21048)) !== 1))) { goto B496; }
F1026::run(($l15 + 21048) & 0xFFFFFFFF);
B496:
namespace\f346($l26, 1, $l21);
if ((((namespace\__loadI328U($l15 + 21000)) === 0))) { goto B430; }
namespace\__storeI64($l15 + 20992, (namespace\__loadI64($l36 + 16)));
namespace\__storeI64($l15 + 20984, (namespace\__loadI64($l36 + 8)));
namespace\__storeI64($l15 + 20976, (namespace\__loadI64($l36)));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B512; }
if (((((F1393::run($l27)) & 1) === 0))) { goto B516; }
F1826::run(($l15 + 200) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, ($l15 + 3912) & 0xFFFFFFFF, ($l15 + 20976) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l15 + 216));
$l29 = (namespace\__loadI64($l15 + 208));
$l27 = (namespace\__loadI32($l15 + 204));
$l26 = (namespace\__loadI32($l15 + 200));
if ((((namespace\__loadI64($l15 + 20992)) < 1))) { goto B515; }
namespace\f64(($l15 + 20976) & 0xFFFFFFFF);
goto B515;
B516:
$l21 = (namespace\__loadI64($l15 + 20992));
$l29 = (namespace\__loadI64($l15 + 20984));
$l27 = (namespace\__loadI32($l15 + 20980));
$l26 = (namespace\__loadI32($l15 + 20976));
B515:
namespace\__storeI32($l15 + 20956, $l27);
namespace\__storeI32($l15 + 20952, $l26);
namespace\__storeI64($l15 + 20968, $l21);
namespace\__storeI64($l15 + 20960, $l29);
$l27 = (int)(($l21 < -6917529027641081856));
if ((((($l27) ? (((($l21 >> 56) & 255)) & 31) : $l29) !== 19))) { goto B548; }
if ((((namespace\f21(($l27) ? (($l15 + 20952) & 0xFFFFFFFF) : $l26, 1060714, 19)) === 0))) { goto B429; }
B548:
F998::run(($l15 + 20784) & 0xFFFFFFFF, $l5, ($l15 + 3912) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 20784)) === 0))) { goto B429; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 20872) & 0xFFFFFFFF, $l33, 80);
namespace\f65(($l15 + 176) & 0xFFFFFFFF, $l17);
namespace\__storeI64($l15 + 21424, (namespace\__loadI64($l15 + 192)));
namespace\__storeI64($l15 + 21416, (namespace\__loadI64($l15 + 184)));
namespace\__storeI64($l15 + 21408, (namespace\__loadI64($l15 + 176)));
F1655::run(($l15 + 152) & 0xFFFFFFFF, ($l15 + 21408) & 0xFFFFFFFF);
namespace\__storeI64($l15 + 21400, (namespace\__loadI64($l15 + 168)));
namespace\__storeI64($l15 + 21392, (namespace\__loadI64($l15 + 160)));
namespace\__storeI64($l15 + 21384, (namespace\__loadI64($l15 + 152)));
if ((((namespace\__loadI64($l15 + 21424)) < 1))) { goto B575; }
namespace\f64(($l15 + 21408) & 0xFFFFFFFF);
B575:
namespace\f65(($l15 + 128) & 0xFFFFFFFF, ($l15 + 21384) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l15 + 144));
$l29 = (namespace\__loadI64($l15 + 136));
$l27 = (namespace\__loadI32($l15 + 132));
$l26 = (namespace\__loadI32($l15 + 128));
if ((((namespace\__loadI64($l15 + 21400)) < 1))) { goto B590; }
namespace\f64(($l15 + 21384) & 0xFFFFFFFF);
B590:
namespace\__storeI32($l15 + 628, $l27);
namespace\__storeI32($l15 + 624, $l26);
namespace\__storeI64($l15 + 640, $l21);
namespace\__storeI64($l15 + 632, $l29);
$l27 = (int)(($l21 < -6917529027641081856));
$l29 = ($l27) ? (((($l21 >> 56) & 255)) & 31) : $l29;
if ((((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B602; }
$t137 = ($l29 & 0xFFFFFFFF);
if ($t137 === 0) { goto B601; } elseif ($t137 === 1) { goto B607; } else { goto B601; }
B607:
if ((((namespace\__loadI328U((($l27) ? (($l15 + 624) & 0xFFFFFFFF) : $l26))) === 42))) { goto B601; }
B602:
F1024::run(($l15 + 10768) & 0xFFFFFFFF, ($l15 + 624) & 0xFFFFFFFF, 124);
if ((((namespace\__loadI64($l15 + 640)) < 1))) { goto B616; }
namespace\f64(($l15 + 624) & 0xFFFFFFFF);
B616:
$l32 = 0;
$l38 = (namespace\__loadI64($l15 + 10784));
$l23 = (namespace\__loadI64($l15 + 10776));
$l27 = (namespace\__loadI32($l15 + 10768));
goto B600;
B601:
$l26 = 1;
if ((($l21 < 1))) { goto B431; }
namespace\f64(($l15 + 624) & 0xFFFFFFFF);
goto B431;
B600:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === $l23))) { goto B645; }
namespace\f65(($l15 + 104) & 0xFFFFFFFF, ($l27 + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l15 + 120));
namespace\__storeI64($l15 + 21544, $l21);
$l29 = (namespace\__loadI64($l15 + 112));
namespace\__storeI64($l15 + 21536, $l29);
namespace\__storeI64($l15 + 21528, (namespace\__loadI64($l15 + 104)));
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((((namespace\f885(($l15 + 21528) & 0xFFFFFFFF, 1236120)) & 1) === 0))) { goto B659; }
$l21 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l29;
$l29 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
if (((($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B644; }
namespace\f67(($l15 + 32) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
$l21 = (namespace\__loadI64($l15 + 48));
$l29 = (namespace\__loadI64($l15 + 40));
$l26 = (namespace\__loadI32($l15 + 36));
$l39 = (namespace\__loadI32($l15 + 32));
if ((((namespace\__loadI64($l15 + 21544)) < 1))) { goto B676; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B676:
namespace\__storeI64($l15 + 21376, $l21);
namespace\__storeI64($l15 + 21368, $l29);
namespace\__storeI32($l15 + 21364, $l26);
namespace\__storeI32($l15 + 21360, $l39);
namespace\f65(($l15 + 8) & 0xFFFFFFFF, ($l15 + 21360) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l15 + 24));
$l29 = (namespace\__loadI64($l15 + 16));
$l26 = (namespace\__loadI32($l15 + 12));
$l39 = (namespace\__loadI32($l15 + 8));
if ((((namespace\__loadI64($l15 + 21376)) < 1))) { goto B695; }
namespace\f64(($l15 + 21360) & 0xFFFFFFFF);
B695:
namespace\__storeI64($l15 + 21520, $l21);
namespace\__storeI64($l15 + 21512, $l29);
namespace\__storeI32($l15 + 21508, $l26);
namespace\__storeI32($l15 + 21504, $l39);
namespace\f931(($l15 + 21480) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF);
$l39 = (namespace\__loadI32($l15 + 21480));
$l29 = (namespace\__loadI64($l15 + 21488));
if ((($l29 === 0))) { goto B658; }
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
$l16 = (namespace\__loadI64($l15 + 21496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l29 === $l21))) { goto B716; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
if (((F2396::run(($l15 + 21504) & 0xFFFFFFFF, $l26, $l8, $l9)) & 1)) { continue 1; }
break;
}
namespace\f346($l39, $l29, $l16);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 21520)) < 1))) { continue 1; }
goto B642;
B716:
namespace\f346($l39, $l29, $l16);
if ((((namespace\__loadI64($l15 + 21520)) < 1))) { goto B432; }
namespace\f64(($l15 + 21504) & 0xFFFFFFFF);
goto B432;
B659:
if (((namespace\f885(($l15 + 21528) & 0xFFFFFFFF, 1240768)) & 1)) { goto B643; }
$l26 = (F2396::run(($l15 + 21528) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, $l8, $l9));
if ((((namespace\__loadI64($l15 + 21544)) >= 1))) { goto B640; }
goto B639;
B658:
$t181 = namespace\__loadI64($l15 + 21496);
namespace\f346($l39, 0, $t181);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 21520)) < 1))) { continue 1; }
goto B642;
B645:
namespace\f346($l27, $l23, $l38);
$l26 = 0;
goto B431;
B644:
namespace\f45(846447083, 35);
namespace\__trap();
B643:
$l21 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l29;
$l29 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
if (((($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B641; }
namespace\f67(($l15 + 80) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
$l21 = (namespace\__loadI64($l15 + 96));
$l29 = (namespace\__loadI64($l15 + 88));
$l26 = (namespace\__loadI32($l15 + 84));
$l39 = (namespace\__loadI32($l15 + 80));
if ((((namespace\__loadI64($l15 + 21544)) < 1))) { goto B780; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B780:
namespace\__storeI64($l15 + 21352, $l21);
namespace\__storeI64($l15 + 21344, $l29);
namespace\__storeI32($l15 + 21340, $l26);
namespace\__storeI32($l15 + 21336, $l39);
namespace\f65(($l15 + 56) & 0xFFFFFFFF, ($l15 + 21336) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l15 + 72));
$l29 = (namespace\__loadI64($l15 + 64));
$l26 = (namespace\__loadI32($l15 + 60));
$l39 = (namespace\__loadI32($l15 + 56));
if ((((namespace\__loadI64($l15 + 21352)) < 1))) { goto B799; }
namespace\f64(($l15 + 21336) & 0xFFFFFFFF);
B799:
namespace\__storeI64($l15 + 21472, $l21);
namespace\__storeI64($l15 + 21464, $l29);
namespace\__storeI32($l15 + 21460, $l26);
namespace\__storeI32($l15 + 21456, $l39);
F1024::run(($l15 + 21432) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, 44);
$l39 = (namespace\__loadI32($l15 + 21432));
$l29 = (namespace\__loadI64($l15 + 21440));
if (((((int)(($l29 === 0))) === 0))) { goto B812; }
$t200 = namespace\__loadI64($l15 + 21448);
namespace\f346($l39, 0, $t200);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 21472)) >= 1))) { goto B642; }
continue 1;
B812:
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
$l16 = (namespace\__loadI64($l15 + 21448));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l29 === $l21))) { goto B829; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
if (((F2396::run(($l15 + 21456) & 0xFFFFFFFF, $l26, $l8, $l9)) & 1)) { continue 1; }
break;
}
namespace\f346($l39, $l29, $l16);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 21472)) < 1))) { continue 1; }
goto B642;
B829:
namespace\f346($l39, $l29, $l16);
if ((((namespace\__loadI64($l15 + 21472)) < 1))) { goto B432; }
namespace\f64(($l15 + 21456) & 0xFFFFFFFF);
goto B432;
B642:
namespace\f64($l26);
continue 1;
B641:
namespace\f45(846447083, 75);
namespace\__trap();
B640:
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B639:
if (((($l26 & 1) === 0))) { continue 1; }
goto B432;
}
B512:
namespace\f48(438312298, 294);
namespace\__trap();
B433:
namespace\f346(0, 0, 0);
$t212 = namespace\__loadI64($l15 + 21168);
namespace\f346($l35, $l22, $t212);
$l35 = (namespace\__loadI32($l15 + 21128));
$l21 = (namespace\__loadI64($l15 + 21136));
F1000::run($l5, $l4, (($l21 === 0)) ? 1299072 : $l35, $l21);
goto B406;
B432:
namespace\f346($l27, $l23, $l38);
$l26 = 1;
B431:
F970::run(($l15 + 20872) & 0xFFFFFFFF);
if (($l26)) { goto B429; }
if ((((namespace\__loadI64($l15 + 20968)) < 1))) { goto B430; }
namespace\f64(($l15 + 20952) & 0xFFFFFFFF);
B430:
F998::run(($l15 + 20672) & 0xFFFFFFFF, $l5, ($l15 + 21104) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 20672)) === 0))) { goto B428; }
F2397::run(($l15 + 20672) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 21120)) < 1))) { goto B427; }
namespace\f64(($l15 + 21104) & 0xFFFFFFFF);
goto B427;
B429:
namespace\__storeI64($l15 + 20776, (namespace\__loadI64($l15 + 20968)));
namespace\__storeI64($l15 + 20768, (namespace\__loadI64($l15 + 20960)));
namespace\__storeI64($l15 + 20760, (namespace\__loadI64($l15 + 20952)));
$l26 = (namespace\f74(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l15 + 21120)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l15 + 21112)));
namespace\__storeI64($l26, (namespace\__loadI64($l15 + 21104)));
$l26 = (namespace\f74(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l15 + 20776)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l15 + 20768)));
namespace\__storeI64($l26, (namespace\__loadI64($l15 + 20760)));
goto B427;
B428:
$l26 = (namespace\f74(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l15 + 21120)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l15 + 21112)));
namespace\__storeI64($l26, (namespace\__loadI64($l15 + 21104)));
$l26 = (namespace\f281(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597));
namespace\__store24($l26, 0, 19, 1060714);
$t238 = namespace\__loadI64($l15 + 21136);
namespace\__storeI64($l15 + 21136, (\is_int($v64 = $t238 + 1) ? $v64 : namespace\__add64($t238, 1)));
B427:
$l30 = (\is_int($v64 = $l30 + 2) ? $v64 : namespace\__add64($l30, 2));
continue 1;
}
B406:
$t239 = namespace\__loadI64($l18);
namespace\f346($l35, $l21, $t239);
if (((($l13 & 1) === 0))) { goto B950; }
if ((((namespace\__loadI328U((($l28 + 27) & 0xFFFFFFFF))) !== 1))) { goto B950; }
$l35 = ((($l15 + 3760) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B950; }
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t245 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t245;
if ((($l30 === 9))) { goto B966; }
if ((($l30 !== 3))) { goto B965; }
$t248 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t248, 1055886, 3)))) { goto B965; }
goto B964;
B966:
$t251 = namespace\__loadI32($l26);
if ((((namespace\f21(($l31) ? $l26 : $t251, 1059136, 9)) === 0))) { goto B964; }
B965:
namespace\__store24($l15 + 7168, 0, 400, 1074754);
if (((((namespace\f386(($l15 + 7168) & 0xFFFFFFFF, $l26)) & 1) === 0))) { goto B963; }
B964:
$l31 = ($l26 + 24) & 0xFFFFFFFF;
if (((F1393::run($l31)) & 1)) { goto B996; }
$l30 = (namespace\__loadI64($l31 + 16));
namespace\__storeI64($l15 + 20640, $l30);
namespace\__storeI64($l15 + 20632, (namespace\__loadI64($l31 + 8)));
namespace\__storeI64($l15 + 20624, (namespace\__loadI64($l31)));
if ((($l30 > 0))) { goto B1008; }
if ((($l30 !== -5764607523034234880))) { goto B995; }
B1008:
namespace\f73(($l15 + 20624) & 0xFFFFFFFF);
goto B995;
B996:
F2398::run(($l15 + 3856) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
if (((namespace\__loadI328U($l15 + 3856)))) { goto B1019; }
$l30 = 0;
$l24 = 5;
$l31 = 0;
$l36 = 1052048;
goto B1018;
B1019:
$l30 = (namespace\__loadI64($l15 + 3880));
$l24 = (namespace\__loadI64($l15 + 3872));
$l31 = (namespace\__loadI32($l15 + 3868));
$l36 = (namespace\__loadI32($l15 + 3864));
B1018:
namespace\__zero24($l15 + 3864);
namespace\__storeI64($l15 + 3856, 0);
namespace\__storeI64($l15 + 20664, $l30);
namespace\__storeI64($l15 + 20656, $l24);
namespace\__storeI32($l15 + 20652, $l31);
namespace\__storeI32($l15 + 20648, $l36);
if (((((namespace\f343(($l15 + 20648) & 0xFFFFFFFF, 1236072)) & 1) === 0))) { goto B1047; }
if (((((namespace\f386(1235688, $l26)) & 1) === 0))) { goto B1046; }
B1047:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l26 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l26)));
$l30 = (namespace\__loadI64($l15 + 3848));
if ((($l30 > 0))) { goto B1062; }
if ((($l30 !== -5764607523034234880))) { goto B1061; }
B1062:
namespace\f73($l20);
B1061:
namespace\__store24($l15 + 3808, 0, 5, 1089969);
$t279 = namespace\f74($l12, 48, 876624597);
namespace\__copy($__bloodpdfEngineM, $t279, ($l15 + 3808) & 0xFFFFFFFF, 48);
B1046:
namespace\__storeI64($l15 + 20640, (namespace\__loadI64($l15 + 20664)));
namespace\__storeI64($l15 + 20632, (namespace\__loadI64($l15 + 20656)));
namespace\__storeI64($l15 + 20624, (namespace\__loadI64($l15 + 20648)));
B995:
$l30 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l15 + 3776, $l30);
namespace\__storeI64($l15 + 3768, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l15 + 3760, (namespace\__loadI64($l26)));
if ((($l30 > 0))) { goto B1094; }
if ((($l30 !== -5764607523034234880))) { goto B1093; }
B1094:
namespace\f73(($l15 + 3760) & 0xFFFFFFFF);
B1093:
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l15 + 20640)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l15 + 20632)));
namespace\__storeI64($l35, (namespace\__loadI64($l15 + 20624)));
$t291 = namespace\f74($l12, 48, 876624597);
namespace\__copy($__bloodpdfEngineM, $t291, ($l15 + 3760) & 0xFFFFFFFF, 48);
B963:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
B950:
$l13 = (int)(($l22 !== 0));
$l35 = 0;
namespace\__storeI328($l15 + 17488, 0);
namespace\__storeI64($l15 + 17432, 0);
namespace\__storeF64($l15 + 17408, $l9);
namespace\__storeF64($l15 + 17400, $l8);
namespace\__storeF64($l15 + 17392, $l6);
namespace\__storeI64($l15 + 17440, 0);
namespace\__storeI328($l15 + 17480, 0);
namespace\__storeF64($l15 + 17472, $l11);
namespace\__storeF64($l15 + 17464, $l10);
namespace\__storeF64($l15 + 17456, $l7);
$l40 = (namespace\__loadF64($l1 + 2808));
namespace\__storeF64($l15 + 17416, $l40);
namespace\__storeF64($l15 + 17384, $l40);
namespace\__storeF64($l15 + 17424, $l40 * (0.5));
$l41 = (namespace\__loadF64($l1 + 2816));
$l42 = (namespace\__loadI328U($l1 + 3050));
$l43 = ($l42) ? ($l40 * $l41) : $l41;
namespace\__storeF64($l15 + 17448, $l43);
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1140; }
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t297 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
if ((((($l31) ? (((($l30 >> 56) & 255)) & 31) : $t297) !== 12))) { goto B1145; }
$t299 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t299, 1058381, 12)))) { goto B1145; }
$t302 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t303 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t302, $t303, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
B1145:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
B1140:
$t304 = namespace\__loadI32($l0 + 1952);
$l21 = (namespace\__loadI64($l0 + 1960));
$l20 = (F2400::run((($l21 === 0)) ? 1299072 : $t304, $l21));
namespace\__storeI328($l15 + 17480, $l20 & 1);
$l28 = ($l0 + 1952) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l21 === 0))) === 0))) { goto B1178; }
$l26 = 0;
goto B1175;
B1178:
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t309 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
if ((((($l35) ? (((($l30 >> 56) & 255)) & 31) : $t309) !== 9))) { goto B1185; }
$t311 = namespace\__loadI32($l26);
if ((((namespace\f21(($l35) ? $l26 : $t311, 1057286, 9)) === 0))) { goto B1184; }
B1185:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
B1184:
break;
}
namespace\__copy($__bloodpdfEngineM, $l19, $l0, 3128);
F136::run($l19);
$l26 = 1;
B1175:
namespace\__storeI328($l15 + 7216, $l26);
namespace\__copy($__bloodpdfEngineM, ($l15 + 14248) & 0xFFFFFFFF, ($l15 + 7216) & 0xFFFFFFFF, 3136);
$l18 = (($l25 === 0)) ? 1299072 : $l34;
$l27 = ((($l15 + 14216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = (($l15 + 4008) & 0xFFFFFFFF) | 1;
$l39 = ($l15 + 631) & 0xFFFFFFFF;
$l33 = (namespace\__loadI328U($l15 + 14248));
$l12 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = 0;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1224; }
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t317 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l24 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t317;
$l30 = (\is_int($v64 = $l24 + -3) ? $v64 : namespace\__add64($l24, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1228; }
$t319 = ($l30 & 0xFFFFFFFF);
if ($t319 === 0) { goto B1238; } elseif ($t319 === 1) { goto B1239; } else { goto B1238; }
B1239:
$t320 = namespace\__loadI32($l26);
if ((((namespace\__loadI32((($l31) ? $l26 : $t320))) !== 1953394534))) { goto B1228; }
goto B1227;
B1238:
$t323 = namespace\__loadI32($l26);
if ((((namespace\f21(($l31) ? $l26 : $t323, 1055886, 3)) === 0))) { goto B1223; }
B1228:
if (((((F2401::run($l26)) & 1) === 0))) { goto B1222; }
if ((($l24 !== 12))) { goto B1227; }
$t329 = namespace\__loadI32($l26);
if ((((namespace\f21(($l31) ? $l26 : $t329, 1058381, 12)) === 0))) { goto B1222; }
B1227:
$t332 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t333 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t332, $t333, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
goto B1222;
B1224:
$t334 = namespace\__loadI32($l0 + 1952);
$l21 = (namespace\__loadI64($l0 + 1960));
$l26 = (F2400::run((($l21 === 0)) ? 1299072 : $t334, $l21));
$l35 = $l26 & 1;
if (((($l12 & 1) === 0))) { goto B1278; }
if ((((($l26 ^ $l20) & 1) === 0))) { goto B1277; }
if (((($l33 & 255) === 0))) { goto B1276; }
namespace\f860($l0);
namespace\__copy($__bloodpdfEngineM, $l0, $l19, 3128);
namespace\__storeI328($l15 + 17480, $l35);
$l33 = 0;
$l20 = $l26;
$l12 = 0;
continue 2;
B1278:
namespace\__storeI328($l15 + 14248, $l33);
if (((($l33 & 255) !== 1))) { goto B1275; }
F2402::run(($l15 + 14248) & 0xFFFFFFFF);
goto B1275;
B1277:
namespace\__storeI328($l15 + 14248, $l33);
if (((($l33 & 255) !== 1))) { goto B1275; }
F2402::run(($l15 + 14248) & 0xFFFFFFFF);
goto B1275;
B1276:
namespace\__storeI328($l15 + 14248, 0);
B1275:
namespace\__storeI328($l15 + 17480, $l35);
if (($l37)) { goto B1315; }
if ((((namespace\__loadI64($l5 + 240)) === 0))) { goto B1315; }
F604::run(($l15 + 464) & 0xFFFFFFFF, $l5, $l4);
$l21 = (namespace\__loadI64($l15 + 464));
if (((($l21 & 255) !== 1))) { goto B1315; }
$l21 = (($l21 >> 32) & 4294967295);
$t347 = namespace\__loadI64($l5 + 168);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t347 ^ \PHP_INT_MIN)))) { goto B1312; }
$t349 = namespace\__loadI64($l5 + 192);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t349 ^ \PHP_INT_MIN)))) { goto B1311; }
$t351 = namespace\__loadI32($l5 + 160);
$l35 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l26 = (namespace\__loadI32((($t351 + $l35) & 0xFFFFFFFF)));
$l29 = $l26;
namespace\__storeI64($l15 + 11016, 0);
namespace\__storeI64($l15 + 11024, 0);
namespace\__storeI64($l15 + 11032, 0);
$l26 = (($l26 * 24) & 0xFFFFFFFF);
$l22 = (namespace\__loadI6432U((((namespace\__loadI32($l5 + 184)) + $l35) & 0xFFFFFFFF)));
$l34 = ($l15 + 10832) & 0xFFFFFFFF;
$l36 = (($l15 + 10800) & 0xFFFFFFFF) | 4;
$l31 = ((($l15 + 10912) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = 0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1))), $l22))) { goto B1350; }
$l25 = (\is_int($v64 = $l29 + $l21) ? $v64 : namespace\__add64($l29, $l21));
$l24 = (namespace\__loadI64($l5 + 216));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B1313; }
$l35 = ((namespace\__loadI32($l5 + 208)) + $l26) & 0xFFFFFFFF;
namespace\__storeI64($l15 + 600, (namespace\__loadI64($l35)));
namespace\__storeI64($l15 + 608, (namespace\__loadI64($l35 + 8)));
$l30 = (namespace\__loadI64($l35 + 16));
namespace\__storeI64($l15 + 616, $l30);
if ((($l30 > 0))) { goto B1370; }
if ((($l30 !== -5764607523034234880))) { goto B1369; }
B1370:
namespace\f73(($l15 + 600) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l5 + 216));
B1369:
if ((!namespace\__ltu64(((\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1))), $l24))) { goto B1314; }
$l35 = ((namespace\__loadI32($l5 + 208)) + $l26) & 0xFFFFFFFF;
namespace\__storeI64($l15 + 576, (namespace\__loadI64((($l35 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l15 + 584, (namespace\__loadI64((($l35 + 32) & 0xFFFFFFFF))));
$l30 = (namespace\__loadI64((($l35 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l15 + 592, $l30);
if ((($l30 > 0))) { goto B1392; }
if ((($l30 !== -5764607523034234880))) { goto B1391; }
B1392:
namespace\f73(($l15 + 576) & 0xFFFFFFFF);
B1391:
namespace\__storeI64($l15 + 11008, (namespace\__loadI64($l15 + 592)));
namespace\__storeI64($l15 + 11000, (namespace\__loadI64($l15 + 584)));
namespace\__storeI64($l15 + 10992, (namespace\__loadI64($l15 + 576)));
F998::run(($l15 + 10824) & 0xFFFFFFFF, $l5, ($l15 + 600) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 10824)) === 0))) { goto B1407; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 10912) & 0xFFFFFFFF, $l34, 80);
if (((((namespace\f343($l31, 1236048)) & 1) === 0))) { goto B1413; }
F970::run($l34);
goto B1412;
B1413:
$l35 = (namespace\f343($l31, 1236000));
F970::run($l34);
if (((($l35 & 1) === 0))) { goto B1407; }
B1412:
$l44 = (namespace\__loadF64($l0 + 2808));
$l45 = (namespace\__loadF64($l0 + 2816));
$t383 = namespace\__loadI328U($l0 + 3050);
F1235::run(($l15 + 624) & 0xFFFFFFFF, ($l15 + 10992) & 0xFFFFFFFF, $l44, $l6, $l8, $l9, $l44 * (0.5), ($t383) ? ($l44 * $l45) : $l45, $l7, $l10, $l11, 0.0, 0.0);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1407; }
if ((((namespace\__loadI328U($l15 + 648)) !== 1))) { goto B1407; }
$l44 = (namespace\__loadF64($l15 + 632));
namespace\__storeI64($l36, 0);
namespace\__storeI64($l36 + 8, 0);
namespace\__storeI32($l36 + 16, 0);
namespace\__storeI32($l15 + 10800, 1097744);
F2145::run(($l15 + 440) & 0xFFFFFFFF, $l44);
namespace\__storeI64($l15 + 4000, (namespace\__loadI64($l15 + 456)));
namespace\__storeI64($l15 + 3992, (namespace\__loadI64($l15 + 448)));
namespace\__storeI64($l15 + 3984, (namespace\__loadI64($l15 + 440)));
namespace\f192(($l15 + 3984) & 0xFFFFFFFF, ($l15 + 10800) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 4000)) < 1))) { goto B1452; }
namespace\f64(($l15 + 3984) & 0xFFFFFFFF);
B1452:
namespace\f187(($l15 + 10800) & 0xFFFFFFFF, 1050877, 2, 876624597);
if ((((namespace\__loadI64($l15 + 11008)) < 1))) { goto B1459; }
namespace\f64(($l15 + 10992) & 0xFFFFFFFF);
B1459:
namespace\__storeI64($l15 + 11008, (namespace\__loadI64($l15 + 10816)));
namespace\__storeI64($l15 + 11000, (namespace\__loadI64($l15 + 10808)));
namespace\__storeI64($l15 + 10992, (namespace\__loadI64($l15 + 10800)));
$l27 = 1;
B1407:
$l35 = (namespace\f74(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597));
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l15 + 616)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l15 + 608)));
namespace\__storeI64($l35, (namespace\__loadI64($l15 + 600)));
namespace\__storeI64($l15 + 552, (namespace\__loadI64($l15 + 10992)));
namespace\__storeI64($l15 + 560, (namespace\__loadI64($l15 + 11000)));
namespace\__storeI64($l15 + 568, (namespace\__loadI64($l15 + 11008)));
$l35 = (namespace\f74(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597));
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l15 + 568)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l15 + 560)));
namespace\__storeI64($l35, (namespace\__loadI64($l15 + 552)));
$l26 = ($l26 + 48) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
continue 1;
}
B1350:
$l21 = (namespace\__loadI64($l15 + 11024));
$l26 = (namespace\__loadI32($l15 + 11016));
if (((($l27 & 1) === 0))) { goto B1504; }
F1000::run($l5, $l4, (($l21 === 0)) ? 1299072 : $l26, $l21);
B1504:
$t413 = namespace\__loadI64($l15 + 11032);
namespace\f346($l26, $l21, $t413);
$l34 = (namespace\__loadI32($l2));
$l25 = (namespace\__loadI64($l2 + 8));
B1315:
$l33 = (($l25 === 0)) ? 1299072 : $l34;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l32;
if ((($l29 === $l25))) { goto B1310; }
$l32 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l26 = ($l33 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
if (((namespace\f66($l26, 1241032)) & 1)) { continue 1; }
$l21 = (namespace\__loadI64($l26 + 40));
$t420 = namespace\__loadI64($l26 + 32);
$l2 = (int)(($l21 < -6917529027641081856));
$l22 = ($l2) ? (((($l21 >> 56) & 255)) & 31) : $t420;
$l24 = namespace\__add64(((((2 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : 2), -2);
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$l21 = 0;
$l35 = 3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l21;
$l21 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l24 === $l30))) { continue 2; }
$t422 = namespace\__loadI32($l31);
$l26 = ((($l2) ? $l31 : $t422) + $l35) & 0xFFFFFFFF;
$l36 = (namespace\__loadI328U((($l26 + 4294967295) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI328U((($l26 + 4294967294) & 0xFFFFFFFF)));
$t425 = (($l27 & 223) + 4294967229) & 0xFFFFFFFF;
if ($t425 === 0) { goto B1550; } elseif ($t425 === 1) { goto B1548; } elseif ($t425 === 2) { goto B1551; } else { goto B1548; }
B1551:
if (((($l36 & 223) === 88))) { goto B1549; }
goto B1548;
B1550:
$l36 = $l36 & 223;
if ((!namespace\__ltu64(((\is_int($v64 = $l30 + 3) ? $v64 : namespace\__add64($l30, 3))), $l22))) { goto B1562; }
if ((($l36 !== 65))) { goto B1562; }
if (((((((namespace\__loadI328U($l26)) + 4294967216) & 0xFFFFFFFF) & 223) === 0))) { goto B1549; }
goto B1548;
B1562:
if ((($l36 !== 72))) { goto B1548; }
B1549:
$l36 = (namespace\__loadI328U((($l26 + 4294967293) & 0xFFFFFFFF)));
if (((((($l36 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B1547; }
if (((($l36 & 255) === 46))) { goto B1547; }
B1548:
if (((($l21 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B1582; }
if ((($l27 !== 40))) { goto B1582; }
if (((((namespace\__loadI328U((($l26 + 4294967291) & 0xFFFFFFFF))) | 32) !== 118))) { goto B1582; }
if (((((namespace\__loadI328U((($l26 + 4294967292) & 0xFFFFFFFF))) | 32) !== 97))) { goto B1582; }
if (((((namespace\__loadI328U((($l26 + 4294967293) & 0xFFFFFFFF))) | 32) === 114))) { goto B1547; }
B1582:
$l35 = ($l35 + 1) & 0xFFFFFFFF;
continue 1;
B1547:
break;
}
break;
}
$l12 = (namespace\__loadI32($l0 + 1952));
$l24 = (namespace\__loadI64($l0 + 1960));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B1309; }
$l27 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
$l36 = (namespace\__loadI3216U($l0 + 3012));
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1622; }
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t449 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t449;
if ((($l30 === 11))) { goto B1625; }
if ((($l30 !== 4))) { goto B1618; }
$t452 = namespace\__loadI32($l26);
$l31 = (((namespace\__loadI32((($l35) ? $l26 : $t452))) === 1953394534)) ? $l36 : $l31;
goto B1618;
B1625:
$t454 = namespace\__loadI32($l26);
if (((namespace\f21(($l35) ? $l26 : $t454, 1051868, 11)))) { goto B1618; }
F2398::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
if ((((namespace\__loadI328U($l15 + 624)) === 0))) { goto B1618; }
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l15 + 10768, (namespace\__loadI64($l27)));
namespace\f65(($l15 + 416) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 432));
$l30 = (namespace\__loadI64($l15 + 424));
$l35 = (namespace\__loadI32($l15 + 420));
$l2 = (namespace\__loadI32($l15 + 416));
if ((((namespace\__loadI64($l15 + 10784)) < 1))) { goto B1663; }
namespace\f64(($l15 + 10768) & 0xFFFFFFFF);
B1663:
namespace\__storeI64($l15 + 21512, $l30);
namespace\__storeI32($l15 + 21508, $l35);
namespace\__storeI32($l15 + 21504, $l2);
namespace\__storeI64($l15 + 21520, $l22);
F884::run(($l15 + 392) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l15 + 408));
$l29 = (namespace\__loadI64($l15 + 400));
$l2 = (namespace\__loadI32($l15 + 396));
$l35 = (namespace\__loadI32($l15 + 392));
if ((($l22 < 1))) { goto B1682; }
namespace\f64(($l15 + 21504) & 0xFFFFFFFF);
B1682:
namespace\__storeI32($l15 + 21532, $l2);
namespace\__storeI64($l15 + 21544, $l30);
namespace\__storeI64($l15 + 21536, $l29);
namespace\__storeI32($l15 + 21528, $l35);
$l2 = (int)(($l30 < -6917529027641081856));
$l22 = namespace\__add64((($l2) ? (((($l30 >> 56) & 255)) & 31) : $l29), -4);
if ((((3 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1691; }
$l35 = ($l2) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
$t474 = ($l22 & 0xFFFFFFFF);
if ($t474 === 0) { goto B1697; } elseif ($t474 === 1) { goto B1691; } elseif ($t474 === 2) { goto B1699; } elseif ($t474 === 3) { goto B1698; } else { goto B1697; }
B1699:
$t475 = namespace\__loadI6432U((($l35 + 2) & 0xFFFFFFFF));
$t476 = namespace\__loadI6432U($l35);
$l22 = ($t475 << (32 & 63)) | $t476;
if ((($l22 === 7809643567067066222))) { goto B1703; }
if ((($l22 !== 8243105109675634530))) { goto B1691; }
if ((($l30 < 1))) { goto B1711; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B1711:
$l35 = (namespace\__loadI3216U($l1 + 3012));
$l31 = (($l35 < 400)) ? 400 : ((($l35 < 600)) ? 700 : 900);
goto B1618;
B1703:
$l31 = 400;
if ((($l30 < 1))) { goto B1618; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1618;
B1698:
$t482 = namespace\__loadI6432U((($l35 + 3) & 0xFFFFFFFF));
$t483 = namespace\__loadI6432U($l35);
if ((((($t482 << (32 & 63)) | $t483) !== 8243122684748589420))) { goto B1691; }
if ((($l30 < 1))) { goto B1731; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B1731:
$l35 = (namespace\__loadI3216U($l1 + 3012));
$l31 = (($l35 < 600)) ? 100 : ((($l35 < 800)) ? 400 : 700);
goto B1618;
B1697:
if ((((namespace\__loadI32($l35)) === 1684828002))) { goto B1619; }
B1691:
F887::run(($l15 + 376) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 384));
$l30 = (namespace\__loadI64($l15 + 376));
if ((((namespace\__loadI64($l15 + 21544)) >= 1))) { goto B1621; }
goto B1620;
B1622:
$l2 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
$l27 = (namespace\__loadI328U($l0 + 3049));
$l36 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1761; }
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t496 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t496;
if ((($l30 === 10))) { goto B1767; }
if ((($l30 !== 4))) { goto B1766; }
$t499 = namespace\__loadI32($l26);
$l36 = (((namespace\__loadI32((($l35) ? $l26 : $t499))) === 1953394534)) ? $l27 : $l36;
goto B1766;
B1767:
$t501 = namespace\__loadI32($l26);
if (((namespace\f21(($l35) ? $l26 : $t501, 1058434, 10)))) { goto B1766; }
F2398::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
if ((((namespace\__loadI328U($l15 + 624)) === 0))) { goto B1766; }
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l15 + 10768, (namespace\__loadI64($l2)));
namespace\f65(($l15 + 352) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 368));
$l30 = (namespace\__loadI64($l15 + 360));
$l35 = (namespace\__loadI32($l15 + 356));
$l20 = (namespace\__loadI32($l15 + 352));
if ((((namespace\__loadI64($l15 + 10784)) < 1))) { goto B1805; }
namespace\f64(($l15 + 10768) & 0xFFFFFFFF);
B1805:
namespace\__storeI64($l15 + 21512, $l30);
namespace\__storeI32($l15 + 21508, $l35);
namespace\__storeI32($l15 + 21504, $l20);
namespace\__storeI64($l15 + 21520, $l22);
F884::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l15 + 344));
$l29 = (namespace\__loadI64($l15 + 336));
$l20 = (namespace\__loadI32($l15 + 332));
$l35 = (namespace\__loadI32($l15 + 328));
if ((($l22 < 1))) { goto B1824; }
namespace\f64(($l15 + 21504) & 0xFFFFFFFF);
B1824:
namespace\__storeI32($l15 + 21532, $l20);
namespace\__storeI64($l15 + 21544, $l30);
namespace\__storeI64($l15 + 21536, $l29);
namespace\__storeI32($l15 + 21528, $l35);
$l20 = (int)(($l30 < -6917529027641081856));
if ((((($l20) ? (((($l30 >> 56) & 255)) & 31) : $l29) !== 6))) { goto B1833; }
$l35 = ($l20) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
if ((((namespace\f21($l35, 1055962, 6)) === 0))) { goto B1837; }
if (((namespace\f21($l35, 1060349, 6)))) { goto B1833; }
$l36 = 1;
if ((($l30 < 1))) { goto B1766; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1766;
B1837:
$l36 = 0;
if ((($l30 < 1))) { goto B1766; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1766;
B1833:
$l35 = (namespace\f66(($l15 + 21528) & 0xFFFFFFFF, 1239624));
if ((($l30 < 1))) { goto B1859; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B1859:
$l36 = ($l35 & 1) ? 2 : $l36;
B1766:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
B1761:
$l22 = (namespace\__loadI64($l14 + 8));
$l35 = (int)(($l22 === 0));
if (($l35)) { goto B1310; }
$l26 = (($l24 === 0)) ? 1299072 : $l12;
$l44 = (namespace\__loadF64($l0 + 2960));
$t532 = namespace\__loadI32($l14);
$l35 = ($l35) ? 1299072 : $t532;
$l2 = (namespace\__loadI328U($l14 + 24));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B1891; }
F1256::run(($l15 + 312) & 0xFFFFFFFF, $l26);
$l21 = (namespace\__loadI64($l15 + 320));
$l30 = (namespace\__loadI64($l15 + 312));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1885; }
$l27 = (F1257::run($l26, $l30, $l21)) & 255;
if ((($l27 === 0))) { goto B1901; }
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1907; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
namespace\__storeI328($l15 + 10768, 1);
goto B1888;
B1907:
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1245360, 0, 0, $l27, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1921; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
namespace\__storeI328($l15 + 10768, 1);
goto B1888;
B1921:
if ((($l27 !== 2))) { goto B1890; }
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1245360, 0, 0, 3, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1890; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
namespace\__storeI328($l15 + 10768, 1);
goto B1888;
B1901:
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1950; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
goto B1888;
B1950:
F289::run(($l15 + 288) & 0xFFFFFFFF, $l26);
namespace\__storeI32($l15 + 21532, 0);
$l21 = (namespace\__loadI64($l15 + 304));
namespace\__storeI64($l15 + 21544, $l21);
$l30 = (namespace\__loadI64($l15 + 296));
namespace\__storeI64($l15 + 21536, $l30);
$l27 = (namespace\__loadI32($l15 + 288));
namespace\__storeI32($l15 + 21528, $l27);
if (((((namespace\f386(1220600, ($l15 + 21528) & 0xFFFFFFFF)) & 1) === 0))) { goto B1975; }
if (((((F290::run(($l15 + 21528) & 0xFFFFFFFF)) & 1) === 0))) { goto B1974; }
$l27 = 1;
if ((($l21 < 1))) { goto B1973; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1973;
B1975:
if ((($l21 < 1))) { goto B1885; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1885;
B1974:
if (((F291::run(($l15 + 21528) & 0xFFFFFFFF)) & 1)) { goto B1995; }
$l12 = (int)(($l21 < -6917529027641081856));
$l27 = ($l12) ? (($l15 + 21528) & 0xFFFFFFFF) : $l27;
$l30 = ($l12) ? (((($l21 >> 56) & 255)) & 31) : $l30;
if ((($l30 === 12))) { goto B1994; }
$l12 = 1;
if ((($l30 !== 6))) { goto B1993; }
if (((namespace\f21($l27, 1055763, 6)))) { goto B1993; }
if ((($l21 < 1))) { goto B1887; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1887;
B1995:
if ((($l21 < 1))) { goto B1887; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
goto B1887;
B1994:
$l12 = (int)(((namespace\f21($l27, 1052683, 12)) !== 0));
B1993:
if ((($l21 < 1))) { goto B2023; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B2023:
$l27 = 3;
if ((($l12 === 0))) { goto B1887; }
B1973:
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1245360, 0, 0, $l27, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1887; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
goto B1888;
B1891:
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1245360, 0, 0, 3, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 624)) !== 1))) { goto B1889; }
namespace\__storeI64($l15 + 10792, (namespace\__loadI64($l15 + 648)));
namespace\__storeI64($l15 + 10784, (namespace\__loadI64($l15 + 640)));
namespace\__storeI64($l15 + 10776, (namespace\__loadI64($l15 + 632)));
goto B1888;
B1890:
if (($l2 & 1)) { goto B1885; }
goto B1886;
B1889:
F1260::run(($l15 + 10768) & 0xFFFFFFFF, $l35, $l22, 1245360, 0, 0, 0, $l31, $l36, $l44);
if ((((namespace\__loadI328U($l15 + 10768)) !== 1))) { goto B1310; }
B1888:
$l46 = (namespace\__loadF64($l15 + 10776));
$l45 = (namespace\__loadF64($l15 + 10784));
$l47 = (namespace\__loadF64($l15 + 10792));
goto B1308;
B1887:
if (($l2 & 1)) { goto B1885; }
B1886:
namespace\__storeI328($l15 + 10768, 0);
goto B1310;
B1885:
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l26 = ($l26 + 24) & 0xFFFFFFFF;
continue 1;
}
B1621:
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B1620:
$l44 = \unpack('e', \pack('q', $l22))[1];
$l31 = (($l30 !== 1)) ? $l31 : ((($l44 >= (1.0))) ? ((($l44 <= (1000.0))) ? ((($l44 != $l44)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l44, (0.0))), (65535.0)))))) : $l31) : $l31);
goto B1618;
B1619:
$l31 = 700;
if ((($l30 < 1))) { goto B1618; }
namespace\f64(($l15 + 21528) & 0xFFFFFFFF);
B1618:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
B1314:
namespace\f48(438312298, 754);
namespace\__trap();
B1313:
namespace\f48(438312298, 746);
namespace\__trap();
B1312:
namespace\f48(438312298, 719);
namespace\__trap();
B1311:
namespace\f48(438312298, 726);
namespace\__trap();
B1310:
$l12 = (namespace\__loadI32($l0 + 1952));
$l24 = (namespace\__loadI64($l0 + 1960));
B1309:
$l45 = 0.5;
$l46 = ((F2403::run((($l24 === 0)) ? 1299072 : $l12, $l24)) & 1) ? (0.6) : (0.5);
$l47 = 0.7;
B1308:
$l35 = 0;
namespace\__storeI328($l15 + 10760, 0);
namespace\__storeF64($l15 + 10752, $l11);
namespace\__storeF64($l15 + 10744, $l10);
namespace\__storeF64($l15 + 10736, $l7);
namespace\__storeF64($l15 + 10728, $l43);
namespace\__storeF64($l15 + 10696, $l40);
namespace\__storeF64($l15 + 10688, $l9);
namespace\__storeF64($l15 + 10680, $l8);
namespace\__storeF64($l15 + 10672, $l6);
$l44 = (namespace\__loadF64($l0 + 2808));
namespace\__storeF64($l15 + 10664, $l44);
namespace\__storeF64($l15 + 10720, $l47 * $l44);
namespace\__storeF64($l15 + 10712, $l45 * $l44);
namespace\__storeF64($l15 + 10704, $l46 * $l44);
$l36 = ((($l15 + 10608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B2144; }
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t605 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t605;
$l24 = (\is_int($v64 = $l30 + -3) ? $v64 : namespace\__add64($l30, -3));
if ((!((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2143; }
if ((($l30 !== 11))) { goto B2142; }
$t608 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t608, 1051915, 11)))) { goto B2142; }
$t611 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t612 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t611, $t612, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
goto B2142;
B2144:
namespace\__storeI328($l15 + 10552, 0);
namespace\__storeF64($l15 + 10544, $l11);
namespace\__storeF64($l15 + 10536, $l10);
namespace\__storeF64($l15 + 10528, $l7);
namespace\__storeF64($l15 + 10488, $l40);
namespace\__storeF64($l15 + 10480, $l9);
namespace\__storeF64($l15 + 10472, $l8);
namespace\__storeF64($l15 + 10464, $l6);
namespace\__storeI64($l15 + 10432, 0);
namespace\__storeI64($l15 + 10440, 0);
namespace\__storeI64($l15 + 10448, 0);
$l9 = (namespace\__loadF64($l0 + 2808));
namespace\__storeF64($l15 + 10456, $l9);
namespace\__storeF64($l15 + 10512, $l47 * $l9);
namespace\__storeF64($l15 + 10504, $l45 * $l9);
namespace\__storeF64($l15 + 10496, $l46 * $l9);
$l8 = (namespace\__loadF64($l0 + 2816));
namespace\__storeF64($l15 + 10520, ((namespace\__loadI328U($l0 + 3050))) ? ($l9 * $l8) : $l8);
$l36 = ((($l15 + 10352) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 !== 0))) { goto B2197; }
if ((((namespace\__loadI328U($l15 + 17488)) !== 1))) { goto B2200; }
F2402::run(($l15 + 17488) & 0xFFFFFFFF);
B2200:
$l21 = 1;
$l30 = (namespace\__loadI64($l15 + 10440));
$l35 = (namespace\__loadI32($l15 + 10432));
$l26 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l21 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2196; }
$t622 = F1650::run($l0, $l1, $l26, ($l26 + 24) & 0xFFFFFFFF, ($l15 + 10456) & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
$l26 = ($l26 + 48) & 0xFFFFFFFF;
continue 1;
}
B2197:
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
if (((namespace\f66($l26, 1241032)) & 1)) { goto B2193; }
if (((F2401::run($l26)) & 1)) { goto B2193; }
$l30 = (namespace\__loadI64((($l26 + 16) & 0xFFFFFFFF)));
$t628 = namespace\__loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t628;
$l24 = (\is_int($v64 = $l30 + -3) ? $v64 : namespace\__add64($l30, -3));
if ((!((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2195; }
if ((($l30 !== 11))) { goto B2194; }
$t631 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t631, 1051915, 11)))) { goto B2194; }
goto B2193;
B2196:
$t634 = namespace\__loadI64($l15 + 10448);
namespace\f346($l35, $l30, $t634);
if ((((namespace\__loadI328U($l0 + 3052)) !== 6))) { goto B2247; }
if (((((F548::run($l3, $l4, 1248432)) & 1) === 0))) { goto B2247; }
namespace\__storeI328($l0 + 3052, 4);
B2247:
F1652::run($l0);
goto B41;
B2195:
$t639 = ($l24 & 0xFFFFFFFF);
if ($t639 === 0) { goto B2261; } elseif ($t639 === 1) { goto B2260; } else { goto B2261; }
B2261:
$t640 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t640, 1055886, 3)))) { goto B2194; }
$t643 = namespace\__loadI32($l15 + 10432);
$t644 = namespace\__loadI64($l15 + 10440);
$t645 = namespace\__loadI64($l15 + 10448);
namespace\f346($t643, $t644, $t645);
namespace\__zero24($l15 + 10432);
goto B2259;
B2260:
$t646 = namespace\__loadI32($l26);
if ((((namespace\__loadI32((($l31) ? $l26 : $t646))) !== 1953394534))) { goto B2194; }
B2259:
namespace\__storeI64($l15 + 10408, (namespace\__loadI64($l28)));
namespace\__storeI64($l15 + 10416, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l15 + 10424, (namespace\__loadI64($l28 + 16)));
$l9 = (namespace\__loadF64($l0 + 2808));
F994::run(($l15 + 10408) & 0xFFFFFFFF);
$l8 = (namespace\__loadF64($l0 + 2816));
$l31 = (namespace\__loadI3216U($l0 + 3050));
$l27 = (namespace\__loadI32($l0 + 3028));
$l2 = (namespace\__loadI328U($l0 + 3119));
$t657 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t658 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t657, $t658, $l3, $l4, $l5, ($l15 + 10456) & 0xFFFFFFFF);
namespace\__storeF64($l0 + 2808, $l9);
$t659 = namespace\__loadI32($l0 + 1952);
$t660 = namespace\__loadI64($l0 + 1960);
$t661 = namespace\__loadI64($l0 + 1968);
namespace\f346($t659, $t660, $t661);
namespace\__storeI328($l0 + 3119, $l2);
namespace\__storeI32($l0 + 3028, $l27);
namespace\__storeI3216($l0 + 3050, $l31);
namespace\__storeF64($l0 + 2816, $l8);
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l15 + 10424)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l15 + 10416)));
namespace\__storeI64($l28, (namespace\__loadI64($l15 + 10408)));
goto B2193;
B2194:
$l31 = ($l26 + 24) & 0xFFFFFFFF;
if (((((F1393::run($l31)) & 1) === 0))) { goto B2320; }
F2398::run(($l15 + 10352) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
if ((((namespace\__loadI328U($l15 + 10352)) === 0))) { goto B2326; }
namespace\__storeI64($l15 + 10400, (namespace\__loadI64($l36 + 16)));
namespace\__storeI64($l15 + 10392, (namespace\__loadI64($l36 + 8)));
namespace\__storeI64($l15 + 10384, (namespace\__loadI64($l36)));
$t672 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t673 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2404::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, ($l15 + 10384) & 0xFFFFFFFF, $t672, $t673, 1, ($l15 + 10456) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 10400)) < 1))) { goto B2193; }
namespace\f64(($l15 + 10384) & 0xFFFFFFFF);
goto B2193;
B2326:
$t676 = F1650::run($l0, $l1, $l26, 1235952, ($l15 + 10456) & 0xFFFFFFFF);
goto B2193;
B2320:
$t677 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t678 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2404::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, $l31, $t677, $t678, 0, ($l15 + 10456) & 0xFFFFFFFF);
B2193:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
B2143:
$t679 = ($l24 & 0xFFFFFFFF);
if ($t679 === 0) { goto B2358; } elseif ($t679 === 1) { goto B2357; } else { goto B2358; }
B2358:
$t680 = namespace\__loadI32($l26);
if (((namespace\f21(($l31) ? $l26 : $t680, 1055886, 3)))) { goto B2142; }
F2398::run(($l15 + 10608) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$l31 = 0;
if (((namespace\__loadI328U($l15 + 10608)))) { goto B2369; }
$l30 = 0;
$l24 = 5;
$l26 = 1052048;
$l27 = 0;
goto B2368;
B2369:
namespace\__storeI64($l15 + 10600, (namespace\__loadI64($l36 + 16)));
namespace\__storeI64($l15 + 10592, (namespace\__loadI64($l36 + 8)));
namespace\__storeI64($l15 + 10584, (namespace\__loadI64($l36)));
namespace\f65(($l15 + 264) & 0xFFFFFFFF, ($l15 + 10584) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 280));
$l30 = (namespace\__loadI64($l15 + 272));
$l26 = (namespace\__loadI32($l15 + 268));
$l27 = (namespace\__loadI32($l15 + 264));
if ((((namespace\__loadI64($l15 + 10600)) < 1))) { goto B2394; }
namespace\f64(($l15 + 10584) & 0xFFFFFFFF);
B2394:
namespace\__storeI64($l15 + 3968, $l30);
namespace\__storeI32($l15 + 3964, $l26);
namespace\__storeI32($l15 + 3960, $l27);
namespace\__storeI64($l15 + 3976, $l22);
F884::run(($l15 + 240) & 0xFFFFFFFF, ($l15 + 3960) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l15 + 256));
$l24 = (namespace\__loadI64($l15 + 248));
$l27 = (namespace\__loadI32($l15 + 244));
$l26 = (namespace\__loadI32($l15 + 240));
if ((($l22 < 1))) { goto B2368; }
namespace\f64(($l15 + 3960) & 0xFFFFFFFF);
B2368:
namespace\__storeI32($l15 + 10564, $l27);
namespace\__storeI32($l15 + 10560, $l26);
namespace\__storeI64($l15 + 10576, $l30);
namespace\__storeI64($l15 + 10568, $l24);
$l27 = (int)(($l30 < -6917529027641081856));
$l24 = namespace\__add64((($l27) ? (((($l30 >> 56) & 255)) & 31) : $l24), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2421; }
$t700 = ($l24 & 0xFFFFFFFF);
if ($t700 === 0) { goto B2427; } elseif ($t700 === 1) { goto B2428; } elseif ($t700 === 2) { goto B2429; } else { goto B2427; }
B2429:
$l26 = ($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26;
if ((((namespace\f21($l26, 1055985, 7)) === 0))) { goto B2433; }
if (((namespace\f21($l26, 1051369, 7)))) { goto B2421; }
goto B2426;
B2433:
if ((($l30 < 1))) { goto B2443; }
namespace\f64(($l15 + 10560) & 0xFFFFFFFF);
B2443:
namespace\__storeI3216($l0 + 3050, 257);
namespace\__storeI64($l0 + 2816, 4608533498688228557);
goto B2142;
B2428:
$l31 = (int)(((namespace\f21(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1050758, 6)) === 0));
goto B2421;
B2427:
if (((namespace\f21(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1052048, 5)))) { goto B2421; }
B2426:
if ((($l30 < 1))) { goto B2460; }
namespace\f64(($l15 + 10560) & 0xFFFFFFFF);
B2460:
namespace\__storeI328($l0 + 3050, $l42);
namespace\__storeF64($l0 + 2816, $l41);
namespace\__storeI328($l0 + 3051, (namespace\__loadI328U($l1 + 3051)));
goto B2142;
B2421:
if ((($l30 < 1))) { goto B2471; }
namespace\f64(($l15 + 10560) & 0xFFFFFFFF);
B2471:
if ((($l31 === 0))) { goto B2142; }
if ((((namespace\__loadI328U($l15 + 17488)) === 0))) { goto B2478; }
namespace\__storeF64($l0 + 2816, (namespace\__loadF64($l15 + 20312)));
namespace\__storeI3216($l0 + 3050, (namespace\__loadI3216U($l15 + 20546)));
goto B2142;
B2478:
namespace\__storeI328($l0 + 3050, $l42);
namespace\__storeF64($l0 + 2816, $l41);
namespace\__storeI328($l0 + 3051, (namespace\__loadI328U($l1 + 3051)));
goto B2142;
B2357:
$t718 = namespace\__loadI32($l26);
if ((((namespace\__loadI32((($l31) ? $l26 : $t718))) !== 1953394534))) { goto B2142; }
namespace\__storeI64($l15 + 10640, (namespace\__loadI64($l28)));
namespace\__storeI64($l15 + 10648, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l15 + 10656, (namespace\__loadI64($l28 + 16)));
$l44 = (namespace\__loadF64($l0 + 2808));
F994::run(($l15 + 10640) & 0xFFFFFFFF);
$l31 = (namespace\__loadI3216U($l0 + 3012));
$l27 = (namespace\__loadI328U($l0 + 3049));
$l2 = (namespace\__loadI328U($l0 + 3101));
$t728 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t729 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l33, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t728, $t729, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
namespace\__storeF64($l0 + 2808, $l44);
$t730 = namespace\__loadI32($l0 + 1952);
$t731 = namespace\__loadI64($l0 + 1960);
$t732 = namespace\__loadI64($l0 + 1968);
namespace\f346($t730, $t731, $t732);
namespace\__storeI328($l0 + 3101, $l2);
namespace\__storeI328($l0 + 3049, $l27);
namespace\__storeI3216($l0 + 3012, $l31);
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l15 + 10656)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l15 + 10648)));
namespace\__storeI64($l28, (namespace\__loadI64($l15 + 10640)));
B2142:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
B1223:
F2398::run(($l15 + 14216) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
if (((namespace\__loadI328U($l15 + 14216)))) { goto B2538; }
$l30 = 0;
$l24 = 5;
$l36 = 0;
$l31 = 1052048;
goto B2537;
B2538:
namespace\__storeI64($l15 + 14208, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l15 + 14200, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l15 + 14192, (namespace\__loadI64($l27)));
namespace\f65(($l15 + 504) & 0xFFFFFFFF, ($l15 + 14192) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 520));
$l30 = (namespace\__loadI64($l15 + 512));
$l31 = (namespace\__loadI32($l15 + 508));
$l36 = (namespace\__loadI32($l15 + 504));
if ((((namespace\__loadI64($l15 + 14208)) < 1))) { goto B2563; }
namespace\f64(($l15 + 14192) & 0xFFFFFFFF);
B2563:
namespace\__storeI64($l15 + 7152, $l30);
namespace\__storeI32($l15 + 7148, $l31);
namespace\__storeI32($l15 + 7144, $l36);
namespace\__storeI64($l15 + 7160, $l22);
F884::run(($l15 + 480) & 0xFFFFFFFF, ($l15 + 7144) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l15 + 496));
$l24 = (namespace\__loadI64($l15 + 488));
$l36 = (namespace\__loadI32($l15 + 484));
$l31 = (namespace\__loadI32($l15 + 480));
if ((($l22 < 1))) { goto B2537; }
namespace\f64(($l15 + 7144) & 0xFFFFFFFF);
B2537:
namespace\__storeI32($l15 + 14172, $l36);
namespace\__storeI64($l15 + 14184, $l30);
namespace\__storeI64($l15 + 14176, $l24);
namespace\__storeI32($l15 + 14168, $l31);
$l36 = (int)(($l30 < -6917529027641081856));
$l24 = namespace\__add64((($l36) ? (((($l30 >> 56) & 255)) & 31) : $l24), -5);
if ((((7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2591; }
$l31 = ($l36) ? (($l15 + 14168) & 0xFFFFFFFF) : $l31;
$t753 = ($l24 & 0xFFFFFFFF);
if ($t753 === 0) { goto B2599; } elseif ($t753 === 1) { goto B2601; } elseif ($t753 === 2) { goto B2600; } elseif ($t753 === 3) { goto B2591; } elseif ($t753 === 4) { goto B2591; } elseif ($t753 === 5) { goto B2591; } elseif ($t753 === 6) { goto B2591; } elseif ($t753 === 7) { goto B2597; } else { goto B2599; }
B2601:
if (((namespace\f21($l31, 1050758, 6)))) { goto B2605; }
F2405::run(($l15 + 17488) & 0xFFFFFFFF, $l1, $l18, $l25, ($l15 + 17384) & 0xFFFFFFFF);
B2605:
$t756 = namespace\__loadI6432U((($l31 + 2) & 0xFFFFFFFF));
$t757 = namespace\__loadI6432U($l31);
if ((((($t756 << (32 & 63)) | $t757) === 8390880614927459698))) { goto B2598; }
goto B2591;
B2600:
$t759 = namespace\__loadI6432U((($l31 + 3) & 0xFFFFFFFF));
$t760 = namespace\__loadI6432U($l31);
$l24 = ($t759 << (32 & 63)) | $t760;
if ((($l24 === 7809639177727340137))) { goto B2598; }
if ((($l24 === 8388361560772865641))) { goto B2598; }
goto B2591;
B2599:
$t763 = namespace\__loadI6432U((($l31 + 1) & 0xFFFFFFFF));
$t764 = namespace\__loadI6432U($l31);
if ((((($t763 << (32 & 63)) | $t764) !== 8387236799033077365))) { goto B2591; }
B2598:
F2406::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, ($l15 + 14168) & 0xFFFFFFFF);
if ((($l30 < 1))) { goto B1222; }
namespace\f64(($l15 + 14168) & 0xFFFFFFFF);
goto B1222;
B2597:
if ((((namespace\f21($l31, 1053667, 12)) === 0))) { goto B2590; }
B2591:
if ((($l30 < 1))) { goto B1222; }
namespace\f64(($l15 + 14168) & 0xFFFFFFFF);
goto B1222;
B2590:
if ((($l30 < 1))) { goto B2646; }
namespace\f64(($l15 + 14168) & 0xFFFFFFFF);
B2646:
$t771 = namespace\__loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t772 = namespace\__loadI32((($l26 + 48) & 0xFFFFFFFF));
F2407::run(($l15 + 11040) & 0xFFFFFFFF, $l1, $l34, $l25, $l6, $l7, $l8, $l9, 0, $t771, $t772);
namespace\__copy($__bloodpdfEngineM, $l39, ($l15 + 11040) & 0xFFFFFFFF, 3128);
namespace\__storeI328($l15 + 4008, 1);
namespace\__copy($__bloodpdfEngineM, $l17, ($l15 + 624) & 0xFFFFFFFF, 3135);
F2406::run($l0, $l1, ($l15 + 4008) & 0xFFFFFFFF, 1235976);
F2402::run(($l15 + 4008) & 0xFFFFFFFF);
B1222:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B41:
$__bloodpdfEngineG0 = ($l15 + 21552) & 0xFFFFFFFF;
return $l13;
}
}
