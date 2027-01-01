<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1765 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((($l2 >= 17))) { goto B17; }
namespace\f65(($l3 + 8) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 424, $l5);
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 416, $l6);
namespace\__storeI64($l3 + 408, (namespace\__loadI64($l3 + 8)));
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((($l6 !== 0))) { goto B29; }
if ((($l5 < 1))) { goto B17; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
goto B17;
B29:
namespace\__zero24($l3 + 384);
namespace\__storeI64($l3 + 360, 0);
namespace\__storeI64($l3 + 368, 0);
namespace\__storeI64($l3 + 376, 0);
namespace\__storeI64($l3 + 352, 0);
F2085::run(($l3 + 216) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 352) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l3 + 216)) === 0))) { goto B47; }
$l7 = ($l0 + 72) & 0xFFFFFFFF;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
$t8 = F68::run(($l3 + 384) & 0xFFFFFFFF, 128, 2940101539);
namespace\__copy($__bloodpdfEngineM, $t8, ((($l3 + 216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 128);
$l9 = ((($l3 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
goto B46;
B47:
$l4 = 0;
F2086::run(0, 0, 0);
if ((((namespace\__loadI64($l3 + 424)) < 1))) { goto B17; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
goto B17;
B46:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l3 + 352));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B72; }
$t13 = namespace\__loadI32($l3 + 408);
$l10 = (namespace\__loadI64($l3 + 424));
$l11 = (($l10 < -6917529027641081856)) ? (($l3 + 408) & 0xFFFFFFFF) : $t13;
$l4 = ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B84; }
$l1 = (namespace\__loadI328U($l4));
if ((($l1 > 32))) { goto B83; }
if (((((((namespace\__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0))) { goto B83; }
$l12 = 1;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B84:
if ((($l10 >= 1))) { goto B71; }
goto B70;
B83:
if ((($l1 === 43))) { goto B106; }
if ((($l1 === 126))) { goto B110; }
if ((($l1 !== 62))) { goto B109; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l1 = 1;
goto B105;
B110:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l1 = 3;
goto B105;
B109:
$l1 = 0;
if (($l12 & 1)) { goto B105; }
if ((((namespace\__loadI64($l3 + 376)) === 0))) { goto B126; }
namespace\f85((namespace\__loadI6432U($l3 + 360)));
B126:
$t27 = namespace\__loadI32($l3 + 384);
$t28 = namespace\__loadI64($l3 + 392);
$t29 = namespace\__loadI64($l3 + 400);
F2086::run($t27, $t28, $t29);
$l4 = 0;
if ((((namespace\__loadI64($l3 + 424)) < 1))) { goto B17; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
goto B17;
B106:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l1 = 2;
B105:
$l13 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l4 = ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l5))) { goto B68; }
$l10 = (namespace\__loadI648U($l4));
if ((((32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B69; }
if (((((((namespace\__shru64(4294981120, $l10)) & 0xFFFFFFFF)) & 1) === 0))) { goto B69; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B72:
if ((((namespace\__loadI64($l3 + 424)) < 1))) { goto B70; }
B71:
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
B70:
namespace\__storeI32($l3 + 72, 0);
namespace\__storeI64($l3 + 64, 0);
$l2 = (namespace\__loadI32($l3 + 384));
$l14 = (namespace\__loadI64($l3 + 392));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l14))) { goto B177; }
$l4 = ($l5 & 0xFFFFFFFF);
$l15 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B184; }
if ((((namespace\__loadI328U((((($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF))) === 0))) { goto B184; }
if ((((namespace\__loadI64($l3 + 376)) === 0))) { goto B191; }
namespace\f85((namespace\__loadI6432U($l3 + 360)));
B191:
$t47 = namespace\__loadI64($l3 + 400);
F2086::run($l2, $l14, $t47);
$l4 = 0;
goto B17;
B184:
$l12 = ($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l12 + 56));
$t49 = namespace\__loadI32($l12 + 80);
$l1 = ($l4 + $t49) & 0xFFFFFFFF;
if ((($l1 < $l4))) { goto B178; }
namespace\__storeI32($l3 + 548, $l1);
namespace\__storeI6432($l3 + 544, (namespace\__loadI64($l12 + 32)));
$l5 = 0;
$l6 = (namespace\__loadI64((($l12 + 16) & 0xFFFFFFFF)));
$t53 = namespace\__loadI64((($l12 + 8) & 0xFFFFFFFF));
$l4 = (int)((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t53) !== 0));
namespace\__storeI32($l3 + 552, ((namespace\__loadI328U($l12 + 120))) ? (($l4) ? 2 : 1) : $l4);
$l10 = (namespace\__loadI64($l12 + 104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l10))) { goto B226; }
$l4 = ($l5 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l6;
$l1 = ((namespace\__loadI32($l12 + 96)) + ((($l4 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l1));
$t59 = ($l4 + 4294967274) & 0xFFFFFFFF;
if ($t59 === 0) { goto B234; } elseif ($t59 === 1) { goto B233; } elseif ($t59 === 2) { continue 1; } elseif ($t59 === 3) { goto B235; } else { goto B232; }
B235:
namespace\__storeI32($l3 + 536, 0);
namespace\__storeI64($l3 + 528, 0);
$l5 = (namespace\__loadI64($l1 + 16));
$l4 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B248; }
$t62 = namespace\__loadI32($l1 + 8);
F2087::run(($l3 + 456) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($t62 + $l4) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 536, (namespace\__loadI32($l3 + 464)));
namespace\__storeI64($l3 + 528, (namespace\__loadI64($l3 + 456)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 1;
}
B248:
F2088::run(($l3 + 444) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 552, (namespace\__loadI32($l3 + 452)));
namespace\__storeI64($l3 + 544, (namespace\__loadI64($l3 + 444)));
$l5 = $l6;
continue 1;
B234:
$t67 = namespace\__loadI32($l1 + 8);
$l5 = (namespace\__loadI64($l1 + 16));
F2089::run(($l3 + 516) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $t67, $l5);
F2088::run(($l3 + 480) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 516) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 552, (namespace\__loadI32($l3 + 488)));
namespace\__storeI64($l3 + 544, (namespace\__loadI64($l3 + 480)));
$l5 = $l6;
continue 1;
B233:
$t71 = namespace\__loadI32($l1 + 8);
$l5 = (namespace\__loadI64($l1 + 16));
F2089::run(($l3 + 504) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $t71, $l5);
F2088::run(($l3 + 468) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 552, (namespace\__loadI32($l3 + 476)));
namespace\__storeI64($l3 + 544, (namespace\__loadI64($l3 + 468)));
$l5 = $l6;
continue 1;
B232:
if ((((($l4 + 4294967290) & 0xFFFFFFFF) < 2))) { goto B224; }
$l4 = ((namespace\__loadI32($l3 + 548)) + 1) & 0xFFFFFFFF;
if (($l4)) { goto B225; }
namespace\f45(952630192, 108);
namespace\__trap();
B226:
namespace\__storeI32($l3 + 56, (namespace\__loadI32($l3 + 552)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 544)));
F2088::run(($l3 + 36) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 72, (namespace\__loadI32($l3 + 44)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 36)));
$l5 = $l15;
continue 2;
B225:
namespace\__storeI32($l3 + 548, $l4);
$l5 = $l6;
continue 1;
B224:
$l4 = ((namespace\__loadI32($l3 + 548)) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B321; }
namespace\__storeI32($l3 + 548, $l4);
$l5 = $l6;
$l13 = (namespace\__loadI64((($l1 + 24) & 0xFFFFFFFF)));
if ((($l13 === 0))) { continue 1; }
$t86 = namespace\__loadI32($l1 + 16);
F2089::run(($l3 + 492) & 0xFFFFFFFF, $t86, $l13);
F2088::run(($l3 + 432) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 492) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 552, (namespace\__loadI32($l3 + 440)));
namespace\__storeI64($l3 + 544, (namespace\__loadI64($l3 + 432)));
$l5 = $l6;
continue 1;
B321:
break;
}
break;
}
namespace\f45(952630192, 88);
namespace\__trap();
B178:
namespace\f45(952630192, 6);
namespace\__trap();
B177:
$l5 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B353; }
$l9 = (namespace\__loadI328U((((($l2 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF)));
$l5 = 0;
$l15 = (F2090::run(((($l2 + (((($l14 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967168) & 0xFFFFFFFF));
$l11 = (namespace\__loadI32($l3 + 360));
$l10 = (namespace\__loadI64($l3 + 368));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l5 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l1;
$l6 = $l5;
if ((($l10 === $l6))) { goto B370; }
$l12 = (namespace\__loadI328U((($l11 + $l4) & 0xFFFFFFFF)));
if ((($l12 === 1))) { goto B377; }
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = ($l4 + 1) & 0xFFFFFFFF;
if (($l12)) { continue 1; }
B377:
break;
}
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B352; }
$l13 = (F2090::run(($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) | $l13;
continue 1;
B370:
break;
}
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 400)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 392)));
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 384)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 64)));
namespace\__storeI32($l7 + 8, (namespace\__loadI32($l3 + 72)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 360)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 368)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l3 + 376)));
namespace\__storeI328($l0 + 84, $l9);
namespace\__storeI64($l0 + 64, $l13);
namespace\__storeI64($l0 + 56, $l15);
$l4 = 1;
goto B17;
B353:
namespace\f45(1470050769, 196);
namespace\__trap();
B352:
namespace\f48(1470050769, 231);
namespace\__trap();
B69:
$l13 = $l5;
B68:
namespace\__storeI64($l3 + 352, $l13);
F2085::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 352) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l3 + 80)) === 0))) { goto B430; }
namespace\__storeI328((namespace\f74(($l3 + 360) & 0xFFFFFFFF, 1, 2940101539)), $l1);
$t111 = F68::run(($l3 + 384) & 0xFFFFFFFF, 128, 2940101539);
namespace\__copy($__bloodpdfEngineM, $t111, $l9, 128);
continue 1;
B430:
break;
}
if ((((namespace\__loadI64($l3 + 376)) === 0))) { goto B442; }
namespace\f85((namespace\__loadI6432U($l3 + 360)));
B442:
$t115 = namespace\__loadI32($l3 + 384);
$t116 = namespace\__loadI64($l3 + 392);
$t117 = namespace\__loadI64($l3 + 400);
F2086::run($t115, $t116, $t117);
$l4 = 0;
if ((((namespace\__loadI64($l3 + 424)) < 1))) { goto B17; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
B17:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 560) & 0xFFFFFFFF;
}
}
