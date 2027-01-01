<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1971 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0.0;
$l8 = 0.0;
$l7 = 0.0;
if (((((int)(($l1 <= (0.0)))) === 0))) { goto B5; }
$l8 = 0.0;
if ((($l2 <= (0.0)))) { goto B4; }
B5:
if (((((int)(($l1 <= (0.0)))) === 0))) { goto B14; }
$l8 = $l2 + (1.0);
if ((($l8 > $l4))) { goto B17; }
if ((($l4 != $l4))) { goto B17; }
if ((($l8 == $l4))) { goto B23; }
$l8 = $l4;
goto B17;
B23:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
B17:
if ((($l6 < $l8))) { goto B13; }
if ((($l8 != $l8))) { goto B13; }
if ((($l6 != $l8))) { goto B12; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
goto B12;
B14:
if (((((int)(($l2 <= (0.0)))) === 0))) { goto B42; }
$l7 = $l1 + (1.0);
if ((($l7 > $l3))) { goto B45; }
if ((($l3 != $l3))) { goto B45; }
if ((($l7 == $l3))) { goto B51; }
$l7 = $l3;
goto B45;
B51:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B45:
if ((($l5 < $l7))) { goto B41; }
if ((($l7 != $l7))) { goto B41; }
if ((($l5 != $l7))) { goto B40; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
goto B40;
B42:
$l7 = namespace\__fdiv($l5, $l1);
$l8 = namespace\__fdiv($l6, $l2);
if ((($l7 < $l8))) { goto B68; }
if ((($l8 != $l8))) { goto B68; }
if ((($l7 == $l8))) { goto B75; }
$l7 = $l8;
goto B68;
B75:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
B68:
$l8 = $l2 * $l7;
$l7 = $l1 * $l7;
goto B4;
B41:
$l7 = $l5;
B40:
$l8 = 0.0;
goto B4;
B13:
$l8 = $l6;
B12:
$l7 = 0.0;
B4:
namespace\__storeF64($l0, $l7);
namespace\__storeF64($l0 + 8, $l8);
}
}
