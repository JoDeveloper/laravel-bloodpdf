<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1278 {
public static function run($l0, $l1, $l2, $l3, $l4) {
if ((($l1 > $l3))) { goto B1; }
if ((($l3 != $l3))) { goto B1; }
if ((($l1 == $l3))) { goto B6; }
$l1 = $l3;
goto B1;
B6:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B1:
if ((($l2 < $l4))) { goto B14; }
if ((($l4 != $l4))) { goto B14; }
if ((($l2 == $l4))) { goto B19; }
$l2 = $l4;
goto B14;
B19:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B14:
namespace\__storeF64($l0 + 8, $l2);
namespace\__storeF64($l0, $l1);
}
}
