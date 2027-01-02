<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F270 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F271::run(($l4 + 448) & 0xFFFFFFFF, $l1, $l3, $l2);
if ((((namespace\__loadI328U($l4 + 448)) === 0))) { goto B18; }
namespace\__storeI328($l0 + 16, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ((($l4 + 448) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 96);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 1);
goto B17;
B18:
F272::run(($l4 + 416) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l4 + 416)) === 0))) { goto B29; }
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 424)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 432)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l4 + 440)));
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI328($l0, 0);
goto B17;
B29:
namespace\f65(($l4 + 32) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 408, $l5);
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 400, $l6);
namespace\__storeI64($l4 + 392, (namespace\__loadI64($l4 + 32)));
if (((F273::run(($l4 + 392) & 0xFFFFFFFF)) & 1)) { goto B53; }
if ((($l5 < 1))) { goto B57; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B57:
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 0);
goto B17;
B53:
$l7 = (F274::run(($l4 + 392) & 0xFFFFFFFF));
F275::run(($l4 + 288) & 0xFFFFFFFF, $l1, $l7, ($l4 + 392) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l4 + 288)) === 0))) { goto B69; }
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B73; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B73:
namespace\__storeI328($l0 + 16, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF, 96);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 1);
goto B17;
B69:
F276::run(($l4 + 704) & 0xFFFFFFFF, $l2, ($l4 + 392) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 704)))) { goto B91; }
$l3 = (namespace\__loadI328U($l4 + 712));
namespace\__copy($__bloodpdfEngineM, ($l4 + 552) & 0xFFFFFFFF, ($l4 + 713) & 0xFFFFFFFF, 103);
if (($l3)) { goto B104; }
$l8 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
namespace\__copy($__bloodpdfEngineM, ($l4 + 192) & 0xFFFFFFFF, ($l4 + 559) & 0xFFFFFFFF, 96);
if ((((namespace\__loadI328U($l4 + 280)) === 0))) { goto B109; }
if (((namespace\__loadI328U($l4 + 283)))) { goto B113; }
$l3 = (namespace\__loadI32($l4 + 192));
$l5 = (namespace\__loadI64($l4 + 200));
F277::run(($l4 + 704) & 0xFFFFFFFF, (($l5 === 0)) ? 1299584 : $l3, $l5);
if ((((namespace\__loadI64($l4 + 208)) === 0))) { goto B122; }
namespace\f80($l3);
B122:
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l4 + 720)));
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l4 + 712)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 704)));
namespace\__storeI328($l4 + 283, 1);
B113:
$l5 = (namespace\__loadI64($l4 + 224));
if ((($l5 === 0))) { goto B109; }
if (((namespace\__loadI328U($l4 + 284)) & 1)) { goto B109; }
$l3 = ($l4 + 216) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l4 + 216));
F277::run(($l4 + 552) & 0xFFFFFFFF, $l2, $l5);
if ((((namespace\__loadI64($l4 + 232)) === 0))) { goto B147; }
namespace\f80($l2);
B147:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 568)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 560)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 552)));
namespace\__storeI328($l4 + 284, 1);
B109:
$l9 = (namespace\__loadI64($l1 + 88));
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B161; }
$l3 = ((($l4 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 408)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 400)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 392)));
$l5 = (namespace\__loadI64($l4 + 80));
if ((($l5 > 0))) { goto B174; }
if ((($l5 !== -5764607523034234880))) { goto B173; }
B174:
namespace\f115($l3);
B173:
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B184; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B184:
namespace\__storeI328($l4 + 56, 1);
$t53 = namespace\__loadI64($l4 + 200);
$l5 = (\is_int($v64 = $l8 + $t53) ? $v64 : namespace\__add64($l8, $t53));
if (((($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B103; }
$t55 = namespace\__loadI64($l4 + 224);
$l6 = (\is_int($v64 = $l5 + $t55) ? $v64 : namespace\__add64($l5, $t55));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B102; }
$t57 = namespace\__loadI64($l4 + 248);
$l10 = (\is_int($v64 = $l6 + $t57) ? $v64 : namespace\__add64($l6, $t57));
if (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B101; }
$l11 = (namespace\__loadI64($l1 + 80));
if ((($l11 === 0))) { goto B100; }
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B100; }
$l2 = ($l1 + 48) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l1 + 48));
$l3 = ($l12 + 144) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 72));
$l13 = 0;
$l14 = (namespace\__loadI64($l1 + 56));
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B221; }
$l13 = $l14;
goto B90;
B221:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B227; }
$l15 = (\is_int($v64 = $l5 + $l10) ? $v64 : namespace\__add64($l5, $l10));
if (((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B99; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B90; }
B227:
$t69 = namespace\__loadI64($l3);
$l15 = (\is_int($v64 = $l5 - $t69) ? $v64 : namespace\__sub64($l5, $t69));
if (((($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B98; }
namespace\__storeI64($l1 + 72, $l15);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l5 = $l15;
continue 1;
}
B161:
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B89; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
goto B89;
B104:
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B254; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B254:
namespace\__copy($__bloodpdfEngineM, ($l4 + 89) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF, 103);
goto B88;
B103:
namespace\f45(180054727, 3);
namespace\__trap();
B102:
namespace\f45(180054727, 2);
namespace\__trap();
B101:
namespace\f45(180054727, 1);
namespace\__trap();
B100:
F278::run(($l4 + 56) & 0xFFFFFFFF);
goto B89;
B99:
namespace\f45(180054727, 49);
namespace\__trap();
B98:
namespace\f45(180054727, 59);
namespace\__trap();
B91:
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = ($l4 + 712) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l3)));
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B289; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B289:
namespace\__storeI328($l0, 1);
goto B17;
B90:
if ((($l13 === 0))) { goto B298; }
$l6 = (\is_int($v64 = $l14 - $l13) ? $v64 : namespace\__sub64($l14, $l13));
if (((($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B87; }
namespace\f73(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, 152, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), 0, 360109455);
$l15 = (namespace\__loadI64($l1 + 64));
$l6 = (namespace\__loadI64($l4 + 8));
$l11 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l2 + 16, 0);
namespace\__storeI64($l2, 0);
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l4 + 864, 0);
namespace\__storeI32($l4 + 860, 0);
namespace\__storeI64($l4 + 872, $l11);
namespace\__storeI6432($l4 + 856, $l6);
$l6 = $l14;
$l3 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B320; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 704) & 0xFFFFFFFF, $l3, 152);
if ((($l15 !== 0))) { goto B326; }
F279::run(($l4 + 704) & 0xFFFFFFFF);
B326:
if ((($l13 === 0))) { goto B332; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
F280::run(($l4 + 704) & 0xFFFFFFFF);
goto B331;
B332:
$t88 = namespace\f69(($l4 + 856) & 0xFFFFFFFF, 152, 360109455);
namespace\__copy($__bloodpdfEngineM, $t88, ($l4 + 704) & 0xFFFFFFFF, 152);
$l13 = 0;
B331:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 1;
}
B320:
$l6 = (namespace\__loadI64(0 + 1299352));
$l13 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l6 & -4294967296));
F281::run($l12, ($l12) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
namespace\__storeI6432(0 + 1299352, $l6);
$t90 = namespace\__loadI32($l2);
$t91 = namespace\__loadI64($l2 + 8);
$t92 = namespace\__loadI64($l2 + 16);
F281::run($t90, $t91, $t92);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 872)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 864)));
namespace\__storeI64($l2, (namespace\__loadI64($l4 + 856)));
B298:
$l6 = (\is_int($v64 = $l5 + $l10) ? $v64 : namespace\__add64($l5, $l10));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B86; }
namespace\__storeI64($l1 + 72, $l6);
F282::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF, 0);
namespace\__storeI64($l4 + 696, $l10);
namespace\__storeI64($l4 + 688, $l8);
namespace\__storeI64($l4 + 680, $l7);
namespace\__storeI64($l4 + 672, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 656, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 56)));
$t101 = namespace\f69($l2, 152, 360109455);
namespace\__copy($__bloodpdfEngineM, $t101, ($l4 + 552) & 0xFFFFFFFF, 152);
B89:
namespace\__copy($__bloodpdfEngineM, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF, 96);
$l3 = 0;
B88:
namespace\__storeI328($l0 + 16, $l3);
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 17) & 0xFFFFFFFF, ($l4 + 89) & 0xFFFFFFFF, 103);
goto B17;
B87:
namespace\f45(180054727, 82);
namespace\__trap();
B86:
namespace\f45(180054727, 120);
namespace\__trap();
B17:
$__bloodpdfEngineG0 = ($l4 + 880) & 0xFFFFFFFF;
}
}
