<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F669 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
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
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l9 = ($__bloodpdfEngineG0 - 2960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
namespace\__zero24($l9 + 2552);
namespace\__storeI328($l9 + 680, 0);
if (((F619::run($l0, $l1, $l2, $l3, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8)) & 1)) { goto B57; }
$l10 = (namespace\__loadI64($l9 + 2560));
goto B56;
B57:
$l11 = ($l0 + 3000) & 0xFFFFFFFF;
$l12 = ($l0 + 2688) & 0xFFFFFFFF;
$l13 = ($l0 + 2144) & 0xFFFFFFFF;
$l14 = ($l0 + 1304) & 0xFFFFFFFF;
$l15 = ($l9 + 63) & 0xFFFFFFFF;
$l16 = (($l9 + 1928) & 0xFFFFFFFF) | 1;
$l17 = ((($l9 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l9 + 2088) & 0xFFFFFFFF;
$l19 = ($l9 + 2280) & 0xFFFFFFFF;
$l20 = ($l9 + 2208) & 0xFFFFFFFF;
$l21 = ($l9 + 2160) & 0xFFFFFFFF;
$l22 = ($l9 + 2232) & 0xFFFFFFFF;
$l23 = ((($l9 + 1928) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l24 = ($l9 + 2184) & 0xFFFFFFFF;
$l25 = ($l9 + 2136) & 0xFFFFFFFF;
$l26 = ($l9 + 2112) & 0xFFFFFFFF;
$l27 = ((($l9 + 1928) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l28 = ($l9 + 2256) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (namespace\__loadI64($l9 + 2560));
if (((((int)(($l10 === 0))) === 0))) { goto B85; }
$l10 = 0;
goto B56;
B85:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2560, $l10);
$t5 = namespace\__loadI32($l9 + 2552);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, ($t5 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (namespace\__loadI64($l9 + 2504));
$l30 = (namespace\__loadI64($l9 + 2512));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B97; }
$l31 = (namespace\__loadI64($l9 + 2264));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B108; }
$l32 = (namespace\__loadI32($l9 + 2256));
$l33 = ($l29 & 0xFFFFFFFF);
$l34 = (($l33 * 112) & 0xFFFFFFFF);
$l1 = ($l32 + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B107; }
if ((((namespace\__loadI328U($l1 + 110)) !== 3))) { goto B107; }
$t16 = namespace\__loadI64($l9 + 2400);
if ((((1 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B124; }
if (((((namespace\__loadI64($l9 + 2408)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B107; }
B124:
$l35 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l36 = namespace\__add64(((\is_int($v64 = $l29 - $l30) ? $v64 : namespace\__sub64($l29, $l30))), 1);
$l37 = namespace\__add64(((\is_int($v64 = $l29 - $l31) ? $v64 : namespace\__sub64($l29, $l31))), 1);
$l3 = ($l1 + 222) & 0xFFFFFFFF;
$l38 = 0;
$l39 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l38;
if (((((\is_int($v64 = $l36 + $l10) ? $v64 : namespace\__add64($l36, $l10))) === 0))) { goto B139; }
if (((((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))) === 0))) { goto B138; }
$l40 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if (((namespace\__loadI328U((($l3 + 4294967186) & 0xFFFFFFFF))))) { goto B148; }
$l35 = $l39;
$l30 = $l40;
goto B139;
B148:
$l38 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l41 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$l39 = $l40;
if ((($l41 === 3))) { continue 1; }
break;
}
$l35 = (\is_int($v64 = $l29 + $l10) ? $v64 : namespace\__add64($l29, $l10));
$l30 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
B139:
$l10 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
if (((($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B107; }
namespace\__storeI64($l9 + 2504, $l30);
namespace\f78(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 648522105);
namespace\__storeI64($l9 + 2944, 0);
namespace\__storeI32($l9 + 2940, 0);
namespace\__storeI64($l9 + 2952, (namespace\__loadI64($l9 + 24)));
namespace\__storeI6432($l9 + 2936, (namespace\__loadI64($l9 + 8)));
$l3 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l10 = $l29;
$l1 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadF64($l1));
if (((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B184; }
$t31 = namespace\__loadI64($l9 + 2120);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B182; }
$l2 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2112)) + $l3) & 0xFFFFFFFF))) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B195; }
if ((($l2 != (0.0)))) { goto B194; }
B195:
$l2 = 0.0;
B194:
namespace\__storeF64((namespace\f74(($l9 + 2936) & 0xFFFFFFFF, 8, 648522105)), $l2);
$t38 = namespace\__loadI64($l9 + 2144);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN)))) { goto B183; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ((namespace\__loadI32($l9 + 2136)) + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B184:
namespace\__storeF64($l9 + 2496, $l2);
$l42 = (\is_int($v64 = 0 - $l29) ? $v64 : namespace\__sub64(0, $l29));
$l43 = (namespace\__loadI32($l9 + 2936));
$l33 = ($l43 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l9 + 2944));
$l40 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B106; }
$l37 = (\is_int($v64 = $l42 + $l40) ? $v64 : namespace\__add64($l42, $l40));
$l3 = ($l40 & 0xFFFFFFFF);
$l44 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l34 = (($l3 * 112) & 0xFFFFFFFF);
$l31 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
$l32 = ($l43 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l45 = (namespace\f482($l0));
$t45 = namespace\__loadI64($l0 + 2648);
$l3 = (namespace\__loadI32($l0 + 3224));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN)))) { goto B251; }
$l41 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l41 + 744));
$l2 = (namespace\__loadF64($l41 + 896));
$l46 = 0.0;
$l10 = 0;
$l3 = $l44;
$l1 = $l34;
$l47 = (namespace\__loadF64($l41 + 888));
$l48 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = (\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10));
$l41 = (int)((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)));
if (($l41)) { goto B270; }
if ((($l10 !== 0))) { goto B278; }
$l49 = 0.0;
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B277; }
B278:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B250; }
$l49 = (namespace\__loadF64((($l33 + $l3) & 0xFFFFFFFF)));
B277:
$t58 = namespace\__loadI64($l9 + 2144);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B249; }
$t60 = namespace\__loadI64($l9 + 2120);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B248; }
$t62 = namespace\__loadI64($l9 + 2264);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t62 ^ \PHP_INT_MIN)))) { goto B247; }
$l50 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2112)) + $l3) & 0xFFFFFFFF)));
$l51 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2136)) + $l3) & 0xFFFFFFFF)));
$t68 = namespace\__loadI32($l9 + 2256);
F633::run(($l9 + 2688) & 0xFFFFFFFF, $l0, ($t68 + $l1) & 0xFFFFFFFF, $l48, $l2, $l39);
$l50 = $l51 - $l50;
$l48 = (namespace\__loadF64($l9 + 2688));
$l2 = $l45 - ($l48 - $l47);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B310; }
if ((($l2 != (0.0)))) { goto B309; }
B310:
$l2 = 0.0;
B309:
$l46 = ($l46 + $l49) + $l50;
if (((((int)(($l46 <= ($l2 + (0.02))))) === 0))) { goto B270; }
$l39 = (namespace\__loadI64($l9 + 2704));
$l2 = (namespace\__loadF64($l9 + 2696));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B270:
$l3 = (namespace\__loadI328U($l0 + 3270));
$l38 = (namespace\__loadI64($l9 + 2400));
if (($l41)) { goto B338; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B338; }
if (($l3 & 1)) { goto B338; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B246; }
goto B240;
B338:
$l1 = (int)(($l10 !== 0));
if (($l1)) { goto B349; }
if (($l3 & 1)) { goto B349; }
if (((($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B240; }
namespace\f48(324261052, 293);
namespace\__trap();
B349:
$l39 = ($l1) ? $l10 : 1;
$l10 = (\is_int($v64 = $l40 + $l39) ? $v64 : namespace\__add64($l40, $l39));
if (((($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B245; }
$l10 = (\is_int($v64 = $l30 - $l10) ? $v64 : namespace\__sub64($l30, $l10));
if (((($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B244; }
if ((($l10 === 0))) { goto B367; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B367; }
$l31 = (namespace\__loadI64($l9 + 2408));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B367; }
$l10 = (\is_int($v64 = $l31 - $l10) ? $v64 : namespace\__sub64($l31, $l10));
$l31 = (\is_int($v64 = $l39 - $l10) ? $v64 : namespace\__sub64($l39, $l10));
$l31 = ((($l38 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : $l38;
$l39 = ((($l10 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l31 : $l39) : $l38;
B367:
$l3 = ($l33 + $l44) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l10))) { goto B383; }
if ((($l10 !== 0))) { goto B389; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B388; }
B389:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B243; }
$l2 = (namespace\__loadF64($l3));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B388; }
$t97 = namespace\f482($l0);
if (((((int)(($l2 <= $t97))) === 0))) { goto B388; }
$t99 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l2 + $t99);
B388:
$l38 = (namespace\__loadI64($l9 + 2264));
if ((!namespace\__ltu64(((\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10))), $l38))) { goto B242; }
$l1 = (namespace\__loadI32($l9 + 2256));
$l2 = (namespace\__loadF64($l9 + 2352));
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B416; }
namespace\__store24($l9 + 2688, 0, $l38, $l1);
F642::run(($l9 + 2688) & 0xFFFFFFFF, $l38, $l38, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l1 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l1);
B416:
F635::run($l0, ($l1 + $l34) & 0xFFFFFFFF, $l2);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 112) & 0xFFFFFFFF;
continue 1;
}
B383:
$l3 = (namespace\__loadI32($l0 + 3224));
$t110 = namespace\__loadI32($l9 + 2536);
if ((($l3 === $t110))) { goto B442; }
namespace\__storeI32($l9 + 2536, $l3);
$l2 = (namespace\__loadF64($l0 + 3144));
goto B441;
B442:
$l2 = (namespace\__loadF64($l9 + 2520));
$l49 = (namespace\__loadF64($l0 + 3144));
if ((($l2 > $l49))) { goto B441; }
if ((($l49 != $l49))) { goto B441; }
if ((($l2 == $l49))) { goto B461; }
$l2 = $l49;
goto B441;
B461:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B441:
namespace\__storeF64($l9 + 2520, $l2);
$l40 = (\is_int($v64 = $l39 + $l40) ? $v64 : namespace\__add64($l39, $l40));
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { continue 2; }
$l10 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B241; }
namespace\__storeI64((($l43 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F485::run($l0);
continue 2;
B251:
namespace\f48(324261052, 130);
namespace\__trap();
B250:
namespace\f48(324261052, 177);
namespace\__trap();
B249:
namespace\f48(324261052, 186);
namespace\__trap();
B248:
namespace\f48(324261052, 192);
namespace\__trap();
B247:
namespace\f48(324261052, 201);
namespace\__trap();
B246:
namespace\f48(324261052, 272);
namespace\__trap();
B245:
namespace\f45(324261052, 311);
namespace\__trap();
B244:
namespace\f45(324261052, 309);
namespace\__trap();
B243:
namespace\f48(324261052, 368);
namespace\__trap();
B242:
namespace\f48(324261052, 395);
namespace\__trap();
B241:
namespace\f48(324261052, 438);
namespace\__trap();
B240:
namespace\__storeI64($l32, 0);
F485::run($l0);
continue 1;
}
break;
}
B183:
namespace\f48(324261052, 110);
namespace\__trap();
B182:
namespace\f48(324261052, 96);
namespace\__trap();
B138:
namespace\f48(324261052, 50);
namespace\__trap();
B108:
namespace\f48(324261052, 14);
namespace\__trap();
B107:
$l10 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
namespace\__storeI64($l9 + 2504, $l10);
$l43 = (namespace\__loadI328U($l1));
if (($l43)) { goto B551; }
$l44 = 0;
$l49 = 0.0;
$l2 = 0.0;
$l41 = 0;
$l3 = 0;
goto B550;
B551:
$t122 = namespace\__loadI64($l0 + 1568);
$l3 = (namespace\__loadI32($l1 + 92));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t122 ^ \PHP_INT_MIN)))) { goto B549; }
$l41 = ((namespace\__loadI32($l0 + 1560)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (int)((((namespace\__loadI328U($l41 + 3036)) & 6) === 2));
$l44 = (namespace\__loadI328U($l41 + 3088));
$l41 = (namespace\__loadI328U($l41 + 3087));
$l49 = (namespace\__loadF64($l1 + 32));
$l2 = (namespace\__loadF64($l1 + 16));
B550:
$t131 = namespace\__loadI64($l9 + 2192);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t131 ^ \PHP_INT_MIN)))) { goto B548; }
$l1 = (namespace\__loadI328U((((namespace\__loadI32($l9 + 2184)) + $l33) & 0xFFFFFFFF)));
if (($l3)) { goto B540; }
if (((($l41 & 255) === 0))) { goto B589; }
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B592; }
namespace\__store24($l9 + 2688, 0, $l31, $l32);
F642::run(($l9 + 2688) & 0xFFFFFFFF, $l31, $l31, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l32 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l32);
$l43 = (namespace\__loadI328U((($l32 + $l34) & 0xFFFFFFFF)));
B592:
$l3 = ($l32 + $l34) & 0xFFFFFFFF;
namespace\__storeI328($l3, 0);
if (((($l43 & 255) === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2832) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 104);
$t144 = namespace\__loadF64($l9 + 2352);
$t145 = namespace\__loadF64($l9 + 2496);
F480::run($l0, ($l9 + 2832) & 0xFFFFFFFF, $t144, $l41, $l44, $l2, $l49, $l1, $t145, (int)(($l29 === 0)), $l23, $l4, $l5, $l6, $l7, $l8);
continue 1;
B589:
if (((F483::run($l0, $l23, $l44, $l2, $l1)) & 1)) { goto B542; }
$t148 = namespace\__loadF64($l9 + 2496);
$l46 = $l2 - $t148;
$l41 = (namespace\__loadI328U($l0 + 3270));
if ((($l41 === 1))) { goto B543; }
if (((F484::run($l1)) & 1)) { goto B543; }
$l48 = (namespace\f482($l0));
if (((((int)(($l46 > ($l48 + (0.02))))) === 0))) { goto B634; }
F485::run($l0);
$l41 = (namespace\__loadI328U($l9 + 2304));
if ((($l41 !== 1))) { goto B541; }
$t157 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN)))) { goto B547; }
$l41 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B542; }
$t162 = namespace\__loadI64($l0 + 1568);
$l44 = (namespace\__loadI32($l41 + 92));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B546; }
$t165 = namespace\__loadF64($l9 + 2312);
$l51 = (($l29 === 0)) ? $l46 : ($l46 - $t165);
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1608) & 0xFFFFFFFF))))) { goto B660; }
$t169 = namespace\__loadF64($l9 + 2344);
$l41 = (namespace\__loadI328U($l9 + 2336));
$l50 = $l51 - (($l41) ? $t169 : (0.0));
goto B659;
B660:
$t171 = namespace\__loadI64($l0 + 2280);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B545; }
$l50 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2272)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l41 = (namespace\__loadI328U($l9 + 2336));
B659:
if (((($l41 & 255) !== 1))) { goto B682; }
$t178 = namespace\__loadF64($l9 + 2344);
$l45 = $l50 + $t178;
if ((($l51 < $l45))) { goto B682; }
if ((($l45 != $l45))) { goto B682; }
if ((($l51 == $l45))) { goto B691; }
$l51 = $l45;
goto B682;
B691:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
B682:
$l51 = $l51 - $l48;
$l46 = $l46 - $l48;
if ((($l50 < $l46))) { goto B700; }
if ((($l46 != $l46))) { goto B700; }
if ((($l50 == $l46))) { goto B706; }
$l50 = $l46;
goto B700;
B706:
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l50))[1]))))[1];
B700:
if ((($l51 > $l50))) { goto B714; }
if ((($l50 != $l50))) { goto B714; }
if ((($l51 == $l50))) { goto B719; }
$l51 = $l50;
goto B714;
B719:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B714:
if (((((int)(($l51 > (0.0)))) === 0))) { goto B542; }
$l46 = (namespace\f482($l0));
if ((($l51 < $l46))) { goto B729; }
if ((($l46 != $l46))) { goto B729; }
if ((($l51 == $l46))) { goto B736; }
$l51 = $l46;
goto B729;
B736:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
B729:
namespace\__storeI328($l0 + 3270, 0);
$t193 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l51 + $t193);
goto B542;
B634:
if ((($l46 > (0.0)))) { goto B544; }
if (((((int)(($l46 < (0.0)))) === 0))) { goto B542; }
$l48 = (namespace\__loadF64($l0 + 3144));
$l46 = $l46 + $l48;
if ((($l48 < (0.0)))) { goto B756; }
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B759; }
if ((($l46 != (0.0)))) { goto B756; }
B759:
$l46 = 0.0;
B756:
namespace\__storeF64($l0 + 3144, $l46);
goto B542;
B549:
namespace\f48(324261052, 484);
namespace\__trap();
B548:
namespace\f48(324261052, 518);
namespace\__trap();
B547:
namespace\f48(324261052, 617);
namespace\__trap();
B546:
namespace\f48(324261052, 631);
namespace\__trap();
B545:
namespace\f48(324261052, 649);
namespace\__trap();
B544:
$t200 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l46 + $t200);
goto B542;
B543:
if ((($l29 !== 0))) { goto B542; }
if ((($l41 === 0))) { goto B542; }
if (((((int)(($l46 > (0.0)))) === 0))) { goto B542; }
$t204 = namespace\f482($l0);
if (((((int)(($l46 <= $t204))) === 0))) { goto B542; }
$t206 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l46 + $t206);
B542:
$l41 = (namespace\__loadI328U($l9 + 2304));
B541:
namespace\__storeF64($l9 + 2496, $l49 + $l2);
if (((($l41 & 255) === 0))) { goto B540; }
$t209 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t209 ^ \PHP_INT_MIN)))) { goto B538; }
$l41 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B540; }
$t214 = namespace\__loadI64($l0 + 1568);
$l44 = (namespace\__loadI32($l41 + 92));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t214 ^ \PHP_INT_MIN)))) { goto B817; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1656) & 0xFFFFFFFF))))) { goto B816; }
$l38 = 0;
$l39 = 0;
goto B815;
B817:
namespace\f48(324261052, 776);
namespace\__trap();
B816:
$t220 = namespace\__loadI64($l0 + 2280);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t220 ^ \PHP_INT_MIN)))) { goto B539; }
$l39 = (namespace\__loadI64((((((namespace\__loadI32($l0 + 2272)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
$l38 = 1;
B815:
namespace\__storeI64($l9 + 2344, $l39);
namespace\__storeI64($l9 + 2336, $l38);
B540:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B848; }
$l38 = (namespace\__loadI64($l9 + 2240));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B847; }
$l41 = (namespace\__loadI32($l9 + 2232));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B848; }
if (((F484::run($l1)) & 1)) { goto B848; }
$t234 = namespace\__loadI64($l9 + 2512);
$t235 = namespace\__loadI32($l9 + 2112);
$l39 = (namespace\__loadI64($l9 + 2120));
$t237 = namespace\__loadI32($l9 + 2136);
$l40 = (namespace\__loadI64($l9 + 2144));
$t239 = namespace\__loadI32($l9 + 2160);
$l35 = (namespace\__loadI64($l9 + 2168));
$t241 = namespace\__loadI32($l9 + 2184);
$l36 = (namespace\__loadI64($l9 + 2192));
$t243 = namespace\__loadI32($l9 + 2208);
$l37 = (namespace\__loadI64($l9 + 2216));
$l2 = (F487::run($l29, $t234, (($l39 === 0)) ? 1299072 : $t235, $l39, (($l40 === 0)) ? 1299072 : $t237, $l40, (($l35 === 0)) ? 1299072 : $t239, $l35, (($l36 === 0)) ? 1299072 : $t241, $l36, (($l37 === 0)) ? 1299072 : $t243, $l37, $l41, $l38));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B848; }
$t247 = namespace\f482($l0);
if (((((int)(($l2 > ($t247 + (0.02))))) === 0))) { goto B848; }
$t249 = F471::run($l0);
if (((((int)(($l2 <= ($t249 + (0.02))))) === 0))) { goto B848; }
F485::run($l0);
B848:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B534; }
if (((((int)(((namespace\__loadF64($l9 + 2384)) > (0.0)))) === 0))) { goto B534; }
if (((namespace\__loadI328U($l9 + 2547)) & 1)) { goto B534; }
if (((namespace\__loadI328U($l9 + 2541)) & 1)) { goto B534; }
$l38 = (namespace\__loadI64($l9 + 2240));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B904; }
$l41 = (namespace\__loadI32($l9 + 2232));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B534; }
if (((F484::run($l1)) & 1)) { goto B534; }
$t266 = namespace\__loadI64($l9 + 2512);
$t267 = F783::run($l41, $l38, $l10, $t266);
$t268 = namespace\__loadI64($l9 + 2512);
if ((($t267 !== $t268))) { goto B534; }
$l52 = 1;
$t270 = namespace\__loadI32($l0 + 3224);
$t271 = namespace\__loadI32($l9 + 2528);
if ((($t270 !== $t271))) { goto B923; }
$t273 = namespace\__loadF64($l0 + 3144);
$t274 = namespace\__loadF64($l9 + 2448);
$t275 = namespace\__loadF64($l9 + 2376);
if (((((int)(($t273 <= (($t274 + $t275) + (0.5))))) === 0))) { goto B923; }
$l52 = 0;
B923:
$l2 = (namespace\f482($l0));
$t278 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t278 ^ \PHP_INT_MIN)))) { goto B937; }
$t280 = namespace\__loadI32($l9 + 2256);
$t281 = F637::run($l0, ($t280 + $l34) & 0xFFFFFFFF);
$l46 = $l2 - $t281;
$l2 = $l46 + (0.02);
if (((((int)(($l49 <= $l2))) === 0))) { goto B534; }
$t283 = namespace\__loadF64($l9 + 2480);
$l48 = $l49 + $t283;
$t284 = namespace\__loadF64($l9 + 2384);
if (((((int)((($l48 + $t284) > $l2))) === 0))) { goto B534; }
if ((((namespace\__loadI328U($l9 + 2542)) !== 1))) { goto B952; }
if (((namespace\__loadI328U($l9 + 2304)) & 255)) { goto B952; }
if (((((int)(($l48 <= $l2))) === 0))) { goto B534; }
B952:
$t291 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t291 ^ \PHP_INT_MIN)))) { goto B962; }
$l1 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B535; }
$l32 = (namespace\__loadI32($l0 + 1568));
$l53 = 0;
$l54 = ($l1 + 8) & 0xFFFFFFFF;
$l33 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = (namespace\__loadI32($l33 + 84));
if ((($l41 >= $l32))) { goto B976; }
$l44 = ($l33 + 40) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l44)) === 0))) { goto B535; }
$l1 = (namespace\__loadI328U($l33 + 102));
if ((($l1 === 5))) { goto B535; }
if ((($l1 === 10))) { goto B535; }
$l43 = (namespace\__loadI32($l0 + 1560));
$l41 = ($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F623::run($l41)) & 1)) { goto B535; }
if ((($l53 > 255))) { goto B535; }
if (((((namespace\__loadI328U($l41 + 3084)) & 255) === 2))) { goto B535; }
if (((((F662::run($l33, $l14)) & 1) === 0))) { goto B1004; }
if (((((F784::run($l33, $l14)) & 1) === 0))) { goto B535; }
goto B536;
B1004:
$l55 = (F631::run($l33));
$l38 = (namespace\__loadI64($l44));
if (($l55 & 1)) { goto B537; }
$l39 = 0;
$l55 = 1;
$l44 = (int)(($l1 !== 6));
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ((namespace\__mul32((($l39 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
$l10 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l10))) { goto B1032; }
$l41 = (namespace\__loadI32($l33 + 32));
if (($l44)) { goto B1037; }
$t321 = ((namespace\__loadI328U((((($l41 + $l1) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF))) + 4294967288) & 0xFFFFFFFF;
if ($t321 === 0) { goto B1037; } elseif ($t321 === 1) { goto B1029; } elseif ($t321 === 2) { goto B1037; } else { goto B1029; }
B1037:
$l41 = ($l41 + $l1) & 0xFFFFFFFF;
if (((F785::run((namespace\__loadI32($l41)), $l14)) & 1)) { goto B1029; }
$l41 = (namespace\__loadI32($l41));
if ((($l41 >= $l32))) { goto B1031; }
if (((namespace\__loadI328U((((($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))))) { goto B1029; }
$l39 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = $l55 & 1;
$l55 = 0;
$l40 = $l10;
if (($l1)) { continue 2; }
goto B536;
B1032:
if (($l55 & 1)) { goto B535; }
if (((($l40 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1030; }
namespace\f48(954090649, 126);
namespace\__trap();
B1031:
namespace\f48(954090649, 99);
namespace\__trap();
B1030:
$l53 = ($l53 + 1) & 0xFFFFFFFF;
$l33 = ((namespace\__loadI32($l33 + 32)) + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
continue 3;
B1029:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B976:
namespace\f48(954090649, 1);
namespace\__trap();
B962:
namespace\f48(324261052, 966);
namespace\__trap();
B937:
namespace\f48(324261052, 922);
namespace\__trap();
B904:
namespace\f48(324261052, 881);
namespace\__trap();
B847:
namespace\f48(324261052, 809);
namespace\__trap();
B539:
namespace\f48(324261052, 792);
namespace\__trap();
B538:
namespace\f48(324261052, 771);
namespace\__trap();
B537:
$t333 = namespace\__loadI6432U($l41 + 3000);
$t334 = namespace\__loadI6432U($l41 + 2996);
if ((namespace\__ltu64($l38, ((\is_int($v64 = $t333 + $t334) ? $v64 : namespace\__add64($t333, $t334)))))) { goto B535; }
B536:
$l2 = (F786::run($l54, $l14, $l13, 0));
$l1 = (namespace\__loadI32($l0 + 3224));
namespace\__storeI32($l9 + 2320, $l1);
$l2 = ($l46 - ($l49 - $l2)) + (0.1);
namespace\__storeF64($l9 + 2328, $l2);
$l10 = (namespace\__loadI64($l0 + 2648));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1121; }
$l41 = (namespace\__loadI32($l0 + 2640));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t341 = namespace\__loadF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l2 = $l2 + $t341;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B1131; }
namespace\__store24($l9 + 2688, 0, $l10, $l41);
F618::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
$l41 = (namespace\__loadI32($l9 + 2688));
$l10 = (namespace\__loadI64($l9 + 2696));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 2704)), $l10, $l41);
B1131:
namespace\__storeF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
goto B534;
B1121:
namespace\f48(324261052, 1008);
namespace\__trap();
B535:
if (($l52)) { goto B1156; }
if (((((F685::run($l0)) & 1) === 0))) { goto B534; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B534; }
B1156:
F485::run($l0);
B534:
$l10 = (namespace\__loadI64($l9 + 2264));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1168; }
$l1 = (namespace\__loadI32($l9 + 2256));
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B1175; }
namespace\__store24($l9 + 2688, 0, $l10, $l1);
F642::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l1 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l1);
B1175:
$l1 = ($l1 + $l34) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l9 + 2688) & 0xFFFFFFFF, $l1, 112);
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 2688) & 0xFFFFFFFF, 112);
if ((($l3 === 0))) { goto B1197; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2576) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF, 112);
$t361 = namespace\f74($l19, 112, 648522105);
namespace\__copy($__bloodpdfEngineM, $t361, ($l9 + 2576) & 0xFFFFFFFF, 112);
continue 1;
B1197:
namespace\__storeI328($l9 + 2824, (namespace\__loadI328U($l9 + 2548)));
namespace\__storeF64($l9 + 2816, (namespace\__loadF64($l9 + 2424)));
namespace\__storeF64($l9 + 2808, (namespace\__loadF64($l9 + 2432)));
namespace\__storeI328($l9 + 2800, 1);
$t365 = namespace\__loadF64($l9 + 2352);
$t366 = namespace\__loadI328U($l9 + 2304);
$l3 = (F619::run($l0, ($l9 + 56) & 0xFFFFFFFF, $t365, $t366, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 2800) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8));
if ((((namespace\__loadI328U($l9 + 56)) !== 1))) { goto B1216; }
F630::run(($l9 + 56) & 0xFFFFFFFF);
B1216:
if (((($l3 & 1) === 0))) { goto B1222; }
$l10 = (namespace\__loadI64($l9 + 2560));
if ((($l10 === 0))) { goto B97; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2560, $l10);
$t373 = namespace\__loadI32($l9 + 2552);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1304) & 0xFFFFFFFF, ($t373 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 1928) & 0xFFFFFFFF, 624);
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
F677::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF);
F677::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 1304) & 0xFFFFFFFF);
continue 2;
B1222:
$l3 = (namespace\__loadI32($l0 + 3224));
$t375 = namespace\__loadI32($l9 + 2536);
if ((($l3 === $t375))) { goto B1239; }
namespace\__storeI32($l9 + 2536, $l3);
namespace\__storeF64($l9 + 2520, (namespace\__loadF64($l0 + 3144)));
continue 1;
B1239:
$l49 = (namespace\__loadF64($l9 + 2520));
$l2 = (namespace\__loadF64($l0 + 3144));
if ((($l49 > $l2))) { goto B1250; }
if ((($l2 != $l2))) { goto B1250; }
if ((($l49 == $l2))) { goto B1259; }
$l49 = $l2;
goto B1250;
B1259:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B1250:
namespace\__storeF64($l9 + 2520, $l49);
continue 1;
B1168:
namespace\f48(324261052, 1035);
namespace\__trap();
B106:
if ((((namespace\__loadI64($l9 + 2952)) === 0))) { continue 1; }
namespace\f85($l43);
continue 1;
}
B97:
$l10 = (namespace\__loadI64($l0 + 2648));
$l1 = (namespace\__loadI32($l9 + 2320));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1287; }
$l3 = (namespace\__loadI32($l0 + 2640));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t389 = namespace\__loadF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$t390 = namespace\__loadF64($l9 + 2328);
$l2 = $t389 - $t390;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B1300; }
namespace\__store24($l9 + 56, 0, $l10, $l3);
F618::run(($l9 + 56) & 0xFFFFFFFF, $l10, $l10, 1665775623);
$l3 = (namespace\__loadI32($l9 + 56));
$l10 = (namespace\__loadI64($l9 + 64));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 72)), $l10, $l3);
B1300:
namespace\__storeF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
if ((((namespace\__loadI328U($l9 + 2543)) !== 1))) { goto B1321; }
$t398 = namespace\__loadF64($l9 + 2392);
$t399 = namespace\__loadF64($l9 + 2384);
$l2 = $t398 - $t399;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1326; }
if ((($l2 != (0.0)))) { goto B1325; }
B1326:
$l2 = 0.0;
B1325:
$t402 = namespace\__loadI32($l9 + 2528);
$t403 = namespace\__loadF64($l9 + 2448);
F660::run($l0, $t402, $l2 + $t403);
namespace\__storeI64($l9 + 2480, 0);
if ((((namespace\__loadI64($l9 + 2128)) === 0))) { goto B1341; }
namespace\f85((namespace\__loadI6432U($l9 + 2112)));
B1341:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2152)) === 0))) { goto B1351; }
namespace\f85((namespace\__loadI6432U($l9 + 2136)));
B1351:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2176)) === 0))) { goto B1361; }
namespace\f85((namespace\__loadI6432U($l9 + 2160)));
B1361:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2200)) === 0))) { goto B1371; }
namespace\f85((namespace\__loadI6432U($l9 + 2184)));
B1371:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2224)) === 0))) { goto B1381; }
namespace\f85((namespace\__loadI6432U($l9 + 2208)));
B1381:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2248)) === 0))) { goto B1391; }
namespace\f85((namespace\__loadI6432U($l9 + 2232)));
B1391:
namespace\__zero24($l22);
$t422 = namespace\__loadI32($l9 + 2256);
$t423 = namespace\__loadI64($l9 + 2264);
$t424 = namespace\__loadI64($l9 + 2272);
F659::run($t422, $t423, $t424);
namespace\__zero24($l28);
goto B1320;
B1321:
if ((((namespace\__loadI64($l9 + 2128)) === 0))) { goto B1410; }
namespace\f85((namespace\__loadI6432U($l9 + 2112)));
B1410:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2152)) === 0))) { goto B1420; }
namespace\f85((namespace\__loadI6432U($l9 + 2136)));
B1420:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2176)) === 0))) { goto B1430; }
namespace\f85((namespace\__loadI6432U($l9 + 2160)));
B1430:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2200)) === 0))) { goto B1440; }
namespace\f85((namespace\__loadI6432U($l9 + 2184)));
B1440:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2224)) === 0))) { goto B1450; }
namespace\f85((namespace\__loadI6432U($l9 + 2208)));
B1450:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2248)) === 0))) { goto B1460; }
namespace\f85((namespace\__loadI6432U($l9 + 2232)));
B1460:
namespace\__zero24($l22);
$t443 = namespace\__loadI32($l9 + 2256);
$t444 = namespace\__loadI64($l9 + 2264);
$t445 = namespace\__loadI64($l9 + 2272);
F659::run($t443, $t444, $t445);
namespace\__zero24($l28);
$t446 = namespace\__loadI32($l0 + 3224);
$t447 = namespace\__loadI32($l9 + 2536);
if ((($t446 !== $t447))) { goto B1320; }
$l2 = (namespace\__loadF64($l9 + 2520));
$t450 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l2 > $t450))) === 0))) { goto B1320; }
namespace\__storeF64($l0 + 3144, $l2);
B1320:
F779::run(($l9 + 1280) & 0xFFFFFFFF, $l23, 3);
if ((((namespace\__loadI328U($l9 + 1280)) !== 1))) { goto B1489; }
$t454 = namespace\__loadF64($l9 + 1296);
$t455 = namespace\__loadF64($l9 + 2440);
if (((((int)(($t454 <= ($t455 + (0.5))))) === 0))) { goto B1489; }
$l2 = (namespace\__loadF64($l9 + 1288));
$l3 = (namespace\__loadI32($l9 + 1284));
$l1 = (namespace\__loadI32($l0 + 3224));
if ((($l3 > $l1))) { goto B1499; }
if ((($l3 !== $l1))) { goto B1489; }
$t462 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l2 > ($t462 + (0.01))))) === 0))) { goto B1489; }
B1499:
namespace\__storeI32($l0 + 3224, $l3);
$t464 = namespace\__loadI64($l0 + 2648);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t464 ^ \PHP_INT_MIN)))) { goto B1286; }
$l3 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 32, (namespace\__loadI64((($l3 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 40, (namespace\__loadI64((($l3 + 576) & 0xFFFFFFFF))));
$l10 = (namespace\__loadI64((($l3 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 48, $l10);
if ((($l10 > 0))) { goto B1526; }
if ((($l10 !== -5764607523034234880))) { goto B1525; }
B1526:
namespace\f73(($l9 + 32) & 0xFFFFFFFF);
B1525:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B1534; }
namespace\f64($l12);
B1534:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l9 + 48)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l9 + 40)));
namespace\__storeI64($l12, (namespace\__loadI64($l9 + 32)));
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l2);
B1489:
$t477 = namespace\__loadI328U($l9 + 2541);
$t478 = namespace\__loadI328U($l9 + 2542);
$l3 = $t477 | $t478;
if (((namespace\__loadI328U($l0 + 3270)))) { goto B1552; }
$l2 = (namespace\__loadF64($l9 + 2480));
$l49 = (namespace\f482($l0));
if ((($l2 < $l49))) { goto B1556; }
if ((($l49 != $l49))) { goto B1556; }
if ((($l2 == $l49))) { goto B1565; }
$l2 = $l49;
goto B1556;
B1565:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1556:
$t486 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l2 + $t486);
$l2 = (namespace\__loadF64($l9 + 2480)) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1576; }
if ((($l2 != (0.0)))) { goto B1575; }
B1576:
$l2 = 0.0;
B1575:
$t490 = namespace\__loadF64($l0 + 3168);
namespace\__storeF64($l0 + 3168, $l2 + $t490);
B1552:
if (($l3 & 1)) { goto B1590; }
$l46 = (namespace\__loadF64($l0 + 3168));
$l2 = (namespace\__loadF64($l9 + 2488));
goto B1589;
B1590:
$l2 = (namespace\__loadF64($l9 + 2488));
namespace\__storeF64($l0 + 3168, $l2);
$l46 = $l2;
B1589:
$t495 = namespace\__loadF64($l9 + 2392);
$l49 = (namespace\__loadF64($l9 + 2384));
$l2 = ($t495 - $l49) - ($l46 - $l2);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1280; }
if ((($l2 == (0.0)))) { goto B1281; }
if (((((int)(($l2 > (0.5)))) === 0))) { goto B1281; }
$l33 = (namespace\__loadI32($l0 + 3224));
$l1 = (namespace\__loadI32($l9 + 2528));
$l41 = (int)(($l33 === $l1));
if ((((($l3 | $l41) & 1) === 0))) { goto B1281; }
if ((($l41 === 0))) { goto B1621; }
$t504 = namespace\__loadF64($l0 + 3144);
$t505 = namespace\__loadF64($l9 + 2448);
$l49 = $t504 - $t505;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B1624; }
if ((($l49 != (0.0)))) { goto B1284; }
B1624:
$l49 = 0.0;
goto B1284;
B1621:
$l40 = (namespace\__loadI64($l0 + 2648));
if (((($l1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1285; }
namespace\f48(832887811, 259);
namespace\__trap();
B1287:
namespace\f48(832887811, 61);
namespace\__trap();
B1286:
namespace\f48(832887811, 149);
namespace\__trap();
B1285:
$l3 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B1283; }
$l41 = (namespace\__loadI32($l0 + 2640));
$t512 = namespace\__loadF64((((($l41 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
$l48 = (namespace\__loadF64($l0 + 3160));
$t514 = namespace\__loadF64($l9 + 2448);
$l49 = ($t512 - $l48) - $t514;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B1653; }
if ((($l49 != (0.0)))) { goto B1652; }
B1653:
$l49 = 0.0;
B1652:
$l41 = ($l41 + 916) & 0xFFFFFFFF;
$l35 = $l33;
$l10 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = ((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l40;
$l38 = ((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l35;
$l1 = ($l41 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l1;
if ((($l38 === $l10))) { goto B1676; }
if ((($l39 === $l10))) { goto B1282; }
$l1 = ($l3 + 920) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if (((namespace\__loadI328U($l3)))) { continue 1; }
break;
}
$t521 = namespace\__loadF64((($l3 + 4294966380) & 0xFFFFFFFF) + 856);
$t522 = namespace\__loadF64($l0 + 3152);
$l46 = ($t521 - $l48) - $t522;
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1692; }
if ((($l46 != (0.0)))) { goto B1691; }
B1692:
$l46 = 0.0;
B1691:
$l49 = $l49 + $l46;
continue 1;
B1676:
break;
}
$t525 = namespace\__loadF64($l0 + 3144);
$t526 = namespace\__loadF64($l0 + 3152);
$l46 = $t525 - $t526;
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1709; }
if ((($l46 != (0.0)))) { goto B1708; }
B1709:
$l46 = 0.0;
B1708:
$l49 = $l49 + $l46;
B1284:
if (((((int)(($l2 > ($l49 + (0.02))))) === 0))) { goto B1281; }
$l46 = (namespace\f482($l0));
$l48 = (namespace\__loadF64($l0 + 3144));
$l2 = $l2 - $l49;
if (((((int)(($l2 <= ($l46 + (0.02))))) === 0))) { goto B1728; }
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l2 + $l48);
goto B1281;
B1728:
$l3 = 0;
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l46 + $l48);
$l2 = $l2 - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 > (0.02)))) === 0))) { goto B1281; }
if ((($l3 > 255))) { goto B1281; }
if (((((int)(((F471::run($l0)) >= (1.0)))) === 0))) { goto B1281; }
F485::run($l0);
$l49 = $l2;
$l46 = (namespace\f482($l0));
if ((($l2 < $l46))) { goto B1751; }
$l49 = $l2;
if ((($l46 != $l46))) { goto B1751; }
if ((($l2 == $l46))) { goto B1759; }
$l49 = $l46;
goto B1751;
B1759:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1751:
namespace\__storeI328($l0 + 3270, 0);
$t541 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l49 + $t541);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l49;
continue 1;
}
B1283:
namespace\f45(832887811, 278);
namespace\__trap();
B1282:
namespace\f48(832887811, 286);
namespace\__trap();
B1281:
$l49 = (namespace\__loadF64($l9 + 2384));
B1280:
namespace\__storeF64($l0 + 3152, (namespace\__loadF64($l9 + 2360)));
namespace\__storeF64($l0 + 3160, (namespace\__loadF64($l9 + 2368)));
if (((((int)(($l49 > (0.0)))) === 0))) { goto B1788; }
$l49 = (namespace\f482($l0));
$l2 = (namespace\__loadF64($l9 + 2384));
if (((((int)(($l2 > ($l49 + (0.02))))) === 0))) { goto B1793; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B1793; }
F485::run($l0);
$l2 = (namespace\__loadF64($l9 + 2384));
B1793:
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, (namespace\__loadF64($l0 + 3144)) + $l2);
B1788:
$l39 = (namespace\__loadI64($l9 + 2288));
if ((($l39 === 0))) { goto B1810; }
$l2 = 0.0;
$l1 = 0;
if ((((namespace\__loadI328U($l9 + 2545)) === 0))) { goto B1817; }
$t557 = namespace\__loadI32($l0 + 3224);
$t558 = namespace\__loadI32($l0 + 3232);
if ((($t557 <= $t558))) { goto B1817; }
if (((((namespace\__loadI328U($l9 + 1928)) & 255) === 0))) { goto B1817; }
$t562 = F476::run($l0);
$t563 = namespace\__loadF64($l0 + 3144);
$t564 = namespace\__loadF64($l9 + 1944);
$t565 = namespace\__loadF64($l9 + 1960);
$l2 = ($t562 + $t563) - ($t564 + $t565);
$l1 = 1;
$l39 = (namespace\__loadI64($l9 + 2288));
B1817:
$l41 = (namespace\__loadI32($l9 + 2280));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
$l38 = (namespace\__loadI64($l9 + 2296));
namespace\__storeI64($l19 + 16, 0);
F659::run(0, 0, 0);
namespace\__zero24($l19);
$l10 = $l39;
$l3 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1850; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 1056) & 0xFFFFFFFF, $l3, 112);
if ((($l38 !== 0))) { goto B1856; }
if ((((namespace\__loadI328U($l9 + 1056)) !== 1))) { goto B1856; }
F787::run(($l9 + 1056) & 0xFFFFFFFF);
B1856:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1168) & 0xFFFFFFFF, ($l9 + 1056) & 0xFFFFFFFF, 112);
$t573 = namespace\__loadF64($l9 + 2352);
F620::run($l0, ($l9 + 1168) & 0xFFFFFFFF, $t573, $l1, $l2, $l4, $l5, $l6, $l7, $l8);
if ((((namespace\__loadI328U($l9 + 1168)) !== 1))) { goto B1867; }
F630::run(($l9 + 1168) & 0xFFFFFFFF);
B1867:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B1850:
$l10 = (namespace\__loadI64(0 + 1298840));
$l40 = $l10 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1)))) | ($l10 & -4294967296));
F659::run($l41, ($l41) ? ((($l38 === 0)) ? $l39 : 0) : $l39, $l38);
namespace\__storeI6432(0 + 1298840, $l10);
goto B1809;
B1810:
$t577 = namespace\__loadI32($l9 + 2280);
$t578 = namespace\__loadI64($l9 + 2296);
F659::run($t577, 0, $t578);
namespace\__zero24($l19);
B1809:
namespace\__storeI32($l0 + 3232, (namespace\__loadI32($l9 + 2532)));
namespace\__storeF64($l0 + 3176, (namespace\__loadF64($l9 + 2464)));
namespace\__storeF64($l0 + 3184, (namespace\__loadF64($l9 + 2472)));
if ((((namespace\__loadI328U($l9 + 2544)) !== 1))) { goto B1901; }
$l3 = (namespace\__loadI32($l9 + 2528));
if ((((namespace\__loadI328U($l9 + 2550)) === 0))) { goto B1907; }
F739::run(($l9 + 56) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l9 + 56)))) { goto B1907; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, $l17, 240);
$l1 = (namespace\__loadI32($l9 + 1044));
$l3 = (($l1 > $l3)) ? $l1 : $l3;
F740::run(($l9 + 816) & 0xFFFFFFFF);
B1907:
$l1 = (namespace\__loadI328U($l9 + 1928));
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, $l16, 111);
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
if ((($l1 === 0))) { goto B1900; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 712) & 0xFFFFFFFF, $l15, 104);
$t592 = namespace\__loadF64($l9 + 2352);
$t593 = namespace\__loadI32($l9 + 2528);
$t594 = namespace\__loadF64($l9 + 2448);
$t595 = namespace\__loadI64($l9 + 2456);
$t596 = namespace\__loadI32($l9 + 2088);
$l10 = (namespace\__loadI64($l9 + 2096));
$t598 = namespace\__loadF64($l9 + 2376);
$t599 = namespace\__loadF64($l9 + 2384);
$t600 = namespace\__loadI328U($l9 + 2546);
$t601 = namespace\__loadF64($l9 + 2416);
$t602 = namespace\__loadF64($l9 + 2432);
F741::run($l0, ($l9 + 712) & 0xFFFFFFFF, $t592, $t593, $t594, $t595, (($l10 === 0)) ? 1299072 : $t596, $l10, $t598, $t599, $t600, $t601, (int)(($t602 >= (0.0))), $l3);
$t603 = namespace\__loadI32($l9 + 744);
$t604 = namespace\__loadI64($l9 + 752);
$t605 = namespace\__loadI64($l9 + 760);
namespace\f538($t603, $t604, $t605);
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1899; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
goto B1899;
B1901:
if ((((namespace\__loadI328U($l9 + 1928)) !== 1))) { goto B1952; }
F630::run(($l9 + 1928) & 0xFFFFFFFF);
B1952:
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1899; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
goto B1899;
B1900:
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1899; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
B1899:
namespace\__zero24($l18);
if ((((namespace\__loadI328U($l9 + 2549)) !== 1))) { goto B1975; }
$l3 = (namespace\__loadI32($l0 + 3248));
if ((($l3 === 0))) { goto B1975; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 3248, $l3);
if (($l3)) { goto B1975; }
$t622 = namespace\__loadI6432U($l0 + 3224);
F488::run($l0, $l4, $l5, $l6, $l7, $l8, $t622);
B1975:
$t623 = namespace\__loadI328U($l9 + 2540);
F627::run($l0, $t623);
$l10 = (namespace\__loadI64($l9 + 2560));
if ((($l10 === 0))) { continue 1; }
$l1 = (namespace\__loadI32($l0 + 3224));
$l3 = ((namespace\__loadI32($l9 + 2552)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l41 = ($l3 + 4294967280) & 0xFFFFFFFF;
$t628 = namespace\__loadI32($l41);
if ((($l1 === $t628))) { goto B1996; }
namespace\__storeI32($l41, $l1);
$t630 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64((($l3 + 4294967264) & 0xFFFFFFFF), $t630);
continue 1;
B1996:
$l3 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l3));
$l2 = (namespace\__loadF64($l0 + 3144));
if ((($l49 > $l2))) { goto B2010; }
if ((($l2 != $l2))) { goto B2010; }
if ((($l49 == $l2))) { goto B2020; }
$l49 = $l2;
goto B2010;
B2020:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B2010:
namespace\__storeF64($l3, $l49);
continue 1;
}
B56:
$t636 = namespace\__loadI32($l9 + 2552);
$t637 = namespace\__loadI64($l9 + 2568);
F788::run($t636, $l10, $t637);
$__bloodpdfEngineG0 = ($l9 + 2960) & 0xFFFFFFFF;
}
}
