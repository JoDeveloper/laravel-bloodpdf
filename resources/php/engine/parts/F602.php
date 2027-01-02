<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F602 {
public static function run($l0, $l1, $l2) {
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = (namespace\__loadF64($l1));
$l4 = (namespace\__loadF64($l2));
if ((($l3 < $l4))) { goto B4; }
if ((($l4 != $l4))) { goto B4; }
if ((($l3 == $l4))) { goto B13; }
$l3 = $l4;
goto B4;
B13:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B4:
$l5 = (namespace\__loadF64($l1 + 8));
$l4 = (namespace\__loadF64($l2 + 8));
if ((($l5 < $l4))) { goto B21; }
if ((($l4 != $l4))) { goto B21; }
if ((($l5 == $l4))) { goto B30; }
$l5 = $l4;
goto B21;
B30:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B21:
$l6 = (namespace\__loadF64($l1 + 16));
$l4 = (namespace\__loadF64($l2 + 16));
if ((($l6 > $l4))) { goto B38; }
if ((($l4 != $l4))) { goto B38; }
if ((($l6 == $l4))) { goto B47; }
$l6 = $l4;
goto B38;
B47:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B38:
$l7 = (namespace\__loadF64($l1 + 24));
$l4 = (namespace\__loadF64($l2 + 24));
if ((($l7 > $l4))) { goto B55; }
if ((($l4 != $l4))) { goto B55; }
if ((($l7 == $l4))) { goto B64; }
$l7 = $l4;
goto B55;
B64:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B55:
namespace\__storeF64($l0 + 24, $l7);
namespace\__storeF64($l0 + 16, $l6);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
}
}
