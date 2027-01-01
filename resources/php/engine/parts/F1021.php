<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1021 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l13 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
if ((($l5 === 0))) { goto B26; }
$l15 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l16 = $l6 & 1;
$l17 = (2 - $l16) & 0xFFFFFFFF;
$l18 = ($l16 + 1) & 0xFFFFFFFF;
$l19 = ($l10 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l14))) { goto B39; }
$l20 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = $l20 ^ 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l14))) { goto B52; }
$l21 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l22 = namespace\__add64(((((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 2), -2);
$l14 = 0;
$l23 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l23;
if ((($l21 === $l14))) { goto B34; }
if ((($l22 === $l14))) { goto B34; }
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l23));
if ((($l20 >= $l19))) { goto B68; }
$l24 = (namespace\__loadI32($l15));
if ((($l24 >= $l19))) { goto B60; }
$l25 = (namespace\__loadI32((($l15 + 8) & 0xFFFFFFFF)));
if ((($l25 >= $l19))) { goto B59; }
$l15 = (namespace\__loadI328U((($l9 + $l24) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI328U((($l9 + $l25) & 0xFFFFFFFF)));
$l20 = ($l9 + $l20) & 0xFFFFFFFF;
$t14 = ((namespace\__loadI328U($l20)) + 4294967290) & 0xFFFFFFFF;
if ($t14 === 0) { goto B89; } elseif ($t14 === 1) { goto B86; } elseif ($t14 === 2) { goto B88; } else { goto B86; }
B89:
$l25 = $l15 & 255;
$l15 = 4;
if ((($l25 !== 4))) { goto B86; }
if (((($l24 & 255) === 4))) { goto B87; }
goto B86;
B88:
if (((($l15 & 254) !== 4))) { goto B86; }
if (((($l15 & 255) !== ($l24 & 255)))) { goto B86; }
B87:
namespace\__storeI328($l20, $l15);
B86:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B68:
break;
}
namespace\f48(1158896503, 153);
namespace\__trap();
B60:
namespace\f48(1158896503, 157);
namespace\__trap();
B59:
namespace\f48(1158896503, 166);
namespace\__trap();
B52:
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B48; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l24 = ($l9 + $l23) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l24));
if (((((($l23 + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B129; }
$l20 = 0;
if (((($l23 & 255) !== 3))) { continue 2; }
$l15 = 2;
goto B49;
B129:
$l15 = ($l15 + 4) & 0xFFFFFFFF;
if (((((int)((($l23 & 255) !== 4))) | $l20) & 1)) { continue 1; }
break;
}
$l15 = 5;
B49:
namespace\__storeI328($l24, $l15);
$l20 = 1;
continue 1;
B48:
break;
}
namespace\f48(1158896503, 91);
namespace\__trap();
B39:
$l20 = ($l15 + 4) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l20));
if ((($l23 >= $l19))) { goto B157; }
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23)) !== 9))) { goto B163; }
$l24 = $l7;
if ((($l14 === 0))) { goto B169; }
$l15 = (namespace\__loadI32($l15));
$l21 = $l15;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B36; }
$l24 = 0;
if (((((((namespace\__loadI328U((($l2 + $l15) & 0xFFFFFFFF))) + 4294967279) & 0xFFFFFFFF) & 255) < 4))) { goto B169; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B35; }
$l24 = (namespace\__loadI328U((($l9 + $l15) & 0xFFFFFFFF)));
B169:
namespace\__storeI328($l23, $l24);
B163:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = $l20;
continue 1;
B157:
break;
}
namespace\f48(1158896503, 38);
namespace\__trap();
B36:
namespace\f48(1158896503, 59);
namespace\__trap();
B35:
namespace\f48(1158896503, 75);
namespace\__trap();
B34:
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l14;
if (((($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B208; }
$l14 = $l5;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 0))) { goto B216; }
$l14 = 0;
$l23 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = (int)((($l23 & 255) !== 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l14))) { goto B226; }
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B221; }
$l20 = ($l9 + $l23) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l20));
if (((((($l23 + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B227; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
if (((($l23 & 255) !== 4))) { continue 1; }
if (($l24)) { continue 1; }
break;
}
$l23 = 1;
namespace\__storeI328($l20, 1);
continue 1;
B227:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B226:
break;
}
$l21 = 0;
namespace\__zero24($l13 + 72);
namespace\__storeI64($l13 + 48, 0);
namespace\__storeI64($l13 + 56, 0);
namespace\__storeI64($l13 + 64, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI64($l13 + 32, 0);
namespace\__storeI64($l13 + 40, 0);
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI64($l13 + 16, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l5))) { goto B278; }
$l25 = ($l21 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32((($l4 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l14 = $l15;
if (((($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B277; }
namespace\f48(1158896503, 401);
namespace\__trap();
B278:
if ((((namespace\__loadI64($l13 + 64)) === 0))) { goto B290; }
namespace\f85((namespace\__loadI6432U($l13 + 48)));
B290:
if ((((namespace\__loadI64($l13 + 88)) === 0))) { goto B276; }
namespace\f85((namespace\__loadI6432U($l13 + 72)));
goto B276;
B277:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if (((namespace\__loadI328U((($l9 + $l15) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B274; }
$l23 = 12296;
$l26 = (namespace\__loadI32((($l0 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l27 = ($l26 + 4294958295) & 0xFFFFFFFF;
$t58 = $l27;
if ($t58 === 0) { goto B311; } elseif ($t58 === 1) { goto B313; } else { goto B312; }
B313:
$l23 = 12297;
goto B311;
B312:
$l23 = $l26;
if ((($l26 > 65535))) { goto B273; }
B311:
$l15 = 1218868;
$l14 = -2;
$l20 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if ((((21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B273; }
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l24 = ($l15 + 4) & 0xFFFFFFFF;
$l15 = $l24;
if ((((namespace\__loadI3216U($l23)) !== $l20))) { continue 1; }
break;
}
$t63 = namespace\__loadI64($l13 + 80);
if ((!((62 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B275; }
if ((((namespace\__loadI64($l13 + 64)) === 0))) { goto B346; }
namespace\f85((namespace\__loadI6432U($l13 + 48)));
B346:
if ((((namespace\__loadI64($l13 + 88)) === 0))) { goto B353; }
namespace\f85((namespace\__loadI6432U($l13 + 72)));
B353:
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI64($l13 + 32, 0);
B276:
$l28 = (namespace\__loadI64($l13 + 8));
$l29 = (((1 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : 1;
$l30 = (namespace\__loadI64($l13 + 32));
$l22 = (((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : 1;
$l27 = 0;
$l26 = (namespace\__loadI32($l13));
$l25 = (namespace\__loadI32($l13 + 24));
$l14 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l22))) { goto B379; }
if ((($l14 === $l29))) { goto B378; }
$l21 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI32((($l25 + $l15) & 0xFFFFFFFF)));
$l0 = (namespace\__loadI32((($l26 + $l15) & 0xFFFFFFFF)));
$l15 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B393; }
$l14 = 0;
goto B377;
B393:
$l23 = ($l25 + $l15) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l23));
if ((($l20 <= $l24))) { goto B377; }
namespace\__storeI32((($l23 + 4) & 0xFFFFFFFF), $l20);
$l23 = ($l26 + $l15) & 0xFFFFFFFF;
$t82 = namespace\__loadI32($l23);
namespace\__storeI32((($l23 + 4) & 0xFFFFFFFF), $t82);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B379:
$l0 = ($l4 + 4) & 0xFFFFFFFF;
$l31 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l30))) { goto B431; }
if ((($l14 !== $l28))) { goto B430; }
namespace\f48(1158896503, 570);
namespace\__trap();
B431:
if ((((namespace\__loadI64($l13 + 16)) === 0))) { goto B439; }
namespace\f85($l26);
B439:
if ((((namespace\__loadI64($l13 + 40)) === 0))) { goto B445; }
namespace\f85($l25);
B445:
$l14 = 0;
goto B429;
B430:
$l32 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32((($l26 + $l15) & 0xFFFFFFFF)));
$l29 = $l33;
$l20 = 0;
$l24 = (namespace\__loadI32((($l25 + $l15) & 0xFFFFFFFF)));
$l27 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
$l23 = ($l0 + $l27) & 0xFFFFFFFF;
$l15 = $l23;
$l34 = $l24;
$l21 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B469; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B419; }
$l24 = (namespace\__loadI32($l15));
if ((($l24 >= $l19))) { goto B420; }
$l22 = (namespace\__loadI648U((($l9 + $l24) & 0xFFFFFFFF)));
$l24 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((namespace\__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
if (((($l24 & 3) !== $l18))) { goto B480; }
$l20 = $l18;
goto B468;
B480:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l20 = ((int)((($l24 & 255) === $l17))) | $l20;
continue 1;
}
B469:
$l14 = $l32;
if (((($l20 & 1) === 0))) { continue 1; }
$l15 = ($l31 + $l27) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((((int)(($l14 === 0))) === 0))) { goto B503; }
$l20 = $l7;
goto B468;
B503:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B421; }
$l20 = (namespace\__loadI32($l15));
if ((($l20 >= $l19))) { goto B422; }
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$l22 = (namespace\__loadI648U((($l9 + $l20) & 0xFFFFFFFF)));
$l20 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((namespace\__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
if (((($l20 & 3) === 0))) { continue 1; }
break;
}
B468:
if ((!(($l34 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B423; }
$l15 = (namespace\__loadI32((($l4 + $l27) & 0xFFFFFFFF)));
if ((($l15 >= $l19))) { goto B424; }
namespace\__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
if ((!(($l29 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B425; }
$l24 = ($l33 << (2 & 31)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l4 + $l24) & 0xFFFFFFFF)));
if ((($l15 >= $l19))) { goto B426; }
namespace\__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l21))) { goto B418; }
$l15 = (namespace\__loadI32($l23));
$l14 = $l15;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B427; }
if ((((namespace\__loadI328U((($l2 + $l15) & 0xFFFFFFFF))) !== 9))) { goto B418; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B428; }
namespace\__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B429:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B564; }
$l15 = $l6 & 255;
$l25 = ($l15 + 2) & 0xFFFFFFFF;
$l26 = (int)((($l25 & 255) !== $l25));
$l24 = ($l15 + 1) & 0xFFFFFFFF;
$l2 = (int)((($l24 & 255) !== $l24));
$l20 = $l6 | 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B26; }
$l19 = (namespace\__loadI32($l4));
$l14 = $l19;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B578; }
$l23 = (namespace\__loadI328U((($l9 + $l19) & 0xFFFFFFFF)));
if (($l16)) { goto B589; }
$l15 = $l20;
if ((($l23 === 2))) { goto B593; }
$l15 = (int)((($l23 & 254) === 4));
if (((($l15 & $l26) === 1))) { goto B588; }
$l15 = ($l15) ? $l25 : $l6;
B593:
if (((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B586; }
namespace\f48(1158896503, 874);
namespace\__trap();
B589:
$l15 = $l6;
if ((($l23 > 5))) { goto B587; }
$l15 = $l6;
if ((((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 50) === 0))) { goto B587; }
$l15 = $l24;
if ((($l2 === 0))) { goto B587; }
namespace\f45(1158896503, 913);
namespace\__trap();
B588:
namespace\f45(1158896503, 893);
namespace\__trap();
B587:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B573; }
B586:
namespace\__storeI328((($l11 + $l19) & 0xFFFFFFFF), $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
B578:
break;
}
namespace\f48(1158896503, 868);
namespace\__trap();
B573:
namespace\f48(1158896503, 897);
namespace\__trap();
B564:
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B639; }
$l23 = (namespace\__loadI328U((($l9 + $l23) & 0xFFFFFFFF)));
if ((($l23 > 5))) { goto B645; }
if ((((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 54) === 0))) { goto B645; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B645:
$l23 = $l15;
$l21 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l21))) { goto B659; }
$l21 = $l5;
goto B637;
B659:
$l20 = (namespace\__loadI32($l23));
if ((($l20 >= $l19))) { goto B638; }
$l20 = (namespace\__loadI328U((($l9 + $l20) & 0xFFFFFFFF)));
if ((($l20 > 5))) { goto B669; }
if ((((1 << ($l20 & 31)) & 0xFFFFFFFF) & 54)) { goto B637; }
B669:
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B639:
namespace\f48(1158896503, 763);
namespace\__trap();
B638:
namespace\f48(1158896503, 787);
namespace\__trap();
B637:
$l23 = $l7;
if ((($l14 === 0))) { goto B690; }
$l23 = (namespace\__loadI32((($l15 + 4294967292) & 0xFFFFFFFF)));
if ((($l23 >= $l19))) { goto B689; }
$l22 = (namespace\__loadI648U((($l9 + $l23) & 0xFFFFFFFF)));
$l23 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((namespace\__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
B690:
$l20 = $l8;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B702; }
$l20 = (namespace\__loadI32((($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l20 >= $l19))) { goto B561; }
$l22 = (namespace\__loadI648U((($l9 + $l20) & 0xFFFFFFFF)));
$l20 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((namespace\__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
B702:
$l14 = (\is_int($v64 = $l21 - $l14) ? $v64 : namespace\__sub64($l21, $l14));
$l14 = ((($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l24 = $l23 & 255;
$l20 = ($l24) ? ((($l24 === ($l20 & 255))) ? $l23 : $l18) : $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B719; }
$l14 = $l21;
continue 2;
B719:
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B560; }
namespace\__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
B689:
break;
}
namespace\f48(1158896503, 808);
namespace\__trap();
B561:
namespace\f48(1158896503, 823);
namespace\__trap();
B560:
namespace\f48(1158896503, 845);
namespace\__trap();
B428:
namespace\f48(1158896503, 699);
namespace\__trap();
B427:
namespace\f48(1158896503, 691);
namespace\__trap();
B426:
namespace\f48(1158896503, 671);
namespace\__trap();
B425:
namespace\f48(1158896503, 675);
namespace\__trap();
B424:
namespace\f48(1158896503, 663);
namespace\__trap();
B423:
namespace\f48(1158896503, 667);
namespace\__trap();
B422:
namespace\f48(1158896503, 635);
namespace\__trap();
B421:
namespace\f48(1158896503, 638);
namespace\__trap();
B420:
namespace\f48(1158896503, 585);
namespace\__trap();
B419:
namespace\f48(1158896503, 588);
namespace\__trap();
B418:
$l14 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l15 = ($l0 + $l24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B778; }
$l23 = (namespace\__loadI32($l15));
$l21 = $l23;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B784; }
if ((((namespace\__loadI328U((($l2 + $l23) & 0xFFFFFFFF))) !== 9))) { goto B778; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B779; }
namespace\__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
B784:
break;
}
namespace\f48(1158896503, 726);
namespace\__trap();
B779:
namespace\f48(1158896503, 734);
namespace\__trap();
B778:
$l14 = $l32;
continue 1;
}
B378:
namespace\f48(1158896503, 503);
namespace\__trap();
B377:
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l25 + $l15) & 0xFFFFFFFF), $l24);
namespace\__storeI32((($l26 + $l15) & 0xFFFFFFFF), $l0);
$l27 = ($l27 + 4) & 0xFFFFFFFF;
$l14 = $l21;
continue 1;
}
B275:
namespace\f134(($l13 + 72) & 0xFFFFFFFF, $l25);
$t157 = namespace\__loadI3216U((($l24 + 2) & 0xFFFFFFFF));
namespace\f134(($l13 + 48) & 0xFFFFFFFF, $t157);
continue 1;
B274:
namespace\f48(1158896503, 408);
namespace\__trap();
B273:
$l23 = 12296;
$t158 = $l27;
if ($t158 === 0) { goto B832; } elseif ($t158 === 1) { goto B834; } else { goto B833; }
B834:
$l23 = 12297;
goto B832;
B833:
$l23 = $l26;
if ((($l26 > 65535))) { continue 1; }
B832:
$l15 = 1218874;
$l14 = -1;
$l24 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if ((((21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 2; }
$l20 = (namespace\__loadI3216U($l15));
$l15 = $l23;
if ((($l20 !== $l24))) { continue 1; }
break;
}
$l32 = (namespace\__loadI64($l13 + 80));
if ((($l32 === 0))) { continue 1; }
$l24 = 12296;
$t165 = $l27;
if ($t165 === 0) { goto B866; } elseif ($t165 === 1) { goto B867; } else { goto B868; }
B868:
$l24 = $l26;
goto B866;
B867:
$l24 = 12297;
B866:
$l29 = (\is_int($v64 = $l32 + -1) ? $v64 : namespace\__add64($l32, -1));
$t166 = namespace\__loadI32($l13 + 48);
$l23 = ($l32 & 0xFFFFFFFF);
$l15 = ((($t166 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l13 + 56));
$l14 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { continue 2; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B884; }
$l23 = ($l23 + 4294967295) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l20 = (namespace\__loadI32($l15));
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
if ((($l20 !== $l24))) { continue 1; }
break;
}
$t173 = namespace\__loadI32((((namespace\__loadI32($l13 + 72)) + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
namespace\f134(($l13 + 24) & 0xFFFFFFFF, $t173);
namespace\f134($l13, $l25);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B904; }
namespace\__storeI64($l13 + 80, $l14);
B904:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { continue 1; }
namespace\__storeI64($l13 + 56, $l14);
continue 1;
B884:
break;
}
namespace\f48(1158896503, 467);
namespace\__trap();
B221:
namespace\f48(1158896503, 353);
namespace\__trap();
B216:
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B922; }
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U($l23)) + 4294967290) & 0xFFFFFFFF) & 255) > 2))) { goto B927; }
namespace\__storeI328($l23, 0);
B927:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
B922:
break;
}
namespace\f48(1158896503, 320);
namespace\__trap();
B208:
$l15 = ($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B945; }
if ((((namespace\__loadI328U((($l9 + $l23) & 0xFFFFFFFF))) === 7))) { goto B951; }
$l14 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
B951:
$l23 = $l15;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l14))) { goto B962; }
$l14 = $l5;
goto B943;
B962:
$l20 = (namespace\__loadI32($l23));
if ((($l20 >= $l19))) { goto B944; }
if ((((namespace\__loadI328U((($l9 + $l20) & 0xFFFFFFFF))) !== 7))) { goto B943; }
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B945:
namespace\f48(1158896503, 224);
namespace\__trap();
B944:
namespace\f48(1158896503, 249);
namespace\__trap();
B943:
if ((($l21 === 0))) { goto B988; }
$l23 = (namespace\__loadI32((($l15 + 4294967292) & 0xFFFFFFFF)));
if ((($l23 >= $l19))) { goto B986; }
if ((((namespace\__loadI328U((($l9 + $l23) & 0xFFFFFFFF))) === 4))) { goto B987; }
B988:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
$l23 = (namespace\__loadI32((($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l23 >= $l19))) { goto B205; }
if ((((namespace\__loadI328U((($l9 + $l23) & 0xFFFFFFFF))) !== 4))) { continue 1; }
B987:
$l21 = (\is_int($v64 = $l14 - $l21) ? $v64 : namespace\__sub64($l14, $l21));
$l21 = ((($l14 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { continue 2; }
$l23 = (namespace\__loadI32($l15));
if ((($l23 >= $l19))) { goto B204; }
namespace\__storeI328((($l9 + $l23) & 0xFFFFFFFF), 4);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
B986:
break;
}
namespace\f48(1158896503, 272);
namespace\__trap();
B205:
namespace\f48(1158896503, 286);
namespace\__trap();
B204:
namespace\f48(1158896503, 296);
namespace\__trap();
B26:
$__bloodpdfEngineG0 = ($l13 + 96) & 0xFFFFFFFF;
}
}
