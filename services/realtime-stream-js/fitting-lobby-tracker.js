/**
 * Private Virtual Fitting Session Lobby Tracker.
 * Coordinates VIP patron and master tailor presence, session status, and bandwidth fallback tiers.
 */
class FittingLobbyTracker {
  constructor(maxParticipantsPerRoom = 4) {
    this.maxParticipantsPerRoom = maxParticipantsPerRoom;
    this.rooms = new Map();
  }

  joinRoom(roomId, participantId, role, bandwidthMbps = 25) {
    if (!this.rooms.has(roomId)) {
      this.rooms.set(roomId, {
        participants: new Map(),
        status: 'WAITING',
      });
    }

    const room = this.rooms.get(roomId);
    if (!room.participants.has(participantId) && room.participants.size >= this.maxParticipantsPerRoom) {
      return { joined: false, reason: 'ROOM_AT_CAPACITY' };
    }

    const streamProfile = bandwidthMbps >= 15 ? '4K_HDR_DRAPE' : (bandwidthMbps >= 5 ? 'HD_STANDARD' : 'AUDIO_LOW_DATA');
    room.participants.set(participantId, { role, streamProfile });
    this._refreshStatus(room);

    return {
      joined: true,
      roomStatus: room.status,
      streamProfile,
      participantCount: room.participants.size,
    };
  }

  leaveRoom(roomId, participantId) {
    const room = this.rooms.get(roomId);
    if (!room) return false;

    const removed = room.participants.delete(participantId);
    this._refreshStatus(room);
    return removed;
  }

  getRoomState(roomId) {
    const room = this.rooms.get(roomId);
    if (!room) return null;
    return {
      status: room.status,
      participantCount: room.participants.size,
    };
  }

  _refreshStatus(room) {
    const roles = Array.from(room.participants.values()).map((p) => p.role);
    const hasTailor = roles.includes('MASTER_TAILOR');
    const hasPatron = roles.includes('VIP_PATRON');

    if (hasTailor && hasPatron) {
      room.status = 'IN_SESSION';
    } else if (hasTailor) {
      room.status = 'TAILOR_READY';
    } else if (room.participants.size === 0) {
      room.status = 'CONCLUDED';
    } else {
      room.status = 'WAITING';
    }
  }
}

module.exports = { FittingLobbyTracker };
