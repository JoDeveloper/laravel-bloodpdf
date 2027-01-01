<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1124 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__storeI64($l7 + 336, 0);
namespace\__storeI328($l7 + 351, 0);
namespace\__storeI64($l7 + 328, 0);
namespace\__storeF64($l7 + 320, $l5);
namespace\__storeF64($l7 + 312, $l6);
namespace\__fill($__bloodpdfEngineM, ((($l7 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l7 + 288, 4607182418800017408);
namespace\__storeI64($l7 + 264, 4607182418800017408);
namespace\__storeI64($l7 + 240, 0);
namespace\__storeI64($l7 + 248, 0);
namespace\__storeI64($l7 + 256, 0);
$l8 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l4 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l9 = ((($l7 + 144) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l10 = ((($l7 + 48) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l11 = ((($l7 + 80) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l12 = ((($l7 + 112) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l4))) { goto B45; }
if ((($l3 !== $l8))) { goto B44; }
namespace\f48(1726564150, 19);
namespace\__trap();
B45:
if ((((namespace\__loadI64($l7 + 256)) === 0))) { goto B53; }
namespace\f85((namespace\__loadI6432U($l7 + 240)));
B53:
$l13 = 0.0;
if (((namespace\__loadI328U($l7 + 351)))) { goto B43; }
$l14 = 0.0;
goto B42;
B44:
$l15 = ($l3 & 0xFFFFFFFF);
$l16 = 8;
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l3 = $l2;
$l17 = ($l1 + ((($l15 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = ((namespace\__loadI328U($l17)) + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { goto B79; } elseif ($t8 === 1) { goto B78; } elseif ($t8 === 2) { continue 1; } elseif ($t8 === 3) { continue 1; } elseif ($t8 === 4) { continue 1; } elseif ($t8 === 5) { continue 1; } elseif ($t8 === 6) { continue 1; } elseif ($t8 === 7) { continue 1; } elseif ($t8 === 8) { continue 1; } elseif ($t8 === 9) { goto B77; } elseif ($t8 === 10) { continue 1; } elseif ($t8 === 11) { continue 1; } elseif ($t8 === 12) { continue 1; } elseif ($t8 === 13) { goto B75; } elseif ($t8 === 14) { goto B74; } elseif ($t8 === 15) { goto B73; } elseif ($t8 === 16) { goto B72; } elseif ($t8 === 17) { goto B75; } elseif ($t8 === 18) { goto B75; } elseif ($t8 === 19) { goto B75; } elseif ($t8 === 20) { goto B81; } elseif ($t8 === 21) { goto B81; } elseif ($t8 === 22) { goto B80; } elseif ($t8 === 23) { goto B71; } elseif ($t8 === 24) { goto B76; } else { continue 1; }
B81:
$l18 = (namespace\__loadF64($l17 + 48));
$l13 = (namespace\__loadF64($l17 + 32));
$l14 = (namespace\__loadF64($l17 + 16));
$l19 = (namespace\__loadF64($l17 + 8));
$l20 = $l19;
$l21 = (namespace\__loadF64($l17 + 24));
if ((($l19 < $l21))) { goto B96; }
$l20 = $l19;
if ((($l21 != $l21))) { goto B96; }
$l20 = $l21;
if ((($l19 != $l21))) { goto B96; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
B96:
$l22 = $l18 + (4.0);
$l18 = $l14;
if ((($l14 < $l13))) { goto B111; }
$l18 = $l14;
if ((($l13 != $l13))) { goto B111; }
$l18 = $l13;
if ((($l14 != $l13))) { goto B111; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
B111:
namespace\__storeF64($l7 + 216, $l18);
namespace\__storeF64($l7 + 208, $l20);
namespace\__storeF64($l7 + 232, \abs(($l13 - $l14)));
namespace\__storeF64($l7 + 224, \abs(($l21 - $l19)));
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF, $l22);
goto B39;
B80:
$l21 = (namespace\__loadF64($l17 + 576)) + (4.0);
$l15 = (namespace\__loadI32($l17 + 528));
$l3 = (namespace\__loadI64($l17 + 536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B39; }
$l13 = (namespace\__loadF64((($l15 + 16) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l15 + 8) & 0xFFFFFFFF)));
$t27 = (namespace\__loadI328U($l15));
if ($t27 === 0) { goto B146; } elseif ($t27 === 1) { goto B146; } elseif ($t27 === 2) { goto B145; } elseif ($t27 === 3) { goto B143; } else { goto B146; }
B146:
namespace\__storeF64($l7 + 152, $l13);
namespace\__storeF64($l7 + 144, $l14);
$l16 = ($l7 + 144) & 0xFFFFFFFF;
$l17 = $l9;
goto B144;
B145:
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeF64($l7 + 120, $l13);
namespace\__storeF64($l7 + 112, $l14);
$l13 = (namespace\__loadF64((($l15 + 40) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l15 + 48) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l15 + 24) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64((($l15 + 32) & 0xFFFFFFFF)));
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l21);
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeF64($l7 + 88, $l20);
namespace\__storeF64($l7 + 80, $l19);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF, $l21);
namespace\__storeF64($l7 + 56, $l14);
namespace\__storeF64($l7 + 48, $l13);
$l16 = ($l7 + 48) & 0xFFFFFFFF;
$l17 = $l10;
B144:
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI64($l17, 0);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, $l16, $l21);
B143:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
B79:
$t32 = namespace\f74(($l7 + 240) & 0xFFFFFFFF, 48, 3453128301);
namespace\__copy($__bloodpdfEngineM, $t32, ($l7 + 264) & 0xFFFFFFFF, 48);
goto B39;
B78:
$l3 = (namespace\__loadI64($l7 + 248));
if (((((int)(($l3 === 0))) === 0))) { goto B41; }
$l13 = 0.0;
$l20 = 1.0;
$l19 = 0.0;
$l21 = 0.0;
$l14 = 0.0;
$l18 = 1.0;
goto B40;
B77:
F1428::run($l7, ($l7 + 264) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l7 + 264) & 0xFFFFFFFF, $l7, 48);
goto B39;
B76:
$l16 = 16;
B75:
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + $l16) & 0xFFFFFFFF, 4.0);
goto B39;
B74:
$t35 = namespace\__loadF64($l17 + 112);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t35 * (3.0)) + (4.0));
goto B39;
B73:
$t36 = namespace\__loadF64($l17 + 176);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t36 * (3.0)) + (4.0));
goto B39;
B72:
$t37 = namespace\__loadF64($l17 + 112);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, $t37 + (4.0));
goto B39;
B71:
$l13 = (namespace\__loadF64($l17 + 240));
if ((($l13 < (12.0)))) { goto B227; }
if ((($l13 != $l13))) { goto B227; }
if ((($l13 != (12.0)))) { goto B226; }
B227:
$l13 = 12.0;
B226:
namespace\__storeF64($l7 + 200, $l13 * (2.5));
$t42 = namespace\__loadF64($l17 + 264);
namespace\__storeF64($l7 + 192, ($l13 + $l13) + $t42);
namespace\__storeF64($l7 + 184, (namespace\__loadF64($l17 + 232)) + ($l13 * (-1.5)));
namespace\__storeF64($l7 + 176, (namespace\__loadF64($l17 + 224)) - $l13);
F2015::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF, 4.0);
goto B39;
B43:
$l14 = (namespace\__loadF64($l7 + 328)) + (-8.0);
$l15 = (int)(($l14 <= (0.0)));
$l21 = (namespace\__loadF64($l7 + 336)) + (-8.0);
$l17 = (int)(($l21 <= (0.0)));
$l13 = (namespace\__loadF64($l7 + 320)) + (8.0);
if ((($l5 > $l13))) { goto B255; }
if ((($l13 != $l13))) { goto B255; }
if ((($l5 == $l13))) { goto B262; }
$l5 = $l13;
goto B255;
B262:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B255:
$l14 = ($l15) ? $l14 : (0.0);
$l13 = ($l17) ? $l21 : (0.0);
$l21 = (namespace\__loadF64($l7 + 312)) + (8.0);
if ((($l6 > $l21))) { goto B42; }
if ((($l21 != $l21))) { goto B42; }
if ((($l6 == $l21))) { goto B278; }
$l6 = $l21;
goto B42;
B278:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B42:
namespace\__storeF64($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l14);
namespace\__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
return;
B41:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__storeI64($l7 + 248, $l3);
$l15 = ((namespace\__loadI32($l7 + 240)) + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l13 = (namespace\__loadF64($l15 + 40));
$l14 = (namespace\__loadF64($l15 + 32));
$l21 = (namespace\__loadF64($l15 + 16));
$l19 = (namespace\__loadF64($l15 + 8));
$l20 = (namespace\__loadF64($l15 + 24));
$l18 = (namespace\__loadF64($l15));
B40:
namespace\__storeF64($l7 + 296, $l14);
namespace\__storeF64($l7 + 272, $l19);
namespace\__storeF64($l7 + 288, $l20);
namespace\__storeF64($l7 + 264, $l18);
namespace\__storeF64($l7 + 304, $l13);
namespace\__storeF64($l7 + 280, $l21);
B39:
$l3 = $l2;
continue 1;
}
}
}
