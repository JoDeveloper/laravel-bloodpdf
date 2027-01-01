<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F297 {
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
$l4 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F298::run(($l4 + 464) & 0xFFFFFFFF, $l1, $l3, $l2);
if ((((namespace\__loadI328U($l4 + 464)) === 0))) { goto B18; }
namespace\__storeI328($l0 + 16, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ((($l4 + 464) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 96);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 1);
goto B17;
B18:
F299::run(($l4 + 432) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l4 + 432)) === 0))) { goto B29; }
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l4 + 456)));
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI328($l0, 0);
goto B17;
B29:
namespace\f65(($l4 + 24) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 424, $l5);
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 416, $l6);
namespace\__storeI32($l4 + 412, (namespace\__loadI32($l4 + 28)));
$l3 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 408, $l3);
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B56; }
if ((($l5 < 1))) { goto B61; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B61:
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 0);
goto B17;
B56:
if ((($l6 === 5))) { goto B83; }
$t14 = namespace\__loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l3) + 5) & 0xFFFFFFFF));
if (((($t14 >= 0x80000000 ? $t14 - 0x100000000 : $t14) <= namespace\__s32(4294967231)))) { goto B82; }
B83:
namespace\__storeI64($l4 + 64, -5764607523034234880);
namespace\__storeI64($l4 + 56, 5);
namespace\__storeI32($l4 + 52, 0);
namespace\__storeI32($l4 + 48, ($l7) ? (($l4 + 408) & 0xFFFFFFFF) : $l3);
if (((F300::run(($l4 + 48) & 0xFFFFFFFF, 1225616)) & 1)) { goto B94; }
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B98; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B98:
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 0);
goto B17;
B94:
$l6 = (namespace\__loadI64($l4 + 416));
$l5 = (namespace\__loadI64($l4 + 424));
$l8 = (F301::run(($l4 + 408) & 0xFFFFFFFF));
F302::run(($l4 + 304) & 0xFFFFFFFF, $l1, $l8, ($l4 + 408) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l4 + 304)) === 0))) { goto B115; }
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B119; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B119:
namespace\__storeI328($l0 + 16, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ($l4 + 312) & 0xFFFFFFFF, 96);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 8, 1);
goto B17;
B115:
F303::run(($l4 + 720) & 0xFFFFFFFF, $l2, ($l4 + 408) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 720)))) { goto B75; }
$l3 = (namespace\__loadI328U($l4 + 728));
namespace\__copy($__bloodpdfEngineM, ($l4 + 568) & 0xFFFFFFFF, ($l4 + 729) & 0xFFFFFFFF, 103);
if (($l3)) { goto B138; }
$l9 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
namespace\__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, ($l4 + 575) & 0xFFFFFFFF, 96);
if ((((namespace\__loadI328U($l4 + 296)) === 0))) { goto B143; }
if (((namespace\__loadI328U($l4 + 299)))) { goto B147; }
$l3 = (namespace\__loadI32($l4 + 208));
$l5 = (namespace\__loadI64($l4 + 216));
F304::run(($l4 + 720) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $l3, $l5);
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B156; }
namespace\f85($l3);
B156:
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l4 + 736)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l4 + 728)));
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l4 + 720)));
namespace\__storeI328($l4 + 299, 1);
B147:
$l5 = (namespace\__loadI64($l4 + 240));
if ((($l5 === 0))) { goto B143; }
if (((namespace\__loadI328U($l4 + 300)) & 1)) { goto B143; }
$l3 = ($l4 + 232) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l4 + 232));
F304::run(($l4 + 568) & 0xFFFFFFFF, $l2, $l5);
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B181; }
namespace\f85($l2);
B181:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 584)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 576)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 568)));
namespace\__storeI328($l4 + 300, 1);
B143:
$l10 = (namespace\__loadI64($l1 + 88));
if (((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B195; }
$l3 = ((($l4 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 424)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 408)));
$l5 = (namespace\__loadI64($l4 + 96));
if ((($l5 > 0))) { goto B208; }
if ((($l5 !== -5764607523034234880))) { goto B207; }
B208:
namespace\f73($l3);
B207:
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B218; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B218:
namespace\__storeI328($l4 + 72, 1);
$t62 = namespace\__loadI64($l4 + 216);
$l5 = (\is_int($v64 = $l9 + $t62) ? $v64 : namespace\__add64($l9, $t62));
if (((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B81; }
$t64 = namespace\__loadI64($l4 + 240);
$l6 = (\is_int($v64 = $l5 + $t64) ? $v64 : namespace\__add64($l5, $t64));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B80; }
$t66 = namespace\__loadI64($l4 + 264);
$l11 = (\is_int($v64 = $l6 + $t66) ? $v64 : namespace\__add64($l6, $t66));
if (((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B79; }
$l12 = (namespace\__loadI64($l1 + 80));
if ((($l12 === 0))) { goto B78; }
if (((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B78; }
$l2 = ($l1 + 48) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l1 + 48));
$l3 = ($l7 + 144) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 72));
$l13 = 0;
$l14 = (namespace\__loadI64($l1 + 56));
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B255; }
$l13 = $l14;
goto B74;
B255:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B261; }
$l15 = (\is_int($v64 = $l5 + $l11) ? $v64 : namespace\__add64($l5, $l11));
if (((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B77; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B74; }
B261:
$t78 = namespace\__loadI64($l3);
$l15 = (\is_int($v64 = $l5 - $t78) ? $v64 : namespace\__sub64($l5, $t78));
if (((($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B76; }
namespace\__storeI64($l1 + 72, $l15);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l5 = $l15;
continue 1;
}
B195:
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B73; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
goto B73;
B138:
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B288; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B288:
namespace\__copy($__bloodpdfEngineM, ($l4 + 105) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 103);
goto B72;
B82:
namespace\f52(2118311486, 38);
namespace\__trap();
B81:
namespace\f45(180054727, 3);
namespace\__trap();
B80:
namespace\f45(180054727, 2);
namespace\__trap();
B79:
namespace\f45(180054727, 1);
namespace\__trap();
B78:
F305::run(($l4 + 72) & 0xFFFFFFFF);
goto B73;
B77:
namespace\f45(180054727, 49);
namespace\__trap();
B76:
namespace\f45(180054727, 59);
namespace\__trap();
B75:
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l4 + 728) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l1)));
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B326; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B326:
namespace\__storeI328($l0, 1);
goto B17;
B74:
if ((($l13 === 0))) { goto B335; }
$l6 = (\is_int($v64 = $l14 - $l13) ? $v64 : namespace\__sub64($l14, $l13));
if (((($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B71; }
namespace\f78($l4, 0, 0, 0, 152, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), 0, 360109455);
$l15 = (namespace\__loadI64($l1 + 64));
$l6 = (namespace\__loadI64($l4));
$l12 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l2 + 16, 0);
namespace\__storeI64($l2, 0);
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l4 + 880, 0);
namespace\__storeI32($l4 + 876, 0);
namespace\__storeI64($l4 + 888, $l12);
namespace\__storeI6432($l4 + 872, $l6);
$l6 = $l14;
$l3 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B357; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 720) & 0xFFFFFFFF, $l3, 152);
if ((($l15 !== 0))) { goto B363; }
F306::run(($l4 + 720) & 0xFFFFFFFF);
B363:
if ((($l13 === 0))) { goto B369; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
F307::run(($l4 + 720) & 0xFFFFFFFF);
goto B368;
B369:
$t97 = namespace\f74(($l4 + 872) & 0xFFFFFFFF, 152, 360109455);
namespace\__copy($__bloodpdfEngineM, $t97, ($l4 + 720) & 0xFFFFFFFF, 152);
$l13 = 0;
B368:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 1;
}
B357:
$l6 = (namespace\__loadI64(0 + 1298840));
$l13 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l6 & -4294967296));
F308::run($l7, ($l7) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
namespace\__storeI6432(0 + 1298840, $l6);
$t99 = namespace\__loadI32($l2);
$t100 = namespace\__loadI64($l2 + 8);
$t101 = namespace\__loadI64($l2 + 16);
F308::run($t99, $t100, $t101);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 888)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 880)));
namespace\__storeI64($l2, (namespace\__loadI64($l4 + 872)));
B335:
$l6 = (\is_int($v64 = $l5 + $l11) ? $v64 : namespace\__add64($l5, $l11));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B70; }
namespace\__storeI64($l1 + 72, $l6);
F309::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 0);
namespace\__storeI64($l4 + 712, $l11);
namespace\__storeI64($l4 + 704, $l9);
namespace\__storeI64($l4 + 696, $l8);
namespace\__storeI64($l4 + 688, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 672, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l4 + 72)));
$t110 = namespace\f74($l2, 152, 360109455);
namespace\__copy($__bloodpdfEngineM, $t110, ($l4 + 568) & 0xFFFFFFFF, 152);
B73:
namespace\__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
$l3 = 0;
B72:
namespace\__storeI328($l0 + 16, $l3);
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 17) & 0xFFFFFFFF, ($l4 + 105) & 0xFFFFFFFF, 103);
goto B17;
B71:
namespace\f45(180054727, 82);
namespace\__trap();
B70:
namespace\f45(180054727, 120);
namespace\__trap();
B17:
$__bloodpdfEngineG0 = ($l4 + 896) & 0xFFFFFFFF;
}
}
