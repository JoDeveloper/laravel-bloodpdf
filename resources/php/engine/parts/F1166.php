<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__storeI64($l7 + 368, 0);
namespace\__storeI328($l7 + 383, 0);
namespace\__storeI64($l7 + 360, 0);
namespace\__storeF64($l7 + 352, $l5);
namespace\__storeF64($l7 + 344, $l6);
$l8 = ((($l7 + 296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l8, 0, 40);
namespace\__storeI64($l7 + 320, 4607182418800017408);
namespace\__storeI64($l7 + 296, 4607182418800017408);
namespace\__storeI64($l7 + 272, 0);
namespace\__storeI64($l7 + 280, 0);
namespace\__storeI64($l7 + 288, 0);
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l4 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l10 = ((($l7 + 296) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = ((($l7 + 144) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l12 = ((($l7 + 48) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l13 = ((($l7 + 80) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ((($l7 + 112) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l4))) { goto B49; }
if ((($l3 !== $l9))) { goto B48; }
namespace\f48(1726564150, 19);
namespace\__trap();
B49:
if ((((namespace\__loadI64($l7 + 288)) === 0))) { goto B57; }
namespace\f80((namespace\__loadI6432U($l7 + 272)));
B57:
$l15 = 0.0;
if (((namespace\__loadI328U($l7 + 383)))) { goto B47; }
$l16 = 0.0;
goto B46;
B48:
$l17 = ($l3 & 0xFFFFFFFF);
$l18 = 8;
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l3 = $l2;
$l19 = ($l1 + ((($l17 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = ((namespace\__loadI328U($l19)) + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { goto B83; } elseif ($t8 === 1) { goto B82; } elseif ($t8 === 2) { continue 1; } elseif ($t8 === 3) { continue 1; } elseif ($t8 === 4) { continue 1; } elseif ($t8 === 5) { continue 1; } elseif ($t8 === 6) { continue 1; } elseif ($t8 === 7) { continue 1; } elseif ($t8 === 8) { continue 1; } elseif ($t8 === 9) { goto B81; } elseif ($t8 === 10) { continue 1; } elseif ($t8 === 11) { continue 1; } elseif ($t8 === 12) { continue 1; } elseif ($t8 === 13) { goto B79; } elseif ($t8 === 14) { goto B78; } elseif ($t8 === 15) { goto B77; } elseif ($t8 === 16) { goto B76; } elseif ($t8 === 17) { goto B79; } elseif ($t8 === 18) { goto B79; } elseif ($t8 === 19) { goto B79; } elseif ($t8 === 20) { goto B85; } elseif ($t8 === 21) { goto B85; } elseif ($t8 === 22) { goto B84; } elseif ($t8 === 23) { goto B75; } elseif ($t8 === 24) { goto B80; } else { continue 1; }
B85:
$l20 = (namespace\__loadF64($l19 + 48));
$l15 = (namespace\__loadF64($l19 + 32));
$l16 = (namespace\__loadF64($l19 + 16));
$l21 = (namespace\__loadF64($l19 + 8));
$l22 = $l21;
$l23 = (namespace\__loadF64($l19 + 24));
if ((($l21 < $l23))) { goto B100; }
$l22 = $l21;
if ((($l23 != $l23))) { goto B100; }
$l22 = $l23;
if ((($l21 != $l23))) { goto B100; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l21))[1]))))[1];
B100:
$l24 = $l20 + (4.0);
$l20 = $l16;
if ((($l16 < $l15))) { goto B115; }
$l20 = $l16;
if ((($l15 != $l15))) { goto B115; }
$l20 = $l15;
if ((($l16 != $l15))) { goto B115; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B115:
namespace\__storeF64($l7 + 248, $l20);
namespace\__storeF64($l7 + 240, $l22);
namespace\__storeF64($l7 + 264, \abs(($l15 - $l16)));
namespace\__storeF64($l7 + 256, \abs(($l23 - $l21)));
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF, $l24);
goto B43;
B84:
$l23 = (namespace\__loadF64($l19 + 576)) + (4.0);
$l17 = (namespace\__loadI32($l19 + 528));
$l3 = (namespace\__loadI64($l19 + 536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B43; }
$l15 = (namespace\__loadF64((($l17 + 16) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l17 + 8) & 0xFFFFFFFF)));
$t27 = (namespace\__loadI328U($l17));
if ($t27 === 0) { goto B150; } elseif ($t27 === 1) { goto B150; } elseif ($t27 === 2) { goto B149; } elseif ($t27 === 3) { goto B147; } else { goto B150; }
B150:
namespace\__storeF64($l7 + 152, $l15);
namespace\__storeF64($l7 + 144, $l16);
$l18 = ($l7 + 144) & 0xFFFFFFFF;
$l19 = $l11;
goto B148;
B149:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeF64($l7 + 120, $l15);
namespace\__storeF64($l7 + 112, $l16);
$l15 = (namespace\__loadF64((($l17 + 40) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l17 + 48) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64((($l17 + 24) & 0xFFFFFFFF)));
$l22 = (namespace\__loadF64((($l17 + 32) & 0xFFFFFFFF)));
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l23);
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l7 + 88, $l22);
namespace\__storeF64($l7 + 80, $l21);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF, $l23);
namespace\__storeF64($l7 + 56, $l16);
namespace\__storeF64($l7 + 48, $l15);
$l18 = ($l7 + 48) & 0xFFFFFFFF;
$l19 = $l12;
B148:
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI64($l19, 0);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, $l18, $l23);
B147:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l17 = ($l17 + 56) & 0xFFFFFFFF;
continue 1;
}
B83:
$t32 = namespace\f69(($l7 + 272) & 0xFFFFFFFF, 48, 3453128301);
namespace\__copy($__bloodpdfEngineM, $t32, ($l7 + 296) & 0xFFFFFFFF, 48);
goto B43;
B82:
$l3 = (namespace\__loadI64($l7 + 280));
if ((($l3 === 0))) { goto B45; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__storeI64($l7 + 280, $l3);
$l17 = ((namespace\__loadI32($l7 + 272)) + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 192, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l7 + 200, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l7 + 176, (namespace\__loadI64($l17 + 32)));
namespace\__storeI64($l7 + 184, (namespace\__loadI64($l17 + 40)));
$l15 = (namespace\__loadF64($l17 + 24));
$l16 = (namespace\__loadF64($l17));
goto B44;
B81:
F1504::run($l7, ($l7 + 296) & 0xFFFFFFFF, ($l19 + 8) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l7 + 296) & 0xFFFFFFFF, $l7, 48);
goto B43;
B80:
$l18 = 16;
B79:
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l19 + $l18) & 0xFFFFFFFF, 4.0);
goto B43;
B78:
$t42 = namespace\__loadF64($l19 + 112);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l19 + 8) & 0xFFFFFFFF, ($t42 * (3.0)) + (4.0));
goto B43;
B77:
$t43 = namespace\__loadF64($l19 + 176);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l19 + 8) & 0xFFFFFFFF, ($t43 * (3.0)) + (4.0));
goto B43;
B76:
$t44 = namespace\__loadF64($l19 + 112);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l19 + 8) & 0xFFFFFFFF, $t44 + (4.0));
goto B43;
B75:
$l15 = (namespace\__loadF64($l19 + 240));
if ((($l15 < (12.0)))) { goto B241; }
if ((($l15 != $l15))) { goto B241; }
if ((($l15 != (12.0)))) { goto B240; }
B241:
$l15 = 12.0;
B240:
namespace\__storeF64($l7 + 232, $l15 * (2.5));
$t49 = namespace\__loadF64($l19 + 264);
namespace\__storeF64($l7 + 224, ($l15 + $l15) + $t49);
namespace\__storeF64($l7 + 216, (namespace\__loadF64($l19 + 232)) + ($l15 * (-1.5)));
namespace\__storeF64($l7 + 208, (namespace\__loadF64($l19 + 224)) - $l15);
F2042::run(($l7 + 296) & 0xFFFFFFFF, $l6, ($l7 + 383) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 344) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF, 4.0);
goto B43;
B47:
$l16 = (namespace\__loadF64($l7 + 360)) + (-8.0);
$l17 = (int)(($l16 <= (0.0)));
$l23 = (namespace\__loadF64($l7 + 368)) + (-8.0);
$l19 = (int)(($l23 <= (0.0)));
$l15 = (namespace\__loadF64($l7 + 352)) + (8.0);
if ((($l5 > $l15))) { goto B269; }
if ((($l15 != $l15))) { goto B269; }
if ((($l5 == $l15))) { goto B276; }
$l5 = $l15;
goto B269;
B276:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B269:
$l16 = ($l17) ? $l16 : (0.0);
$l15 = ($l19) ? $l23 : (0.0);
$l23 = (namespace\__loadF64($l7 + 344)) + (8.0);
if ((($l6 > $l23))) { goto B46; }
if ((($l23 != $l23))) { goto B46; }
if ((($l6 == $l23))) { goto B292; }
$l6 = $l23;
goto B46;
B292:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B46:
namespace\__storeF64($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l16);
namespace\__storeF64($l0, $l15);
$__bloodpdfEngineG0 = ($l7 + 384) & 0xFFFFFFFF;
return;
B45:
namespace\__storeI64($l7 + 200, 0);
namespace\__storeI64($l7 + 192, 0);
namespace\__storeI64($l7 + 176, 0);
namespace\__storeI64($l7 + 184, 0);
$l15 = 1.0;
$l16 = 1.0;
B44:
namespace\__storeI64($l8, (namespace\__loadI64($l7 + 192)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l7 + 200)));
namespace\__storeI64($l10, (namespace\__loadI64($l7 + 176)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l7 + 184)));
namespace\__storeF64($l7 + 296, $l16);
namespace\__storeF64($l7 + 320, $l15);
B43:
$l3 = $l2;
continue 1;
}
}
}
