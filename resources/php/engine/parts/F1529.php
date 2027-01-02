<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1529 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0.1;
$l8 = ($l2 & 1) ? ($l6 + $l6) : ($l7 + $l8);
if ((($l8 < (0.1)))) { goto B11; }
if ((($l8 != $l8))) { goto B11; }
$l10 = $l8;
if ((($l8 != (0.1)))) { goto B11; }
$l10 = 0.1;
B11:
if (((($l1 & 1) === 0))) { goto B23; }
$l1 = $l2 & 1;
$l11 = ($l1) ? 6 : 4;
$l12 = ($l1) ? 1095142 : 1095156;
$l13 = $l4 + (-0.001);
$l14 = ($l1) ? $l6 : $l7;
$l15 = \unpack('q', \pack('e', $l14))[1];
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 < $l13))) === 0))) { goto B22; }
if ((($l1 > 4095))) { goto B22; }
$l8 = $l14;
$l7 = $l4 - $l3;
if ((($l14 < $l7))) { goto B40; }
$l8 = $l14;
if ((($l7 != $l7))) { goto B40; }
if ((($l14 == $l7))) { goto B47; }
$l8 = $l7;
goto B40;
B47:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | $l15)))[1];
B40:
if (((((int)(($l8 > (0.001)))) === 0))) { goto B55; }
namespace\__store24($l9 + 8, 0, $l11, $l12);
F1527::run($l0, $l3, $l5, $l8, $l6, ($l9 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 24)) < 1))) { goto B55; }
namespace\f64(($l9 + 8) & 0xFFFFFFFF);
B55:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = $l10 + $l3;
continue 1;
}
B23:
if (($l2 & 1)) { goto B73; }
$l13 = $l4 + (0.001);
$l11 = \unpack('q', \pack('e', $l7))[1];
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 > $l13))) === 0))) { goto B22; }
if ((($l1 > 4095))) { goto B22; }
$l8 = $l7;
$l14 = $l3 - $l4;
if ((($l7 < $l14))) { goto B86; }
$l8 = $l7;
if ((($l14 != $l14))) { goto B86; }
if ((($l7 == $l14))) { goto B93; }
$l8 = $l14;
goto B86;
B93:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | $l11)))[1];
B86:
if (((((int)(($l8 > (0.001)))) === 0))) { goto B101; }
F1527::run($l0, $l5, $l3 - $l8, $l6, $l8, 1241064);
B101:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = $l3 - $l10;
continue 1;
}
B73:
$l3 = ($l3 + ($l6 * (-0.5))) + (0.001);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((($l6 + $l4) <= $l3))) === 0))) { goto B22; }
if ((($l1 > 4095))) { goto B22; }
F1527::run($l0, $l5, $l4, $l6, $l6, 1240680);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = $l10 + $l4;
continue 1;
}
B22:
if (($l2 & 1)) { goto B125; }
namespace\f94($l0, 1095146, 2);
B125:
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
