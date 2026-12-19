<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Resources\SupportTicketResource;
use App\Services\SupportTicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SupportTicketController extends Controller
{
    public function __construct(private SupportTicketService $tickets) {}

    public function index(): AnonymousResourceCollection
    {
        return SupportTicketResource::collection($this->tickets->all());
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        $ticket = $this->tickets->create($request->validated());

        return (new SupportTicketResource($ticket))->response()
            ->setStatusCode(201)
            ->header('Location', route('tickets.show', $ticket->id));
    }

    public function show(int $ticket): SupportTicketResource
    {
        return new SupportTicketResource($this->tickets->find($ticket));
    }

    public function update(UpdateTicketRequest $request, int $ticket): SupportTicketResource
    {
        return new SupportTicketResource($this->tickets->update($ticket, $request->validated()));
    }

    public function destroy(int $ticket): Response
    {
        $this->tickets->delete($ticket);

        return response()->noContent();
    }
}
