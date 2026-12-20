<?php

namespace App\Http\Responses;

use RuntimeException;

/** Thrown by an event stream's emit() once the browser has closed the connection. */
class ClientDisconnected extends RuntimeException {}
