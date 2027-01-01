<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1554 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 <= (0.0)))) { goto B23; }
if ((($l3 <= (0.0)))) { goto B23; }
F1439::run($l4, $l1, $l2, $l3);
$l5 = (namespace\__loadF32($l4 + 44));
$l1 = (int)(($l5 < (0.0)));
$l6 = $l5;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l5 = (namespace\__loadF32($l4 + 40));
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l9 = (namespace\__loadF32($l4 + 36));
$l10 = (namespace\__loadF32($l4 + 32));
$l11 = (int)(($l10 < (0.0)));
$l12 = $l10;
$l13 = 1.0;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l16 = $l14 + $l15;
if (((((int)(($l16 > (0.0)))) === 0))) { goto B48; }
$l13 = 1.0;
$l16 = namespace\__fdiv($l2, $l16);
if ((($l16 > (1.0)))) { goto B48; }
if ((($l16 != $l16))) { goto B48; }
$l13 = $l16;
if ((($l16 != (1.0)))) { goto B48; }
$l13 = 1.0;
B48:
$l17 = (int)(($l5 < (0.0)));
$l16 = $l5;
$l18 = (int)(($l9 < (0.0)));
$l19 = $l9;
$l6 = ($l1) ? $l7 : $l6;
$l12 = ($l11) ? $l14 : $l12;
$l20 = $l7 + $l8;
if (((((int)(($l20 > (0.0)))) === 0))) { goto B21; }
$l2 = namespace\__fdiv($l2, $l20);
if ((($l13 < $l2))) { goto B21; }
if ((($l2 != $l2))) { goto B21; }
if ((($l13 == $l2))) { goto B22; }
$l13 = $l2;
goto B21;
B23:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 64);
namespace\__storeI64($l0 + 40, -4647714812233515008);
namespace\__storeI64($l0 + 32, -4647714812233515008);
goto B20;
B22:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B21:
$l2 = ($l17) ? $l8 : $l16;
$l16 = ($l18) ? $l15 : $l19;
$l19 = $l12 + $l6;
if (((((int)(($l19 > (0.0)))) === 0))) { goto B97; }
$l19 = namespace\__fdiv($l3, $l19);
if ((($l13 < $l19))) { goto B97; }
if ((($l19 != $l19))) { goto B97; }
if ((($l13 == $l19))) { goto B106; }
$l13 = $l19;
goto B97;
B106:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B97:
$l19 = $l16 + $l2;
if (((((int)(($l19 > (0.0)))) === 0))) { goto B114; }
$l3 = namespace\__fdiv($l3, $l19);
if ((($l13 < $l3))) { goto B114; }
if ((($l3 != $l3))) { goto B114; }
if ((($l13 == $l3))) { goto B123; }
$l13 = $l3;
goto B114;
B123:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B114:
namespace\__storeI64($l0 + 48, 0);
namespace\__storeI64($l0 + 56, 0);
namespace\__storeF64($l0 + 24, $l13 * $l7);
namespace\__storeF64($l0 + 16, $l13 * $l8);
namespace\__storeF64($l0 + 8, $l13 * $l15);
namespace\__storeF64($l0, $l13 * $l14);
namespace\__storeF32($l0 + 44, namespace\__f32(($l6 * $l13)));
namespace\__storeF32($l0 + 40, namespace\__f32(($l2 * $l13)));
namespace\__storeF32($l0 + 36, namespace\__f32(($l16 * $l13)));
namespace\__storeF32($l0 + 32, namespace\__f32(($l12 * $l13)));
B20:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
